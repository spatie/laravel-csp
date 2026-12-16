# Changelog

All notable changes to `laravel-csp` will be documented in this file

## 3.33.0 - 2026-12-16

### What's changed

- Fix `Policy::add()` so `Keyword::NONE` and `Value::NO_VALUE` apply to every directive in an array. Thanks to @mokshupadhyay in https://github.com/spatie/laravel-csp/pull/234.
- Add the optional `A7sAnalytics` preset, allowing `https://a7s.ai` for scripts and connections without wildcards or `unsafe-inline`. Thanks to @liuxiaopai-ai in https://github.com/spatie/laravel-csp/pull/235.

The A7s Analytics preset is opt-in. Dependency requirements and supported versions are unchanged.

**Full changelog**: https://github.com/spatie/laravel-csp/compare/3.32.0...3.33.0

## 3.32.0 - 2026-11-25

### What's Changed

- Add the opt-in `LaravelPulse` preset for Pulse routes, with a deny-by-default policy and path-scoped Bunny font and stylesheet sources.
- Document the standalone route middleware setup and the inline script/style and `unsafe-eval` permissions required by Pulse's bundled assets.
- Add preset snapshot coverage and a regression test confirming that other routes retain the application's stricter CSP.

No existing presets, dependency requirements, or supported versions change.

Thanks to @sgilberg for the contribution in https://github.com/spatie/laravel-csp/pull/233.

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.31.1...3.32.0

## 3.31.1 - 2026-11-06

### What's Changed

- Fix the Maze preset by allowing `https://api.maze.co` in `connect-src` alongside the existing `https://prompts.maze.co`, and `https://t.maze.co` in `frame-src`, matching [Maze's granular CSP guidance](https://help.maze.co/articles/1170376655-installing-the-maze-snippet-on-your-website).
- Preserve `script-src https://snippet.maze.co`; no wildcards or unrelated preset permissions are added. Update the exact-output preset snapshot.
- Extend the CI matrix to test PHP 8.6 with Laravel 13 (#231).

No API, dependency requirement, or supported-version changes in this patch. Applications with additional CSP headers should ensure those policies also permit the Maze endpoints where intended.

Thanks to @chinmaypurav for the fix in https://github.com/spatie/laravel-csp/pull/232.

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.31.0...3.31.1

## 3.31.0 - 2026-11-04

### What's Changed

* Add a Featurebase preset by @kachelle in https://github.com/spatie/laravel-csp/pull/230
* Add a Cookiebot preset by @kachelle in https://github.com/spatie/laravel-csp/pull/229

### New Contributors

* @kachelle made their first contribution in https://github.com/spatie/laravel-csp/pull/230

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.30.1...3.31.0

## 3.30.1 - 2026-10-26

### What's Changed

- Fix the HotJar preset for the Hotjar-to-Contentsquare migration by allowing https://*.hotjar.io for scripts and images. Existing connection, WebSocket and .com permissions are preserved; no new frame, font or style permissions are added.
- Add regression coverage for standalone HotJar policies and policies combined with the Basic preset.
- Use the Spatie-hosted README ad image.

No API, dependency requirement or supported-version changes. Applications that explicitly define script-src-elem must also add https://*.hotjar.io there; otherwise script elements inherit script-src as before. See [Hotjar's migration FAQ](https://help.hotjar.com/hc/en-us/articles/46691014447761-Moving-from-Hotjar-to-Contentsquare-FAQs).

Thanks to @jackbayliss for the contribution in https://github.com/spatie/laravel-csp/pull/228.

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.30.0...3.30.1

## 3.30.0 - 2026-10-19

### What's Changed

- Add the trusted-types CSP directive and the allow-duplicates keyword, with documentation and regression coverage for enforcing and report-only policies.
- Preserve valid hash-like Trusted Types policy names without quoting them as script hashes.
- Test PHP 8.3, 8.4, and 8.5 with Laravel 12 and 13, using Pest 5 where supported and Pest 4 for compatible older environments. Update the test checkout action to v7.
- Drop end-of-life Laravel 11 support. PHP 8.3 remains supported.

Thanks to @alex-ng-wesoft for the original contribution in #227.

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.29.0...3.30.0

## 3.29.0 - 2026-09-09

### What's Changed

* Add Google Ads preset by @jhhazelaar in https://github.com/spatie/laravel-csp/pull/226

### New Contributors

* @jhhazelaar made their first contribution in https://github.com/spatie/laravel-csp/pull/226

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.28.3...3.29.0

## 3.28.3 - 2026-09-03

### What's Changed

* Fix Intercom preset conflicting with Basic preset by @Seb33300 in https://github.com/spatie/laravel-csp/pull/224

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.28.2...3.28.3

## 3.28.2 - 2026-09-03

### What's Changed

* Add FONT directive to Cloudflare CDN preset by @Seb33300 in https://github.com/spatie/laravel-csp/pull/225

### New Contributors

* @Seb33300 made their first contribution in https://github.com/spatie/laravel-csp/pull/225

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.28.1...3.28.2

## 3.28.1 - 2026-09-01

### What's Changed

* Add child-src to the Sentry preset and correct its comment by @freekmurze in https://github.com/spatie/laravel-csp/pull/223

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.28.0...3.28.1

## 3.28.0 - 2026-09-01

### What's Changed

* Remove dead matrix excludes by @freekmurze in https://github.com/spatie/laravel-csp/pull/220
* Fix #219: replace php-cs-fixer with Pint by @freekmurze in https://github.com/spatie/laravel-csp/pull/221
* Allow blob workers in the Sentry preset by @chinmaypurav in https://github.com/spatie/laravel-csp/pull/222

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.27.0...3.28.0

## 3.27.0 - 2026-08-17

### What's Changed

* chore: update snapshots to Pest V4 by @chinmaypurav in https://github.com/spatie/laravel-csp/pull/216
* chore: Add Firebase CSP by @chinmaypurav in https://github.com/spatie/laravel-csp/pull/215
* Add support for Pest 5 by @freekmurze in https://github.com/spatie/laravel-csp/pull/217

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.26.0...3.27.0

## 3.26.0 - 2026-06-26

### What's Changed

* Add a There There preset by @freekmurze in https://github.com/spatie/laravel-csp/pull/213
* Drop roave/security-advisories to unblock CI by @freekmurze in https://github.com/spatie/laravel-csp/pull/214

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.25.1...3.26.0

## 3.25.1 - 2026-06-02

### What's Changed

* Chore: add Algolia insights domain by @chinmaypurav in https://github.com/spatie/laravel-csp/pull/212

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.25.0...3.25.1

## 3.25.0 - 2026-05-11

### What's Changed

* Support separate report endpoints for the report-only CSP policy by @freekmurze in https://github.com/spatie/laravel-csp/pull/211

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.24.1...3.25.0

## 3.24.1 - 2026-05-04

### What's Changed

* Add `Directive::IMG:Scheme::DATA` for Bootstrap by @weshooper in https://github.com/spatie/laravel-csp/pull/209

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.24.0...3.24.1

## 3.24.0 - 2026-05-04

### What's Changed

* Remove deprecated `block-all-mixed-content` directive from README by @weshooper in https://github.com/spatie/laravel-csp/pull/206
* Add report-to support without removing report-uri by @freekmurze in https://github.com/spatie/laravel-csp/pull/208

### New Contributors

* @weshooper made their first contribution in https://github.com/spatie/laravel-csp/pull/206

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.23.1...3.24.0

## 3.23.1 - 2026-04-30

### What's Changed

* Switch to scoped singletons to support Laravel Octane by @m-fi in https://github.com/spatie/laravel-csp/pull/205

### New Contributors

* @m-fi made their first contribution in https://github.com/spatie/laravel-csp/pull/205

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.23.0...3.23.1

## 3.23.0 - 2026-02-21

### What's Changed

- Add Laravel 13 support

## 3.21.0 - 2025-10-16

### What's Changed

* feat: Add Rollbar CSP preset by @MoT3rror in https://github.com/spatie/laravel-csp/pull/200

### New Contributors

* @MoT3rror made their first contribution in https://github.com/spatie/laravel-csp/pull/200

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.20.0...3.21.0

## 3.20.0 - 2025-10-09

### What's Changed

* Google Maps Preset by @nessimabadi in https://github.com/spatie/laravel-csp/pull/199

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.19.0...3.20.0

## 3.19.0 - 2025-10-07

### What's Changed

* feat: Chargebee CSP Preset by @shawnhooper in https://github.com/spatie/laravel-csp/pull/197
* feat: TrackJS CSP Preset by @shawnhooper in https://github.com/spatie/laravel-csp/pull/198

### New Contributors

* @shawnhooper made their first contribution in https://github.com/spatie/laravel-csp/pull/197

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.18.0...3.19.0

## 3.18.0 - 2025-09-22

### What's Changed

* Feat: add SurveyMonkey preset by @chinmaypurav in https://github.com/spatie/laravel-csp/pull/196

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.17.2...3.18.0

## 3.17.2 - 2025-09-18

### What's Changed

* Fix: update JsDelivr preset to include connect-src directive by @chinmaypurav in https://github.com/spatie/laravel-csp/pull/195

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.17.1...3.17.2

## 3.17.1 - 2025-09-13

### What's Changed

* Update issue template by @AlexVanderbist in https://github.com/spatie/laravel-csp/pull/193
* Add European/German location URL for Sentry by @pelmered in https://github.com/spatie/laravel-csp/pull/194

### New Contributors

* @AlexVanderbist made their first contribution in https://github.com/spatie/laravel-csp/pull/193
* @pelmered made their first contribution in https://github.com/spatie/laravel-csp/pull/194

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.17.0...3.17.1

## 3.17.0 - 2025-08-25

### What's Changed

* Chore: add missing tests for presets by @chinmaypurav in https://github.com/spatie/laravel-csp/pull/192
* Feat: added Alchemer survey preset by @chinmaypurav in https://github.com/spatie/laravel-csp/pull/191
* Fix: vimeo preset by @chinmaypurav in https://github.com/spatie/laravel-csp/pull/190

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.16.0...3.17.0

## 3.16.0 - 2025-08-19

### What's Changed

* feat: add bootstrap preset by @chinmaypurav in https://github.com/spatie/laravel-csp/pull/189
* feat: add vwo preset by @chinmaypurav in https://github.com/spatie/laravel-csp/pull/188
* feat: add maze preset by @chinmaypurav in https://github.com/spatie/laravel-csp/pull/187
* feat: add jquery preset by @chinmaypurav in https://github.com/spatie/laravel-csp/pull/185
* feat: heap analytics preset added by @chinmaypurav in https://github.com/spatie/laravel-csp/pull/186
* feat: add cloudflare cdn preset by @chinmaypurav in https://github.com/spatie/laravel-csp/pull/183
* feat: added google lookerstudio preset by @chinmaypurav in https://github.com/spatie/laravel-csp/pull/184

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.15.0...3.16.0

## 3.15.0 - 2025-08-19

### What's Changed

* feat: sentry preset added by @chinmaypurav in https://github.com/spatie/laravel-csp/pull/182
* feat: whereby CSP preset added by @chinmaypurav in https://github.com/spatie/laravel-csp/pull/181

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.14.0...3.15.0

## 3.14.0 - 2025-08-18

### What's Changed

* Update README.md Vite Nonce Generator Imports by @nessimabadi in https://github.com/spatie/laravel-csp/pull/180
* Feat: add algolia preset by @chinmaypurav in https://github.com/spatie/laravel-csp/pull/179

### New Contributors

* @chinmaypurav made their first contribution in https://github.com/spatie/laravel-csp/pull/179

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.13.1...3.14.0

## 3.13.1 - 2025-06-23

### What's Changed

* Docs|  Hint the usage of a base64-value for generated nonces by @YasserB94 in https://github.com/spatie/laravel-csp/pull/177
* Fix Trusted Types keyword and clarify Preset interface implementation by @leopoletto in https://github.com/spatie/laravel-csp/pull/178

### New Contributors

* @YasserB94 made their first contribution in https://github.com/spatie/laravel-csp/pull/177
* @leopoletto made their first contribution in https://github.com/spatie/laravel-csp/pull/178

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.13.0...3.13.1

## 3.13.0 - 2025-05-23

### What's Changed

* Adds Hireroad/Vacancy Filler Recruitment Preset by @atomicjam in https://github.com/spatie/laravel-csp/pull/176

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.12.0...3.13.0

## 3.12.0 - 2025-05-22

### What's Changed

* Add `Policy@setReportUri()` method by @hivokas in https://github.com/spatie/laravel-csp/pull/175

### New Contributors

* @hivokas made their first contribution in https://github.com/spatie/laravel-csp/pull/175

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.11.1...3.12.0

## 3.11.1 - 2025-05-13

### What's Changed

* Use correct format for directives by @adamjgriffith in https://github.com/spatie/laravel-csp/pull/167
* HotJar Updates for FONT/STYLE/IMG Directives by @atomicjam in https://github.com/spatie/laravel-csp/pull/170
* Fathom Preset Missing Connect by @bashgeek in https://github.com/spatie/laravel-csp/pull/171
* MetaPixel Preset is missing connect by @bashgeek in https://github.com/spatie/laravel-csp/pull/174
* GoogleTagManager Preset Missing URL by @bashgeek in https://github.com/spatie/laravel-csp/pull/173
* GoogleAnalytics Preset Missing Some URL's by @bashgeek in https://github.com/spatie/laravel-csp/pull/172

### New Contributors

* @bashgeek made their first contribution in https://github.com/spatie/laravel-csp/pull/171

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.11.0...3.11.1

## 3.11.0 - 2025-04-28

### What's Changed

* Allow tag manager noscript fallback by @adamjgriffith in https://github.com/spatie/laravel-csp/pull/166

### New Contributors

* @adamjgriffith made their first contribution in https://github.com/spatie/laravel-csp/pull/166

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.10.0...3.11.0

## 3.10.0 - 2025-04-28

### What's Changed

* Add configuration for Vite hot reloading  by @ziadoz in https://github.com/spatie/laravel-csp/pull/165

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.9.0...3.10.0

## 3.9.0 - 2025-04-25

### What's Changed

* Add HotJar preset by @ziadoz in https://github.com/spatie/laravel-csp/pull/163

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.8.2...3.9.0

## 3.8.2 - 2025-04-25

### What's Changed

* Update README.md by @nessimabadi in https://github.com/spatie/laravel-csp/pull/162
* Ensure correct report_uri is applied for report-only CSP policies by @andrextor in https://github.com/spatie/laravel-csp/pull/164

### New Contributors

* @nessimabadi made their first contribution in https://github.com/spatie/laravel-csp/pull/162
* @andrextor made their first contribution in https://github.com/spatie/laravel-csp/pull/164

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.8.1...3.8.2

## 3.8.1 - 2025-04-10

### What's Changed

* Captcha Services Presets by @atomicjam in https://github.com/spatie/laravel-csp/pull/160

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.8.0...3.8.1

## 3.8.0 - 2025-04-08

### What's Changed

* Preset for Meta Pixels by @atomicjam in https://github.com/spatie/laravel-csp/pull/159

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.7.0...3.8.0

## 3.7.0 - 2025-04-08

### What's Changed

* Add Vimeo preset by @rbibby in https://github.com/spatie/laravel-csp/pull/158

### New Contributors

* @rbibby made their first contribution in https://github.com/spatie/laravel-csp/pull/158

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.6.0...3.7.0

## 3.6.0 - 2025-04-04

### What's Changed

* 3 Presets (Stripe, Plausible, TicketTailor) by @atomicjam in https://github.com/spatie/laravel-csp/pull/156
* Skip CSP middleware when Vite is hot reloading by @ziadoz in https://github.com/spatie/laravel-csp/pull/154

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.5.0...3.6.0

## 3.5.0 - 2025-03-28

### What's Changed

* docs: remove return from v3 upgrade guide by @audunru in https://github.com/spatie/laravel-csp/pull/153
* Add Microsoft Clarity Preset by @atomicjam in https://github.com/spatie/laravel-csp/pull/155

### New Contributors

* @audunru made their first contribution in https://github.com/spatie/laravel-csp/pull/153
* @atomicjam made their first contribution in https://github.com/spatie/laravel-csp/pull/155

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.4.0...3.5.0

## 3.4.0 - 2025-03-21

### What's Changed

* Add Cloudflare Web Analytics preset by @ohiader in https://github.com/spatie/laravel-csp/pull/152

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.3.0...3.4.0

## 3.3.0 - 2025-03-20

### What's Changed

* Google TLDs CSP preset by @christianschoenmakers in https://github.com/spatie/laravel-csp/pull/148
* Posthog CSP preset by @christianschoenmakers in https://github.com/spatie/laravel-csp/pull/149

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.2.0...3.3.0

## 3.2.0 - 2025-03-20

### What's Changed

* Intercom preset by @christianschoenmakers in https://github.com/spatie/laravel-csp/pull/147
* Bunny Fonts preset by @ndeblauw in https://github.com/spatie/laravel-csp/pull/150
* Skip CSP middleware when Laravel is rendering an exception by @ziadoz in https://github.com/spatie/laravel-csp/pull/151

### New Contributors

* @christianschoenmakers made their first contribution in https://github.com/spatie/laravel-csp/pull/147
* @ndeblauw made their first contribution in https://github.com/spatie/laravel-csp/pull/150
* @ziadoz made their first contribution in https://github.com/spatie/laravel-csp/pull/151

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.1.0...3.2.0

## 3.1.0 - 2025-03-18

### What's Changed

* Update migration guide to use `$policy` by @patrickomeara in https://github.com/spatie/laravel-csp/pull/144
* Update README.md by @jackbayliss in https://github.com/spatie/laravel-csp/pull/145
* Ensure null values are removed by @jackbayliss in https://github.com/spatie/laravel-csp/pull/146
* Cloudflare Turnstile preset by @ohiader in https://github.com/spatie/laravel-csp/pull/143

### New Contributors

* @patrickomeara made their first contribution in https://github.com/spatie/laravel-csp/pull/144
* @jackbayliss made their first contribution in https://github.com/spatie/laravel-csp/pull/145
* @ohiader made their first contribution in https://github.com/spatie/laravel-csp/pull/143

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/3.0.0...3.1.0

## 2.10.3 - 2025-02-14

### What's Changed

* Add support for Laravel 12 by @mfn in https://github.com/spatie/laravel-csp/pull/136

### New Contributors

* @mfn made their first contribution in https://github.com/spatie/laravel-csp/pull/136

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/2.10.2...2.10.3

## 2.10.2 - 2024-12-30

### What's Changed

* Fix getting Blade compiler by @CicerBro in https://github.com/spatie/laravel-csp/pull/134
* Add ability to skip nonce generation by @juliangums in https://github.com/spatie/laravel-csp/pull/132

### New Contributors

* @CicerBro made their first contribution in https://github.com/spatie/laravel-csp/pull/134
* @juliangums made their first contribution in https://github.com/spatie/laravel-csp/pull/132

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/2.10.1...2.10.2

## 2.10.1 - 2024-09-20

### What's Changed

* Update README.md by @federico-boncaldo in https://github.com/spatie/laravel-csp/pull/127
* chore: update Git Attributes by @owenvoke in https://github.com/spatie/laravel-csp/pull/129
* Mark arguments as nullable in AddCspHeaders by @jnoordsij in https://github.com/spatie/laravel-csp/pull/128

### New Contributors

* @federico-boncaldo made their first contribution in https://github.com/spatie/laravel-csp/pull/127
* @owenvoke made their first contribution in https://github.com/spatie/laravel-csp/pull/129
* @jnoordsij made their first contribution in https://github.com/spatie/laravel-csp/pull/128

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/2.10.0...2.10.1

## 2.10.0 - 2024-06-04

### What's Changed

* feat: added missing 'wasm-unsafe-eval' keyword by @fxnm in https://github.com/spatie/laravel-csp/pull/125

### New Contributors

* @fxnm made their first contribution in https://github.com/spatie/laravel-csp/pull/125

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/2.9.0...2.10.0

## 2.9.0 - 2024-02-27

### What's Changed

* Fix incorrect namespaces in README.md by @dnwjn in https://github.com/spatie/laravel-csp/pull/121
* chore: prepare for laravel 11 by @joostdebruijn in https://github.com/spatie/laravel-csp/pull/124

### New Contributors

* @dnwjn made their first contribution in https://github.com/spatie/laravel-csp/pull/121
* @joostdebruijn made their first contribution in https://github.com/spatie/laravel-csp/pull/124

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/2.8.4...2.9.0

## 2.8.4 - 2024-01-05

### What's Changed

* Removed expired link from readme file by @DevYunus in https://github.com/spatie/laravel-csp/pull/118
* Add require-trusted-types-for directive by @nicolasbeauvais in https://github.com/spatie/laravel-csp/pull/120

### New Contributors

* @DevYunus made their first contribution in https://github.com/spatie/laravel-csp/pull/118
* @nicolasbeauvais made their first contribution in https://github.com/spatie/laravel-csp/pull/120

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/2.8.3...2.8.4

## 2.8.3 - 2023-02-13

### What's Changed

- Add PHP 8.2 Support by @patinthehat in https://github.com/spatie/laravel-csp/pull/109
- Improve grammar and formatting of readme by @rubenvanerk in https://github.com/spatie/laravel-csp/pull/112
- fix github test badge by @askdkc in https://github.com/spatie/laravel-csp/pull/113

### New Contributors

- @patinthehat made their first contribution in https://github.com/spatie/laravel-csp/pull/109
- @rubenvanerk made their first contribution in https://github.com/spatie/laravel-csp/pull/112
- @askdkc made their first contribution in https://github.com/spatie/laravel-csp/pull/113

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/2.8.2...2.8.3

## 2.8.2 - 2022-09-13

### What's Changed

- Add wss: (secure websocket) scheme support by @bitwise-operators in https://github.com/spatie/laravel-csp/pull/105

### New Contributors

- @bitwise-operators made their first contribution in https://github.com/spatie/laravel-csp/pull/105

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/2.8.1...2.8.2

## 2.8.1 - 2022-09-01

### What's Changed

- Lazily register blade directives by @axlon in https://github.com/spatie/laravel-csp/pull/104

### New Contributors

- @axlon made their first contribution in https://github.com/spatie/laravel-csp/pull/104

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/2.8.0...2.8.1

## 2.8.0 - 2022-08-25

### What's Changed

- Fixing readme issues by @lukeclifton in https://github.com/spatie/laravel-csp/pull/88
- Update README.md by @melicerte in https://github.com/spatie/laravel-csp/pull/90
- Update README.md by @melicerte in https://github.com/spatie/laravel-csp/pull/91
- Rewrite tests to use Pest by @Magiczne in https://github.com/spatie/laravel-csp/pull/92
- Wrong method name for Vite nonce by @rcerljenko in https://github.com/spatie/laravel-csp/pull/102
- Adds a new `@cspMetaTag` blade directive by @lukeraymonddowning in https://github.com/spatie/laravel-csp/pull/103

### New Contributors

- @lukeclifton made their first contribution in https://github.com/spatie/laravel-csp/pull/88
- @melicerte made their first contribution in https://github.com/spatie/laravel-csp/pull/90
- @Magiczne made their first contribution in https://github.com/spatie/laravel-csp/pull/92
- @rcerljenko made their first contribution in https://github.com/spatie/laravel-csp/pull/102
- @lukeraymonddowning made their first contribution in https://github.com/spatie/laravel-csp/pull/103

**Full Changelog**: https://github.com/spatie/laravel-csp/compare/2.7.0...2.8.0

## 2.7.0 - 2022-01-13

- support Laravel 9

## 2.6.4 - 2020-12-01

- add support for PHP 8

## 2.6.3 - 2020-10-21

- add prefetch-src directive (#77)

## 2.6.2 - 2020-10-01

- add unsafe-hashes keyword

## 2.6.1 - 2020-09-09

- Add support for Laravel 8

## 2.6.0 - 2020-07-17

- added "report-to" directive (#71)

## 2.5.1 - 2020-03-06

- add websockets scheme support (#65)

## 2.5.0 - 2020-03-03

- Add Laravel 7 support
- Add None override

## 2.4.0 - 2019-09-04

- Add Laravel 6.0 support

## 2.3.0 - 2019-05-23

- add webrtc-src directive

## 2.2.0 - 2019-02-27

- drop support for Laravel 5.7 and below
- drop support for PHP 7.1 and below

## 2.1.3 - 2019-02-27

- add support for Laravel 5.8

## 2.1.2 - 2019-02-04

- replace str_random and starts_with helpers to its class based counterpart

## 2.1.1 - 2019-02-01

- use Arr:: and Str:: functions

## 2.1.0 - 2018-11-12

- add new script and style directives

## 2.0.0 - 2018-11-05

- moved most values in `Value` to `Keyword`
- remove deprecated `cspValue` function

## 1.4.0 - 2018-10-30

- add possibility to change value to no value

## 1.3.3 - 2018-09-04

- support for Laravel 5.7

## 1.3.2 - 2018-08-02

- fix compatibility with Lumen

## 1.3.1 - 2018-08-02

- make compatible with Lumen

## 1.3.0 - 2018-07-27

- add value constant for `data:`

## 1.2.2 - 2018-05-05

- fix blade directive

## 1.2.1 - 2018-04-30

- improvements around quoting values

## 1.2.0 - 2018-04-13

- add `csp_nonce` function

## 1.1.0 - 2018-04-13

- add value constants

## 1.0.5 - 2018-03-08

- add support for PHP 7.0

## 1.0.4 - 2018-03-01

- fix blade directive

## 1.0.3 - 2018-02-21

- improve base profile

## 1.0.2 - 2018-02-20

- fix directory name

## 1.0.1 - 2018-02-20

- fix naming of classes

## 1.0.0 - 2018-02-20

**BROKEN VERSION, DO NOT USE**

- initial release
