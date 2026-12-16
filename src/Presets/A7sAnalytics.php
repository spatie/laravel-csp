<?php

namespace Spatie\Csp\Presets;

use Spatie\Csp\Directive;
use Spatie\Csp\Policy;
use Spatie\Csp\Preset;

class A7sAnalytics implements Preset
{
    // Allows the A7s.ai (A7s Analytics) tracker script and event collection endpoint (https://a7s.ai/docs/script).
    // The tracker scripts are served from https://a7s.ai/js/* and send events via fetch POST to https://a7s.ai/api/event.
    public function configure(Policy $policy): void
    {
        $policy
            ->add(Directive::SCRIPT, 'https://a7s.ai')
            ->add(Directive::CONNECT, 'https://a7s.ai');
    }
}
