<?php

namespace App\Libraries;

class Midtrans
{
    private string $serverKey;
    private string $clientKey;
    private string $snapUrl   = 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    private string $statusUrl = 'https://api.sandbox.midtrans.com/v2/';

    public function __construct()
    {
        $this->serverKey = (string) env('MIDTRANS_SERVER_KEY');
        $this->clientKey = (string) env('MIDTRANS_CLIENT_KEY');
    }

    public function isConfigured(): bool
    {
        return $this->serverKey !== '' && $this->clientKey !== '';
    }

    public function clientKey(): string
    {
        return $this->clientKey;
    }

    // Minta token popup pembayaran (Snap) untuk satu pesanan
    public function createSnapToken(array $order): ?string
    {
        $items = [[
            'id'       => 'PRD-' . $order['product_id'],
            'price'    => (int) $order['price'],
            'quantity' => 1,
            'name'     => mb_substr($order['game_name'] . ' - ' . $order['product_name'], 0, 50),
        ]];

        if ((int) $order['service_fee'] > 0) {
            $items[] = ['id' => 'FEE-SERVICE', 'price' => (int) $order['service_fee'], 'quantity' => 1, 'name' => 'Biaya Layanan'];
        }
        if ((int) $order['payment_fee'] > 0) {
            $items[] = ['id' => 'FEE-PAYMENT', 'price' => (int) $order['payment_fee'], 'quantity' => 1, 'name' => 'Biaya Metode Pembayaran'];
        }

        $data = $this->request('POST', $this->snapUrl, [
            'transaction_details' => [
                'order_id'     => $order['invoice_no'],
                'gross_amount' => (int) $order['total'],
            ],
            'item_details'     => $items,
            'customer_details' => [
                'first_name' => $order['buyer_name'],
                'email'      => $order['buyer_email'],
            ],
            'expiry' => ['unit' => 'hours', 'duration' => 24],
        ]);

        return $data['token'] ?? null;
    }

    // Ambil status transaksi dari Midtrans (null jika belum ada transaksinya)
    public function getStatus(string $orderId): ?array
    {
        $data = $this->request('GET', $this->statusUrl . rawurlencode($orderId) . '/status');

        if (! $data || ($data['status_code'] ?? '') === '404') {
            return null;
        }
        return $data;
    }

    private function request(string $method, string $url, ?array $json = null): ?array
    {
        try {
            $options = [
                'auth'        => [$this->serverKey, ''],
                'headers'     => ['Accept' => 'application/json'],
                'http_errors' => false,
                'timeout'     => 20,
            ];
            if ($json !== null) {
                $options['json'] = $json;
            }

            $res  = \Config\Services::curlrequest()->request($method, $url, $options);
            $body = (string) $res->getBody();
            $data = json_decode($body, true);

            if ($res->getStatusCode() >= 400 || ! is_array($data)) {
                log_message('error', 'Midtrans ' . $res->getStatusCode() . ': ' . $body);
            }

            return is_array($data) ? $data : null;
        } catch (\Throwable $e) {
            log_message('error', 'Midtrans error: ' . $e->getMessage());
            return null;
        }
    }
}