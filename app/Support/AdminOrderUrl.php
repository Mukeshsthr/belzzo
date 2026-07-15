<?php

namespace App\Support;

class AdminOrderUrl
{
    /**
     * URL-safe base64 segment (no padding, no +/).
     */
    public static function encodeSegment(int|string $value): string
    {
        return rtrim(strtr(base64_encode((string) $value), '+/', '-_'), '=');
    }

    public static function decodeSegment(string $value): string
    {
        $normalized = strtr($value, '-_', '+/');
        $padding    = (4 - strlen($normalized) % 4) % 4;

        return (string) base64_decode($normalized . str_repeat('=', $padding), true);
    }

    private static function adminBase(): string
    {
        return rtrim((string) config('app.url'), '/') . '/admin/';
    }

    public static function viewOrder(int $orderId, int $orderStatus): string
    {
        return self::adminBase() . 'view-order/'
            . self::encodeSegment($orderStatus) . '/'
            . self::encodeSegment($orderId);
    }

    public static function customerProfile(int $userId): string
    {
        return self::adminBase() . 'customer-profile/' . self::encodeSegment($userId);
    }

    public static function customerOrders(int $userId): string
    {
        return self::adminBase() . 'customer-orders/' . self::encodeSegment($userId);
    }

    public static function customerBillingAddress(int $userId): string
    {
        return self::adminBase() . 'customer-profile-billing-address/' . self::encodeSegment($userId);
    }

    /**
     * @return array{order_id: int, order_status: int}
     */
    public static function decodeViewOrderParams(string $type, string $id): array
    {
        return [
            'order_id'     => (int) self::decodeSegment($id),
            'order_status' => (int) self::decodeSegment($type),
        ];
    }
}
