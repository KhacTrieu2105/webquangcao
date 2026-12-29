<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaymentService
{
    public function isVnpayConfigured(): bool
    {
        return !empty(env('VNPAY_TMN_CODE')) && !empty(env('VNPAY_HASH_SECRET'));
    }

    public function isMomoConfigured(): bool
    {
        return !empty(env('MOMO_PARTNER_CODE')) && !empty(env('MOMO_ACCESS_KEY')) && !empty(env('MOMO_SECRET_KEY'));
    }

    public function buildVnpayUrl(Order $order): string
    {
        $vnpTmnCode = env('VNPAY_TMN_CODE');
        $vnpHashSecret = env('VNPAY_HASH_SECRET');
        $vnpUrl = env('VNPAY_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html');
        $vnpReturnurl = route('payment.vnpay.callback');

        $inputData = [
            'vnp_Version' => '2.1.0',
            'vnp_TmnCode' => $vnpTmnCode,
            'vnp_Amount' => (int) ($order->total_amount * 100),
            'vnp_Command' => 'pay',
            'vnp_CreateDate' => now()->format('YmdHis'),
            'vnp_CurrCode' => 'VND',
            'vnp_IpAddr' => request()->ip() ?: '127.0.0.1',
            'vnp_Locale' => 'vn',
            'vnp_OrderInfo' => 'Thanh toan don hang ' . $order->order_code,
            'vnp_OrderType' => 'billpayment',
            'vnp_ReturnUrl' => $vnpReturnurl,
            'vnp_TxnRef' => $order->order_code,
        ];

        ksort($inputData);
        $query = '';
        $hashdata = '';
        $i = 0;
        foreach ($inputData as $key => $value) {
            if ($i === 1) {
                $hashdata .= '&' . urlencode($key) . '=' . urlencode((string) $value);
            } else {
                $hashdata .= urlencode($key) . '=' . urlencode((string) $value);
                $i = 1;
            }
            $query .= urlencode($key) . '=' . urlencode((string) $value) . '&';
        }

        $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnpHashSecret);
        return $vnpUrl . '?' . $query . 'vnp_SecureHash=' . $vnpSecureHash;
    }

    public function verifyVnpayCallback(array $data): bool
    {
        $vnpHashSecret = env('VNPAY_HASH_SECRET');
        if (!$vnpHashSecret || empty($data['vnp_SecureHash'])) {
            return false;
        }

        $vnpSecureHash = $data['vnp_SecureHash'];
        unset($data['vnp_SecureHash'], $data['vnp_SecureHashType']);
        ksort($data);

        $hashData = '';
        $i = 0;
        foreach ($data as $key => $value) {
            if (str_starts_with($key, 'vnp_')) {
                $hashData .= ($i === 1 ? '&' : '') . urlencode($key) . '=' . urlencode((string) $value);
                $i = 1;
            }
        }

        $secureHash = hash_hmac('sha512', $hashData, $vnpHashSecret);
        return hash_equals($secureHash, $vnpSecureHash) && ($data['vnp_ResponseCode'] ?? '') === '00';
    }

    public function verifyMomoCallback(array $data): bool
    {
        $secretKey = env('MOMO_SECRET_KEY');
        if (!$secretKey) {
            return false;
        }
        $accessKey = env('MOMO_ACCESS_KEY', '');
        $rawHash = "accessKey={$accessKey}"
            . "&amount=" . ($data['amount'] ?? '')
            . "&extraData=" . ($data['extraData'] ?? '')
            . "&message=" . ($data['message'] ?? '')
            . "&orderId=" . ($data['orderId'] ?? '')
            . "&orderInfo=" . ($data['orderInfo'] ?? '')
            . "&orderType=" . ($data['orderType'] ?? '')
            . "&partnerCode=" . ($data['partnerCode'] ?? '')
            . "&payType=" . ($data['payType'] ?? '')
            . "&requestId=" . ($data['requestId'] ?? '')
            . "&responseTime=" . ($data['responseTime'] ?? '')
            . "&resultCode=" . ($data['resultCode'] ?? '')
            . "&transId=" . ($data['transId'] ?? '');

        $expectedSignature = hash_hmac('sha256', $rawHash, $secretKey);
        return hash_equals($expectedSignature, (string) ($data['signature'] ?? ''))
            && (string) ($data['resultCode'] ?? '') === '0';
    }

    public function createMomoPaymentUrl(Order $order): ?string
    {
        $partnerCode = env('MOMO_PARTNER_CODE');
        $accessKey = env('MOMO_ACCESS_KEY');
        $secretKey = env('MOMO_SECRET_KEY');
        $endpoint = env('MOMO_ENDPOINT', 'https://test-payment.momo.vn/v2/gateway/api/create');

        $requestId = (string) Str::uuid();
        $orderId = $order->order_code . '-' . time();
        $amount = (string) ((int) $order->total_amount);
        $orderInfo = "Thanh toan ADMARKET {$order->order_code}";
        $redirectUrl = route('payment.momo.callback');
        $ipnUrl = route('payment.momo.callback');
        $extraData = '';
        $requestType = 'captureWallet';

        $rawHash = "accessKey={$accessKey}&amount={$amount}&extraData={$extraData}&ipnUrl={$ipnUrl}&orderId={$orderId}&orderInfo={$orderInfo}&partnerCode={$partnerCode}&redirectUrl={$redirectUrl}&requestId={$requestId}&requestType={$requestType}";
        $signature = hash_hmac('sha256', $rawHash, $secretKey);

        $response = Http::timeout(10)->post($endpoint, [
            'partnerCode' => $partnerCode,
            'accessKey' => $accessKey,
            'requestId' => $requestId,
            'amount' => $amount,
            'orderId' => $orderId,
            'orderInfo' => $orderInfo,
            'redirectUrl' => $redirectUrl,
            'ipnUrl' => $ipnUrl,
            'extraData' => $extraData,
            'requestType' => $requestType,
            'signature' => $signature,
            'lang' => 'vi',
        ]);

        if ($response->successful() && !empty($response->json('payUrl'))) {
            return $response->json('payUrl');
        }

        return null;
    }
}
