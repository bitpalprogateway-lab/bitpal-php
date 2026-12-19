<?php

declare(strict_types=1);

namespace BitPal\Sdk;

final class Webhook
{
    /** Verify the unmodified request body, before decoding JSON. */
    public static function verify(string $rawBody, ?string $signature, string $secret): bool
    {
        if ($secret === '' || $signature === null || !preg_match('/\A[0-9a-fA-F]{64}\z/', $signature)) {
            return false;
        }

        return hash_equals(hash_hmac('sha256', $rawBody, $secret), strtolower($signature));
    }

    /**
     * Read a signed paid/confirmed notification for one trusted endpoint.
     * Returns null for a signed notification that is not a payment completion event.
     * This is not a substitute for inquiry and reconciliation.
     *
     * @return array{paymentId: string, orderId: string}|null
     */
    public static function notification(string $service, string $rawBody, ?string $signature, string $secret): ?array
    {
        if (!in_array($service, ['tether', 'card'], true)) {
            throw new \InvalidArgumentException('Unsupported webhook service.');
        }
        if (!self::verify($rawBody, $signature, $secret)) {
            throw new \InvalidArgumentException('Invalid webhook signature.');
        }
        $event = json_decode($rawBody, false, 64, JSON_THROW_ON_ERROR | JSON_BIGINT_AS_STRING);
        if (!$event instanceof \stdClass) {
            throw new \UnexpectedValueException('Expected a webhook JSON object.');
        }

        if ($service === 'card') {
            if (($event->event ?? null) !== 'card_to_card.invoice.paid') {
                return null;
            }
            $id = $event->invoiceId ?? null;
            $order = $event->orderId ?? null;
            $pattern = '/\A[1-9][0-9]{0,18}\z/';
        } else {
            if (($event->status ?? null) !== 'confirmed') {
                return null;
            }
            $id = $event->payment_id ?? null;
            $order = $event->order_id ?? null;
            $pattern = '/\A[A-Za-z0-9_-]{1,64}\z/';
        }
        if ((!is_string($id) && !($service === 'card' && is_int($id)))
            || !preg_match($pattern, (string) $id)
            || (!is_string($order) && !is_int($order)) || trim((string) $order) === '') {
            throw new \UnexpectedValueException('Missing or invalid invoice or order ID.');
        }

        return ['paymentId' => (string) $id, 'orderId' => (string) $order];
    }
}
