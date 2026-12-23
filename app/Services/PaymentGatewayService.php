<?php

namespace App\Services;

use App\Models\Order;

/**
 * Payment gateway abstraction (Midtrans Snap-ready).
 * When MIDTRANS_ENABLED=false or keys are missing, the app falls back
 * cleanly to manual bank transfer + COD verification.
 */
class PaymentGatewayService
{
    public function isConfigured(): bool
    {
        return (bool) config('services.midtrans.enabled')
            && filled(config('services.midtrans.server_key'))
            && filled(config('services.midtrans.client_key'));
    }

    public function providerName(): string
    {
        return $this->isConfigured() ? 'Midtrans Snap' : 'Transfer Bank Manual / COD';
    }

    /**
     * Prepare payment metadata for an order.
     * Never marks an order as paid without a verified webhook or manual seller approval.
     */
    public function prepare(Order $order): array
    {
        if (!$this->isConfigured()) {
            return [
                'provider' => null,
                'snap_token' => null,
                'reference_code' => 'FKREF-' . strtoupper(substr(md5($order->code . $order->id), 0, 10)),
            ];
        }

        // Integration hook: when midtrans/midtrans-php is installed & configured,
        // generate a real Snap token here via \Midtrans\Snap::getSnapToken($params).
        return [
            'provider' => 'midtrans',
            'snap_token' => null,
            'reference_code' => 'MID-' . $order->code,
        ];
    }
}
