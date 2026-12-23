<?php

if (!function_exists('rupiah')) {
    function rupiah($n): string
    {
        return 'Rp ' . number_format((float) $n, 0, ',', '.');
    }
}

if (!function_exists('order_status_label')) {
    function order_status_label(string $status): string
    {
        return match ($status) {
            'menunggu', 'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'dikonfirmasi', 'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
            'diproses' => 'Diproses',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => ucwords(str_replace('_', ' ', $status)),
        };
    }
}

if (!function_exists('payment_status_label')) {
    function payment_status_label(string $status): string
    {
        return match ($status) {
            'belum_dibayar' => 'Belum Dibayar',
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'lunas' => 'Lunas',
            'dibatalkan' => 'Dibatalkan',
            default => ucwords(str_replace('_', ' ', $status)),
        };
    }
}

if (!function_exists('payment_method_label')) {
    function payment_method_label(string $method): string
    {
        return match ($method) {
            'transfer' => 'Transfer Bank',
            'cod' => 'COD (Bayar di Tempat)',
            'gateway' => 'Payment Gateway',
            default => strtoupper($method),
        };
    }
}

if (!function_exists('badge_class')) {
    function badge_class(string $s): string
    {
        return match ($s) {
            'menunggu', 'menunggu_pembayaran', 'belum_dibayar', 'pending' => 'fk-badge-warn',
            'dikonfirmasi', 'menunggu_konfirmasi', 'menunggu_verifikasi' => 'fk-badge-info',
            'diproses' => 'fk-badge-primary',
            'dikirim' => 'fk-badge-secondary',
            'selesai', 'lunas', 'published', 'resolved' => 'fk-badge-success',
            'dibatalkan', 'hidden', 'dismissed' => 'fk-badge-danger',
            default => 'fk-badge-soft',
        };
    }
}

if (!function_exists('shipping_method_options')) {
    function shipping_method_options(): array
    {
        return [
            'reguler' => [
                'label' => 'Pengiriman Reguler (1–2 hari)',
                'cost' => (int) site('shipping_regular_cost', '15000'),
                'icon' => 'fa-truck',
            ],
            'instan' => [
                'label' => 'Pengiriman Instan Same-Day',
                'cost' => (int) site('shipping_instant_cost', '35000'),
                'icon' => 'fa-bolt',
            ],
            'pickup' => [
                'label' => 'Ambil Sendiri di Toko (Gratis)',
                'cost' => 0,
                'icon' => 'fa-store',
            ],
        ];
    }
}

if (!function_exists('site')) {
    function site(string $key, string $default = ''): string
    {
        return \App\Models\Setting::get($key, $default);
    }
}

if (!function_exists('unread_notif_count')) {
    function unread_notif_count(): int
    {
        if (!auth()->check()) {
            return 0;
        }
        try {
            return auth()->user()->unreadNotifications()->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }
}
