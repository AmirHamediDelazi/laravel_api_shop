<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\Product;

class PaymentController extends ApiController
{
    // add to .env file
    // ZIBAL_IR_API_KEY=zibal
    // ZIBAL_IR_CALLBACK_URL=http://localhost/laravel_api_project/public/payment/verify

    public function send(PaymentRequest $request)
    {
        $totalAmount = 0;
        $deliveryAmount = 0;

        foreach ($request->order_items as $orderItem) {
            $product = Product::findOrFail($orderItem['product_id']);

            if ($product->quantity < $orderItem['quantity']) {
                return $this->errorResponse('The product quantity is incorrect', 422);
            }

            $totalAmount += $product->price * $orderItem['quantity'];
            $deliveryAmount += $product->delivery_amount;
        }

        $payingAmount = $totalAmount + $deliveryAmount;
        $amounts = [
            'totalAmount' => $totalAmount,
            'deliveryAmount' => $deliveryAmount,
            'payingAmount' => $payingAmount
        ];

        $merchant = config('services.payment_gateway.api_key');
        $amount = $payingAmount . '0';
        $mobile = "شماره موبایل";
        $description = "توضیحات";
        $callbackUrl = config('services.payment_gateway.callback_url');
        $result = $this->sendRequest($merchant, $amount, $callbackUrl, $mobile, $description);

        $result = json_decode($result);

        // dd($result);

        if ($result->result == 100) {
            OrderController::create($request, $amounts, $result->trackId);
            $go = "https://gateway.zibal.ir/start/$result->trackId";
            return $this->successResponse([
                'url' => $go
            ]);
        } else {
            return $this->errorResponse('تراکنش با خطا مواجه شد', 422);
        }
    }

    public function verify(PaymentRequest $request)
    {
        $merchant = config('services.payment_gateway.api_key');
        $trackId = $request->trackId;
        $result = json_decode($this->verifyRequest($merchant, $trackId));

        if ($result->result == 100) {
            OrderController::update($trackId, $result->refNumber);
            return $this->successResponse('تراکنش با موفقیت انجام شد');
        } else if ($result->result == 201) {
            return $this->errorResponse('قبلا این تراکنش تایید شده است', 422);
        } else {
            return $this->errorResponse('تراکنش با خطا مواجهه شد', 422);
        }
    }

    public function sendRequest($merchant, $amount, $callbackUrl, $mobile = null, $description = null)
    {
        return $this->curl_post('https://gateway.zibal.ir/v1/request', [
            'merchant' => $merchant,
            'amount' => $amount,
            'callbackUrl' => $callbackUrl,
            'mobile' => $mobile,
            'description' => $description,
        ]);
    }

    function verifyRequest($merchant, $trackId)
    {
        return $this->curl_post('https://gateway.zibal.ir/verify', [
            'merchant' => $merchant,
            'trackId' => $trackId,
        ]);
    }

    public function curl_post($url, $params)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
        ]);
        $res = curl_exec($ch);
        curl_close($ch);

        return $res;
    }
}
