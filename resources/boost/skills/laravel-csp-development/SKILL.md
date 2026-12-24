---
name: laravel-csp-development
description: Configure and debug Content Security Policy headers with spatie/laravel-csp. Use when adding CSP to a Laravel app, allowing a third-party script, style, font, image or API, creating CSP presets, handling nonces for inline scripts, Vite, Livewire or Inertia, setting up report-only mode or violation reporting, or fixing "Refused to load" and "violates the following Content Security Policy directive" browser errors.
---

# Laravel CSP Development

## Setup

```bash
composer require spatie/laravel-csp
php artisan vendor:publish --tag=csp-config
```

Register the middleware for all responses in `bootstrap/app.php`:

```php
use Spatie\Csp\AddCspHeaders;

->withMiddleware(function (Middleware $middleware) {
    $middleware->append(AddCspHeaders::class);
})
```

## Allowing a third-party service

1. Look for a bundled preset in `vendor/spatie/laravel-csp/src/Presets`.
2. If there is one, add it to `presets` in `config/csp.php`. Keep `Basic`, as most service presets only add sources to it.
3. Otherwise, create a custom preset.

```php
'presets' => [
    Spatie\Csp\Presets\Basic::class,
    Spatie\Csp\Presets\GoogleFonts::class,
    App\Support\MyCspPreset::class,
],
```

For one-off sources, use the `directives` config key with `[directive(s), value(s)]` tuples:

```php
'directives' => [
    [Directive::IMG, ['images.example.com', Scheme::DATA]],
    [[Directive::SCRIPT, Directive::STYLE], 'cdn.example.com'],
],
```

## Creating a preset

```php
namespace App\Support;

use Spatie\Csp\Directive;
use Spatie\Csp\Keyword;
use Spatie\Csp\Policy;
use Spatie\Csp\Preset;
use Spatie\Csp\Scheme;
use Spatie\Csp\Value;

class MyCspPreset implements Preset
{
    public function configure(Policy $policy): void
    {
        $policy
            ->add(Directive::SCRIPT, 'cdn.example.com')
            ->add([Directive::IMG, Directive::MEDIA], ['media.example.com', Scheme::DATA])
            ->add(Directive::FRAME_ANCESTORS, Keyword::SELF)
            ->add(Directive::UPGRADE_INSECURE_REQUESTS, Value::NO_VALUE)
            ->addNonce(Directive::SCRIPT);
    }
}
```

- `Keyword` cases and `sha256-`, `sha384-` and `sha512-` hashes are quoted automatically. Plain strings are not, so use `Keyword::SELF` instead of `'self'`.
- `Keyword::NONE` must be the only value in a call. It replaces the sources already set for that directive, and adding another source later removes it again.
- Sources from all presets are merged, so one preset cannot remove a single source added by another.

## Policies for specific routes

Pass a preset to the middleware:

```php
Route::get('embed', EmbedController::class)
    ->middleware(AddCspHeaders::class . ':' . EmbedPreset::class);
```

That preset replaces the whole configured policy: `presets`, `directives`, report-only policies and reporting config are not applied. The preset must therefore be complete, not just the extra sources.

`LaravelPulse` is a standalone preset meant for this. Add it to the `middleware` array in `config/pulse.php`, never to the global `presets`.

## Nonces

`Basic` already adds a nonce to `script-src` and `style-src`. Add it to inline tags:

```blade
<script @cspNonce>
    // ...
</script>
```

Use `app('csp-nonce')` to pass the nonce elsewhere, for example `@googlefonts(['nonce' => app('csp-nonce')])`.

- Browsers ignore `'unsafe-inline'` when the same directive contains a nonce or hash.
- Keep nonce protection enabled. Do not disable nonces or add `Keyword::UNSAFE_INLINE` to work around a blocked script or style.
- Only add a nonce to trusted application templates. Never add nonces to user-supplied HTML or scripts, since the nonce authorizes that content to execute.
- Nonces do not cover inline attributes such as `onclick="..."` or `style="..."`. Move those to scripts and stylesheets.
- Do not cache full HTML responses containing nonces, as a nonce must be unique per request.

### Vite

Share one nonce between Vite and this package with a custom generator:

```php
namespace App\Support;

use Illuminate\Support\Facades\Vite;
use Spatie\Csp\Nonce\NonceGenerator;

class LaravelViteNonceGenerator implements NonceGenerator
{
    public function generate(): string
    {
        return Vite::useCspNonce();
    }
}
```

```php
// config/csp.php
'nonce_generator' => App\Support\LaravelViteNonceGenerator::class,
```

The nonce is generated the first time `csp-nonce` is resolved. Make sure that happens before `@vite` is rendered, otherwise the Vite tags get no nonce:

```blade
@php(app('csp-nonce'))
@vite('resources/js/app.js')
```

Do not call `Vite::useCspNonce()` again later in the request: the header and every authorized tag must use the same nonce. In long-running workers, initialize it for each request rather than once when the worker starts.

## Report-only mode and reporting

Use `report_only_presets` and `report_only_directives` to log violations without blocking anything. Move them to `presets` and `directives` once no unexpected violations remain.

```php
'report_uri' => env('CSP_REPORT_URI', 'https://example.com/csp-reports'),
'report_to' => env('CSP_REPORT_TO', 'default'),
'reporting_endpoints' => [
    'default' => 'https://example.com/csp-reports',
],
```

`report_to` is an endpoint name defined in `reporting_endpoints`, not a URL. Set `report_only_uri` or `report_only_to` to send report-only violations elsewhere.

## Meta tag

Only use the meta tag when headers cannot be used, such as for static pages or headers that are too large:

```blade
<head>
    @cspMetaTag
</head>
```

Pass a preset with `@cspMetaTag(App\Support\MyCspPreset::class)`. Browsers ignore `frame-ancestors`, `sandbox`, `report-uri` and report-only policies in meta tags, so use the middleware for those.

## Debugging

- Read the violated directive in the browser console and add the blocked source to that directive only. Avoid wildcards, `Keyword::UNSAFE_INLINE` and `Keyword::UNSAFE_EVAL` as quick fixes.
- No header? Check that the middleware is registered and `CSP_ENABLED` is true. With `APP_DEBUG=true`, headers are also skipped for server errors and while Vite is hot reloading, unless `CSP_ENABLED_WHILE_HOT_RELOADING=true`.
- Existing CSP headers on a response are never overwritten by the middleware.

Test the header in a feature test:

```php
$csp = $this->get('/')->headers->get('Content-Security-Policy');

expect($csp)->toContain('cdn.example.com');
```
