## Laravel CSP

This package (`spatie/laravel-csp`) adds Content Security Policy headers to the responses of a Laravel app. Policies are composed from preset classes and directives configured in `config/csp.php`.

### Conventions

- Register `Spatie\Csp\AddCspHeaders` as middleware in `bootstrap/app.php`, or on specific routes.
- Before writing a custom preset, check `Spatie\Csp\Presets` for an existing one (Google Fonts, Stripe, Sentry, ...).
- Put app-specific sources in a class implementing `Spatie\Csp\Preset` and register it in the `presets` array, next to `Basic`.
- Use the `Directive`, `Keyword`, `Scheme` and `Value` classes. Write `Keyword::SELF`, not the string `'self'`.
- Prefer nonces over `Keyword::UNSAFE_INLINE` for inline scripts and styles.
- Add nonces only to trusted application templates, never user-supplied HTML. Keep nonce-bearing HTML out of full-response caches and use the same nonce for the header and tags within each request.
- Try out policy changes in `report_only_presets` before enforcing them.

@verbatim
<code-snippet name="Create a custom preset" lang="php">
namespace App\Support;

use Spatie\Csp\Directive;
use Spatie\Csp\Policy;
use Spatie\Csp\Preset;

class MyCspPreset implements Preset
{
    public function configure(Policy $policy): void
    {
        $policy
            ->add(Directive::SCRIPT, 'cdn.example.com')
            ->add([Directive::CONNECT, Directive::IMG], 'api.example.com');
    }
}
</code-snippet>

<code-snippet name="Add the nonce to inline scripts and styles" lang="blade">
<script @cspNonce>
    // ...
</script>

<style @cspNonce>
    /* ... */
</style>
</code-snippet>
@endverbatim
