<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Razorpay webhook handler
     */
    public function webhook(Request $request)
    {
        try {
            $webhookSecret = config('services.razorpay.webhook_secret');
            $webhookSignature = $request->header('X-Razorpay-Signature');
            $webhookBody = $request->getContent();

            if (!$webhookSecret || !$webhookSignature) {
                return response()->json(['error' => 'Webhook not configured'], 400);
            }

            // Verify webhook signature
            $expectedSignature = hash_hmac('sha256', $webhookBody, $webhookSecret);

            if (!hash_equals($expectedSignature, $webhookSignature)) {
                Log::error('Webhook signature verification failed');
                return response()->json(['error' => 'Invalid signature'], 400);
            }

            $payload = json_decode($webhookBody, true);
            $event = $payload['event'];

            // Handle different webhook events
            switch ($event) {
                case 'payment.captured':
                    $this->handlePaymentCaptured($payload['payload']['payment']['entity']);
                    break;

                case 'payment.failed':
                    $this->handlePaymentFailed($payload['payload']['payment']['entity']);
                    break;

                case 'order.paid':
                    $this->handleOrderPaid($payload['payload']['order']['entity']);
                    break;

                default:
                    Log::info('Unhandled webhook event', ['event' => $event]);
            }

            return response()->json(['status' => 'success'], 200);

        } catch (\Exception $e) {
            Log::error('Webhook processing error', [
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Webhook processing failed'], 500);
        }
    }

    private function handlePaymentCaptured($payment)
    {
        $orderId = $payment['notes']['order_id'] ?? null;
        
        if ($orderId) {
            $order = Order::find($orderId);
            if ($order) {
                $order->update([
                    'payment_status' => 'paid',
                    'transaction_id' => $payment['id'],
                    'status' => 'processing'
                ]);
                
                Log::info('Payment captured via webhook', ['order_id' => $orderId]);
            }
        }
    }

    private function handlePaymentFailed($payment)
    {
        $orderId = $payment['notes']['order_id'] ?? null;
        
        if ($orderId) {
            $order = Order::find($orderId);
            if ($order) {
                // The customer can retry, so the order stays open.
                if ($order->payment_status !== 'paid') {
                    $order->update(['payment_status' => 'failed']);
                }

                Log::info('Payment failed via webhook', ['order_id' => $orderId]);
            }
        }
    }

    private function handleOrderPaid($orderData)
    {
        Log::info('Order paid webhook received', ['order_data' => $orderData]);
    }
}
