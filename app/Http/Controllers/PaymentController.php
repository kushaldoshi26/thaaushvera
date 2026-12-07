<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    /**
     * Create Razorpay order
     */
    public function createRazorpayOrder(Request $request)
    {
        abort_unless(config('app.storefront_orders_enabled'), 503, 'Online ordering is currently unavailable.');
        $validated = $request->validate(['order_id' => ['required', 'integer']]);
        $order = $request->user()->orders()->findOrFail($validated['order_id']);
        abort_if($order->payment_status === 'paid', 409, 'This order is already paid.');
        abort_unless(config('services.razorpay.key') && config('services.razorpay.secret'), 503, 'Payments are currently unavailable.');

        if ($order->razorpay_order_id) {
            return response()->json([
                'success' => true,
                'razorpay_order_id' => $order->razorpay_order_id,
                'amount' => $order->total_amount,
            ]);
        }

        try {
            $keyId = config('services.razorpay.key');
            $keySecret = config('services.razorpay.secret');

            $response = Http::withBasicAuth($keyId, $keySecret)
                ->post('https://api.razorpay.com/v1/orders', [
                    'amount' => (int) round($order->total_amount * 100),
                    'currency' => 'INR',
                    'receipt' => 'order_rcptid_' . $order->id,
                    'notes' => [
                        'order_id' => $order->id,
                        'user_id' => $order->user_id
                    ]
                ]);

            if ($response->failed()) {
                Log::error('Razorpay order creation failed', [
                    'order_id' => $order->id,
                    'status' => $response->status()
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create Razorpay order',
                ], 500);
            }

            $razorpayOrder = $response->json();
            
            // Save razorpay_order_id to our order
            $order->update(['razorpay_order_id' => $razorpayOrder['id']]);

            return response()->json([
                'success' => true,
                'razorpay_order_id' => $razorpayOrder['id'],
                'amount' => $order->total_amount
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Payment could not be started.',
            ], 500);
        }
    }

    /**
     * Verify Razorpay payment signature
     */
    public function verifyPayment(Request $request)
    {
        abort_unless(config('app.storefront_orders_enabled') && config('services.razorpay.secret'), 503);
        $validated = $request->validate([
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
            'order_id' => 'required|integer',
        ]);
        $order = $request->user()->orders()->findOrFail($validated['order_id']);
        abort_unless($order->razorpay_order_id === $validated['razorpay_order_id'], 422, 'Payment does not match this order.');

        try {
            $orderId = $validated['razorpay_order_id'];
            $paymentId = $validated['razorpay_payment_id'];
            $signature = $validated['razorpay_signature'];

            // Generate signature for verification
            $secret = config('services.razorpay.secret');
            $generatedSignature = hash_hmac('sha256', $orderId . '|' . $paymentId, $secret);

            // Verify signature
            if (!hash_equals($generatedSignature, $signature)) {
                Log::error('Payment signature verification failed', [
                    'order_id' => $validated['order_id'],
                    'razorpay_order_id' => $orderId,
                    'razorpay_payment_id' => $paymentId
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Payment verification failed'
                ], 400);
            }

            $order->update([
                'payment_status' => 'paid',
                'payment_method' => 'razorpay',
                'transaction_id' => $paymentId,
                'razorpay_order_id' => $orderId,
                'status' => 'processing'
            ]);

            Log::info('Payment verified successfully', [
                'order_id' => $order->id,
                'payment_id' => $paymentId
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Payment verified successfully',
                'data' => [
                    'order_id' => $order->id,
                    'payment_id' => $paymentId,
                    'status' => $order->status
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Payment verification error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Payment verification failed',
            ], 500);
        }
    }

    /**
     * Razorpay webhook handler
     */
    public function webhook(Request $request)
    {
        try {
            $webhookSecret = config('services.razorpay.webhook_secret');
            $webhookSignature = $request->header('X-Razorpay-Signature');
            $webhookBody = $request->getContent();

            // Verify webhook signature
            $expectedSignature = hash_hmac('sha256', $webhookBody, $webhookSecret);

            if ($webhookSignature !== $expectedSignature) {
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
                $order->update([
                    'payment_status' => 'failed',
                    'status' => 'cancelled'
                ]);
                
                // Restore stock
                foreach ($order->items as $item) {
                    \App\Models\Product::where('id', $item->product_id)
                        ->increment('stock', $item->quantity);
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
