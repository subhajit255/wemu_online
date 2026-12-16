<?php

namespace Tests\Unit;

use Tests\TestCase;

class StripeSubscriptionPeriodTest extends TestCase
{
    public function test_resolves_top_level_period_timestamps(): void
    {
        $start = 1762300800; // 2025-11-05 00:00:00 UTC
        $end = 1764892800;   // 2025-12-05 00:00:00 UTC

        $stripeSub = (object) [
            'current_period_start' => $start,
            'current_period_end' => $end,
        ];

        $period = resolveStripeSubscriptionPeriod($stripeSub);

        $this->assertSame($start, $period['start']->timestamp);
        $this->assertSame($end, $period['end']->timestamp);
    }

    public function test_resolves_items_level_period_timestamps_for_newer_stripe_api(): void
    {
        $start = 1762300800;
        $end = 1764892800;

        $stripeSub = (object) [
            'current_period_start' => null,
            'current_period_end' => null,
            'items' => (object) [
                'data' => [
                    (object) [
                        'current_period_start' => $start,
                        'current_period_end' => $end,
                    ],
                ],
            ],
        ];

        $period = resolveStripeSubscriptionPeriod($stripeSub);

        $this->assertSame($start, $period['start']->timestamp);
        $this->assertSame($end, $period['end']->timestamp);
        $this->assertNotEquals('1970-01-01', $period['start']->toDateString());
        $this->assertNotEquals('1970-01-01', $period['end']->toDateString());
    }

    public function test_falls_back_to_local_plan_interval_when_stripe_timestamps_are_null(): void
    {
        $stripeSub = (object) [
            'current_period_start' => null,
            'current_period_end' => null,
        ];
        $localPlan = (object) [
            'interval' => 'month',
            'interval_count' => 1,
        ];

        $period = resolveStripeSubscriptionPeriod($stripeSub, $localPlan);

        $this->assertGreaterThan(1970, (int) $period['start']->year);
        $this->assertGreaterThan(1970, (int) $period['end']->year);
        $this->assertTrue($period['end']->greaterThan($period['start']));
    }

    public function test_resolves_invoice_subscription_id_across_stripe_api_versions(): void
    {
        $service = new \App\Services\StripeWebhookService();
        $method = new \ReflectionMethod($service, 'resolveInvoiceSubscriptionId');
        $method->setAccessible(true);

        // Legacy invoice format
        $legacyInvoice = (object) ['subscription' => 'sub_legacy_123'];
        $this->assertSame('sub_legacy_123', $method->invoke($service, $legacyInvoice));

        // 2025-03-31.basil+ invoice format (parent.subscription_details.subscription)
        $modernInvoice = (object) [
            'parent' => (object) [
                'subscription_details' => (object) [
                    'subscription' => 'sub_modern_456',
                ],
            ],
        ];
        $this->assertSame('sub_modern_456', $method->invoke($service, $modernInvoice));

        // Line-item fallback format
        $lineInvoice = (object) [
            'lines' => (object) [
                'data' => [
                    (object) [
                        'parent' => (object) [
                            'subscription_item_details' => (object) [
                                'subscription' => 'sub_line_789',
                            ],
                        ],
                    ],
                ],
            ],
        ];
        $this->assertSame('sub_line_789', $method->invoke($service, $lineInvoice));
    }
}
