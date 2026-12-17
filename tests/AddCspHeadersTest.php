<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Foundation\Vite;
use Illuminate\Support\Facades\Route;
use Mockery\MockInterface;
use Spatie\Csp\AddCspHeaders;
use Spatie\Csp\Directive;
use Spatie\Csp\Exceptions\InvalidPreset;
use Spatie\Csp\Exceptions\InvalidValueSet;
use Spatie\Csp\Keyword;
use Spatie\Csp\Policy;
use Spatie\Csp\Preset;
use Spatie\Csp\Presets\Basic;
use Spatie\Csp\Presets\LaravelPulse;
use Spatie\Csp\Scheme;
use Spatie\Csp\Value;
use Symfony\Component\HttpFoundation\HeaderBag;

use function PHPUnit\Framework\assertEquals;
use function PHPUnit\Framework\assertFalse;
use function PHPUnit\Framework\assertNull;
use function PHPUnit\Framework\assertStringContainsString;

function getResponseHeaders(string $url = 'test-route'): HeaderBag
{
    return test()
        ->get($url)
        ->assertSuccessful()
        ->headers;
}

beforeEach(function (): void {
    app(Kernel::class)->pushMiddleware(AddCspHeaders::class);

    Route::get('test-route', function (): string {
        return 'ok';
    });
});

it('will set csp headers with default configuration', function (): void {
    $headers = getResponseHeaders();

    assertStringContainsString("default-src 'self';", $headers->get('Content-Security-Policy'));
    assertNull($headers->get('Content-Security-Policy-Report-Only'));
});

it('will add additional directives', function (): void {
    config([
        'csp.nonce_enabled' => false,
        'csp.directives' => [
            [Directive::SCRIPT, [Keyword::UNSAFE_EVAL]],
        ],
    ]);

    $headers = getResponseHeaders();

    assertStringContainsString("script-src 'self' 'unsafe-eval';", $headers->get('Content-Security-Policy'));
    assertNull($headers->get('Content-Security-Policy-Report-Only'));
});

it('can set report only csp headers', function (): void {
    config([
        'csp.presets' => [],
        'csp.report_only_presets' => [Basic::class],
    ]);

    $headers = getResponseHeaders();

    assertStringContainsString("default-src 'self';", $headers->get('Content-Security-Policy-Report-Only'));
    assertNull($headers->get('Content-Security-Policy'));
});

it('will add additional report only directives', function (): void {
    config([
        'csp.report_only_directives' => [
            [Directive::SCRIPT, [Keyword::UNSAFE_EVAL]],
        ],
    ]);

    $headers = getResponseHeaders();

    assertStringContainsString("script-src 'unsafe-eval'", $headers->get('Content-Security-Policy-Report-Only'));
});

it('can configure trusted types in enforcing and report only policies', function (array|string|bool|Keyword $values, string $expected): void {
    config([
        'csp.presets' => [],
        'csp.directives' => [[Directive::TRUSTED_TYPES, $values]],
        'csp.report_only_directives' => [[Directive::TRUSTED_TYPES, $values]],
    ]);

    $headers = getResponseHeaders();

    expect($headers->get('Content-Security-Policy'))->toBe($expected)
        ->and($headers->get('Content-Security-Policy-Report-Only'))->toBe($expected);
})->with([
    'named policies' => [['default', 'my-policy'], 'trusted-types default my-policy'],
    'duplicate policies' => [['default', Keyword::ALLOW_DUPLICATES], "trusted-types default 'allow-duplicates'"],
    'hash-like policy names' => [['sha256-policy', 'sha384-policy', 'sha512-policy'], 'trusted-types sha256-policy sha384-policy sha512-policy'],
    'keyword-like policy names' => [['self', 'none'], 'trusted-types self none'],
    'wildcard' => ['*', 'trusted-types *'],
    'no policies' => [Keyword::NONE, "trusted-types 'none'"],
    'empty directive' => [Value::NO_VALUE, 'trusted-types'],
]);

it('can restrict trusted type policy names and require trusted types together', function (): void {
    config([
        'csp.presets' => [],
        'csp.directives' => [
            [Directive::TRUSTED_TYPES, 'my-policy'],
            [Directive::REQUIRE_TRUSTED_TYPES_FOR, Keyword::SCRIPT],
        ],
    ]);

    expect(getResponseHeaders()->get('Content-Security-Policy'))
        ->toBe("trusted-types my-policy;require-trusted-types-for 'script'");
});

it('wont set any headers if not enabled in the config', function (): void {
    config([
        'csp.enabled' => false,
    ]);

    $headers = getResponseHeaders();

    assertNull($headers->get('Content-Security-Policy'));
});

test('a report uri can be set in the config', function (): void {
    config(['csp.report_uri' => 'https://report-uri.com']);

    $headers = getResponseHeaders();

    $cspHeader = $headers->get('Content-Security-Policy');

    assertStringContainsString('report-uri https://report-uri.com', $cspHeader);
});

it('will throw an exception when using an invalid policy class', function (): void {
    withoutExceptionHandling();

    $invalidPolicyClassName = get_class(new class {});

    config(['csp.presets' => [$invalidPolicyClassName]]);

    getResponseHeaders();
})->throws(InvalidPreset::class);

it('will throw an exception when passing none with other values', function (): void {
    withoutExceptionHandling();

    $invalidPolicy = new class implements Preset
    {
        public function configure(Policy $policy): void
        {
            $policy->add(Directive::CONNECT, [Keyword::NONE, 'connect']);
        }
    };

    config(['csp.presets' => [$invalidPolicy::class]]);

    getResponseHeaders();
})->throws(InvalidValueSet::class);

it('can use multiple values for the same directive', function (): void {
    $policy = new class implements Preset
    {
        public function configure(Policy $policy): void
        {
            $policy
                ->add(Directive::FRAME, 'src-1')
                ->add(Directive::FRAME, 'src-2')
                ->add(Directive::FORM_ACTION, 'action-1')
                ->add(Directive::FORM_ACTION, 'action-2');
        }
    };

    config(['csp.presets' => [$policy::class]]);

    $headers = getResponseHeaders();

    assertEquals(
        'frame-src src-1 src-2;form-action action-1 action-2',
        $headers->get('Content-Security-Policy')
    );
});

it('can use multiple presets', function (): void {
    $policy = new class implements Preset
    {
        public function configure(Policy $policy): void
        {
            $policy
                ->add(Directive::FRAME, 'src-1')
                ->add(Directive::FORM_ACTION, 'action-1');
        }
    };

    $anotherPolicy = new class implements Preset
    {
        public function configure(Policy $policy): void
        {
            $policy
                ->add(Directive::FRAME, 'src-2')
                ->add(Directive::FORM_ACTION, 'action-2');
        }
    };

    config(['csp.presets' => [$policy::class, $anotherPolicy::class]]);

    $headers = getResponseHeaders();

    assertEquals(
        'frame-src src-1 src-2;form-action action-1 action-2',
        $headers->get('Content-Security-Policy')
    );
});

test('none overrides other values for the same directive', function (): void {
    $policy = new class implements Preset
    {
        public function configure(Policy $policy): void
        {
            $policy
                ->add(Directive::CONNECT, 'connect-1')
                ->add(Directive::FRAME, 'src-1')
                ->add(Directive::CONNECT, Keyword::NONE);
        }
    };

    config(['csp.presets' => [$policy::class]]);

    $headers = getResponseHeaders();

    assertEquals(
        'connect-src \'none\';frame-src src-1',
        $headers->get('Content-Security-Policy')
    );
});

test('none and an empty value apply to every directive in an array', function (): void {
    $policy = new class implements Preset
    {
        public function configure(Policy $policy): void
        {
            $policy
                ->add([Directive::SCRIPT, Directive::STYLE], Keyword::NONE)
                ->add([Directive::UPGRADE_INSECURE_REQUESTS, Directive::BLOCK_ALL_MIXED_CONTENT], Value::NO_VALUE);
        }
    };

    config(['csp.presets' => [$policy::class]]);

    $headers = getResponseHeaders();

    assertEquals(
        'script-src \'none\';style-src \'none\';upgrade-insecure-requests;block-all-mixed-content',
        $headers->get('Content-Security-Policy')
    );
});

test('values override none value for the same directive', function (): void {
    $policy = new class implements Preset
    {
        public function configure(Policy $policy): void
        {
            $policy
                ->add(Directive::CONNECT, Keyword::NONE)
                ->add(Directive::FRAME, 'src-1')
                ->add(Directive::CONNECT, Keyword::SELF);
        }
    };

    config(['csp.presets' => [$policy::class]]);

    $headers = getResponseHeaders();

    assertEquals(
        'connect-src \'self\';frame-src src-1',
        $headers->get('Content-Security-Policy')
    );
});

it('can add multiple values for the same directive in one go', function (): void {
    $policy = new class implements Preset
    {
        public function configure(Policy $policy): void
        {
            $policy->add(Directive::FRAME, ['src-1', 'src-2']);
        }
    };

    config(['csp.presets' => [$policy::class]]);

    $headers = getResponseHeaders();

    assertEquals(
        'frame-src src-1 src-2',
        $headers->get('Content-Security-Policy')
    );
});

it('will automatically quote special directive values', function (): void {
    $policy = new class implements Preset
    {
        public function configure(Policy $policy): void
        {
            $policy->add(Directive::SCRIPT, [Keyword::SELF]);
        }
    };

    config(['csp.presets' => [$policy::class]]);

    $headers = getResponseHeaders();

    assertEquals(
        "script-src 'self'",
        $headers->get('Content-Security-Policy')
    );
});

it('will automatically quote hashed values', function (): void {
    $policy = new class implements Preset
    {
        public function configure(Policy $policy): void
        {
            $policy->add(Directive::SCRIPT, [
                'sha256-hash1',
                'sha384-hash2',
                'sha512-hash3',
            ]);
        }
    };

    config(['csp.presets' => [$policy::class]]);

    $headers = getResponseHeaders();

    assertEquals(
        "script-src 'sha256-hash1' 'sha384-hash2' 'sha512-hash3'",
        $headers->get('Content-Security-Policy')
    );
});

it('will not output the same directive values twice', function (): void {
    $policy = new class implements Preset
    {
        public function configure(Policy $policy): void
        {
            $policy->add(Directive::SCRIPT, [Keyword::SELF, Keyword::SELF]);
        }
    };

    config(['csp.presets' => [$policy::class]]);

    $headers = getResponseHeaders();

    assertEquals(
        "script-src 'self'",
        $headers->get('Content-Security-Policy')
    );
});

test('route middleware will overwrite global middleware for that route', function (): void {
    withoutExceptionHandling();

    $customPolicy = new class implements Preset
    {
        public function configure(Policy $policy): void
        {
            $policy->add(Directive::BASE, 'custom-policy');
        }
    };

    Route::get('other-route', function (): string {
        return 'ok';
    })->middleware(AddCspHeaders::class.':'.$customPolicy::class);

    $headers = getResponseHeaders('other-route');

    assertEquals(
        'base-uri custom-policy',
        $headers->get('Content-Security-Policy')
    );
});

it('can apply the Pulse preset without weakening other routes', function (): void {
    Route::get('pulse', fn (): string => 'ok')
        ->middleware(AddCspHeaders::class.':'.LaravelPulse::class);

    $pulseHeader = getResponseHeaders('pulse')->get('Content-Security-Policy');

    expect(explode(';', $pulseHeader))->toContain(
        "default-src 'none'",
        "script-src 'unsafe-inline' 'unsafe-eval'",
        "style-src 'unsafe-inline' https://fonts.bunny.net/css",
        "frame-ancestors 'none'",
    );

    expect($pulseHeader)->not->toContain('nonce-');

    $defaultHeader = getResponseHeaders()->get('Content-Security-Policy');

    expect($defaultHeader)
        ->toContain("default-src 'self'", 'nonce-')
        ->not->toContain('unsafe-inline', 'unsafe-eval', 'fonts.bunny.net');
});

test('route middleware is skipped when laravel renders exceptions', function (): void {
    config(['app.debug' => true]);

    Route::get('other-route', function (): string {
        throw new Exception('I am a server error');
    })->middleware(AddCspHeaders::class.':'.Basic::class);

    $headers = test()
        ->get('other-route')
        ->assertServerError()
        ->headers;

    assertFalse($headers->has('content-security-policy'));
});

test('route middleware is skipped when vite is hot reloading', function (): void {
    config(['app.debug' => true]);
    config(['csp.enabled_while_hot_reloading' => false]);

    $this->mock(Vite::class, function (MockInterface $mock): void {
        $mock->shouldReceive('isRunningHot')->andReturn(true);
    });

    Route::get('other-route', function () {
        return 'ok';
    })->middleware(AddCspHeaders::class.':'.Basic::class);

    $headers = getResponseHeaders('other-route');

    assertFalse($headers->has('content-security-policy'));
});

it('will handle scheme values', function (): void {
    $policy = new class implements Preset
    {
        public function configure(Policy $policy): void
        {
            $policy->add(Directive::IMG, [
                Scheme::DATA,
                Scheme::HTTPS,
                Scheme::WS,
                Scheme::WSS,
            ]);
        }
    };

    config(['csp.presets' => [$policy::class]]);

    $headers = getResponseHeaders();

    assertEquals(
        'img-src data: https: ws: wss:',
        $headers->get('Content-Security-Policy')
    );
});

it('removes null values', function (): void {
    $policy = new class implements Preset
    {
        public function configure(Policy $policy): void
        {
            $policy->add(Directive::IMG, [
                Scheme::DATA,
                null,
                Scheme::HTTPS,
                null,
            ]);
        }
    };

    config(['csp.presets' => [$policy::class]]);

    $headers = getResponseHeaders();

    assertEquals(
        'img-src data: https:',
        $headers->get('Content-Security-Policy')
    );
});

it('can use an empty value for a directive', function (): void {
    $policy = new class implements Preset
    {
        public function configure(Policy $policy): void
        {
            $policy
                ->add(Directive::UPGRADE_INSECURE_REQUESTS, Value::NO_VALUE)
                ->add(Directive::BLOCK_ALL_MIXED_CONTENT, Value::NO_VALUE);
        }
    };

    config(['csp.presets' => [$policy::class]]);

    $headers = getResponseHeaders();

    assertEquals(
        'upgrade-insecure-requests;block-all-mixed-content',
        $headers->get('Content-Security-Policy')
    );
});

it('can apply report_uri to the report-only CSP policy when configured', function (): void {
    config([
        'csp.report_only_presets' => [Basic::class],
        'csp.report_uri' => 'https://report-uri-report-only.com',
    ]);

    $headers = getResponseHeaders();

    $reportOnlyHeader = $headers->get('Content-Security-Policy-Report-Only');

    assertStringContainsString('report-uri https://report-uri-report-only.com', $reportOnlyHeader);
});

test('a report_to endpoint name can be set in the config', function (): void {
    config(['csp.report_to' => 'csp-endpoint']);

    $headers = getResponseHeaders();

    $cspHeader = $headers->get('Content-Security-Policy');

    assertStringContainsString('report-to csp-endpoint', $cspHeader);
});

it('emits both report-uri and report-to when both are configured', function (): void {
    config([
        'csp.report_uri' => 'https://example.com/csp-reports',
        'csp.report_to' => 'csp-endpoint',
    ]);

    $cspHeader = getResponseHeaders()->get('Content-Security-Policy');

    assertStringContainsString('report-uri https://example.com/csp-reports', $cspHeader);
    assertStringContainsString('report-to csp-endpoint', $cspHeader);
});

it('adds the Reporting-Endpoints header when reporting_endpoints is configured', function (): void {
    config([
        'csp.reporting_endpoints' => [
            'csp-endpoint' => 'https://example.com/csp-reports',
            'fallback' => 'https://example.com/fallback',
        ],
    ]);

    $reportingEndpoints = getResponseHeaders()->get('Reporting-Endpoints');

    assertEquals(
        'csp-endpoint="https://example.com/csp-reports", fallback="https://example.com/fallback"',
        $reportingEndpoints,
    );
});

it('reports violations of a preset passed to the route middleware', function (): void {
    config([
        'csp.report_uri' => 'https://example.com/csp-reports',
        'csp.report_to' => 'csp-endpoint',
        'csp.reporting_endpoints' => [
            'csp-endpoint' => 'https://example.com/csp-reports',
        ],
    ]);

    Route::get('other-route', fn (): string => 'ok')
        ->middleware(AddCspHeaders::class.':'.Basic::class);

    $headers = getResponseHeaders('other-route');

    $cspHeader = $headers->get('Content-Security-Policy');

    assertStringContainsString("default-src 'self'", $cspHeader);
    assertStringContainsString('report-uri https://example.com/csp-reports', $cspHeader);
    assertStringContainsString('report-to csp-endpoint', $cspHeader);
    assertEquals('csp-endpoint="https://example.com/csp-reports"', $headers->get('Reporting-Endpoints'));
});

it('does not add the Reporting-Endpoints header when reporting_endpoints is empty', function (): void {
    config(['csp.reporting_endpoints' => []]);

    $reportingEndpoints = getResponseHeaders()->get('Reporting-Endpoints');

    assertNull($reportingEndpoints);
});

it('can apply report_to to the report-only CSP policy when configured', function (): void {
    config([
        'csp.report_only_presets' => [Basic::class],
        'csp.report_to' => 'report-only-endpoint',
    ]);

    $reportOnlyHeader = getResponseHeaders()->get('Content-Security-Policy-Report-Only');

    assertStringContainsString('report-to report-only-endpoint', $reportOnlyHeader);
});

it('can set a separate report_only_uri for the report-only policy', function (): void {
    config([
        'csp.report_only_presets' => [Basic::class],
        'csp.report_uri' => 'https://example.com/enforce',
        'csp.report_only_uri' => 'https://example.com/reportOnly',
    ]);

    $headers = getResponseHeaders();

    assertStringContainsString('report-uri https://example.com/enforce', $headers->get('Content-Security-Policy'));
    assertStringContainsString('report-uri https://example.com/reportOnly', $headers->get('Content-Security-Policy-Report-Only'));
});

it('falls back to report_uri when report_only_uri is empty', function (): void {
    config([
        'csp.report_only_presets' => [Basic::class],
        'csp.report_uri' => 'https://example.com/shared',
        'csp.report_only_uri' => '',
    ]);

    $reportOnlyHeader = getResponseHeaders()->get('Content-Security-Policy-Report-Only');

    assertStringContainsString('report-uri https://example.com/shared', $reportOnlyHeader);
});

it('can set a separate report_only_to for the report-only policy', function (): void {
    config([
        'csp.report_only_presets' => [Basic::class],
        'csp.report_to' => 'enforce-endpoint',
        'csp.report_only_to' => 'report-only-endpoint',
    ]);

    $headers = getResponseHeaders();

    assertStringContainsString('report-to enforce-endpoint', $headers->get('Content-Security-Policy'));
    assertStringContainsString('report-to report-only-endpoint', $headers->get('Content-Security-Policy-Report-Only'));
});

it('falls back to report_to when report_only_to is empty', function (): void {
    config([
        'csp.report_only_presets' => [Basic::class],
        'csp.report_to' => 'shared-endpoint',
        'csp.report_only_to' => '',
    ]);

    $reportOnlyHeader = getResponseHeaders()->get('Content-Security-Policy-Report-Only');

    assertStringContainsString('report-to shared-endpoint', $reportOnlyHeader);
});
