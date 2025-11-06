<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\MidtransTransaction;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
use Midtrans\Transaction;

class CheckoutController extends Controller
{
    public function __construct()
    {
        // Set Midtrans configuration
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Process checkout and create Midtrans transaction.
     */
    public function checkout(Request $request)
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return redirect()->route('login')->with('error', 'Please login to checkout');
            }

            $cart = Cart::getOrCreateCart($user->id);
            $cartItems = $cart->cartItems()->with('product')->get();

            if ($cartItems->isEmpty()) {
                return redirect()->route('cart.index')->with('error', 'Your cart is empty');
            }

            // Calculate totals
            $subtotal = $cart->total;
            $totalPrice = $subtotal; // No tax or shipping for now

            // Generate order number
            $orderNumber = 'ORD-' . strtoupper(Str::random(10)) . '-' . time();

            // Create order
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => $orderNumber,
                'status' => 'pending',
                'payment_method' => 'midtrans',
                'subtotal' => $subtotal,
                'total_price' => $totalPrice,
            ]);

            // Create order items
            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'name' => $cartItem->product->name,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $cartItem->price,
                    'total_price' => $cartItem->quantity * $cartItem->price,
                ]);
            }

            // Prepare Midtrans transaction
            $transactionDetails = [
                'order_id' => $orderNumber,
                'gross_amount' => (int) $totalPrice,
            ];

            $itemDetails = [];
            foreach ($cartItems as $cartItem) {
                $itemDetails[] = [
                    'id' => (string) $cartItem->product_id,
                    'price' => (int) $cartItem->price,
                    'quantity' => $cartItem->quantity,
                    'name' => $cartItem->product->name,
                ];
            }

            $customerDetails = [
                'first_name' => $user->name,
                'email' => $user->email,
            ];

            $params = [
                'transaction_details' => $transactionDetails,
                'item_details' => $itemDetails,
                'customer_details' => $customerDetails,
                'callbacks' => [
                    'finish' => route('checkout.finish'),
                    'unfinish' => route('checkout.unfinish'),
                    'error' => route('checkout.error'),
                ],
            ];

            try {
                $snapToken = Snap::getSnapToken($params);

                // Save snap token to database
                $order->update(['snap_token' => $snapToken]);

                // Clear cart after creating order
                $cart->cartItems()->delete();

                // Redirect to status page with snap token
                return redirect()->route('checkout.status', ['order' => $order->order_number])
                    ->with('snap_token', $snapToken);
            } catch (\Exception $e) {
                // Log the error
                Log::error('Checkout failed - Midtrans error', [
                    'user_id' => $user->id ?? null,
                    'order_number' => $orderNumber ?? null,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);

                // Delete order if Midtrans fails
                if (isset($order) && $order) {
                    $order->delete();
                }

                return redirect()->route('cart.index')
                    ->with('error', 'Failed to process checkout: ' . $e->getMessage());
            }
        } catch (\Exception $e) {
            // Log the error
            Log::error('Checkout error', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->route('cart.index')
                ->with('error', 'An error occurred during checkout. Please try again.');
        }
    }

    /**
     * Handle Midtrans finish callback.
     */
    public function finish(Request $request)
    {
        $orderNumber = $request->order_id;
        $order = Order::where('order_number', $orderNumber)->first();

        if ($order) {
            $order->update(['status' => 'paid']);

            // Try to save basic history if transaction_id is provided
            if ($request->transaction_id) {
                MidtransTransaction::updateOrCreate(
                    ['transaction_id' => $request->transaction_id],
                    [
                        'order_id' => $order->id,
                        'order_number' => $order->order_number,
                        'transaction_status' => 'settlement',
                        'gross_amount' => $order->total_price,
                        'currency' => 'IDR',
                    ]
                );
            }
        }

        return redirect()->route('checkout.status', ['order' => $orderNumber])
            ->with('success', 'Payment successful!');
    }

    /**
     * Handle Midtrans unfinish callback.
     */
    public function unfinish(Request $request)
    {
        $orderNumber = $request->order_id;
        $order = Order::where('order_number', $orderNumber)->first();

        if ($order) {
            $order->update(['status' => 'pending']);

            // Try to save basic history if transaction_id is provided
            if ($request->transaction_id) {
                MidtransTransaction::updateOrCreate(
                    ['transaction_id' => $request->transaction_id],
                    [
                        'order_id' => $order->id,
                        'order_number' => $order->order_number,
                        'transaction_status' => 'pending',
                        'gross_amount' => $order->total_price,
                        'currency' => 'IDR',
                    ]
                );
            }
        }

        return redirect()->route('checkout.status', ['order' => $orderNumber])
            ->with('warning', 'Payment is pending. Please complete your payment.');
    }

    /**
     * Handle Midtrans error callback.
     */
    public function error(Request $request)
    {
        $orderNumber = $request->order_id;
        $order = Order::where('order_number', $orderNumber)->first();

        if ($order) {
            $order->update(['status' => 'failed']);

            // Try to save basic history if transaction_id is provided
            if ($request->transaction_id) {
                MidtransTransaction::updateOrCreate(
                    ['transaction_id' => $request->transaction_id],
                    [
                        'order_id' => $order->id,
                        'order_number' => $order->order_number,
                        'transaction_status' => 'deny',
                        'gross_amount' => $order->total_price,
                        'currency' => 'IDR',
                    ]
                );
            }
        }

        return redirect()->route('checkout.status', ['order' => $orderNumber])
            ->with('error', 'Payment failed. Please try again.');
    }

    /**
     * Show payment status page.
     */
    public function status(Request $request)
    {
        $orderNumber = $request->order;
        $order = Order::where('order_number', $orderNumber)
            ->with(['orderItems.product', 'latestMidtransTransaction'])
            ->first();

        if (!$order) {
            return redirect()->route('home')->with('error', 'Order not found');
        }

        return view('pages.checkout.status', [
            'order' => $order,
        ]);
    }

    /**
     * Check transaction status from Midtrans API.
     */
    public function checkStatus(Request $request)
    {
        $orderNumber = $request->order;

        $order = Order::where('order_number', $orderNumber)->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found'
            ], 404);
        }

        try {
            // Get latest transaction ID
            $latestTransaction = $order->latestMidtransTransaction;

            if (!$latestTransaction || !$latestTransaction->transaction_id) {
                // Try to get status from Midtrans using order number
                $status = Transaction::status($orderNumber);
            } else {
                // Get status using transaction ID
                $status = Transaction::status($latestTransaction->transaction_id);
            }

            // Convert status object to array for saving
            $statusArray = (array) $status;

            // Create a simple object to pass to saveMidtransHistory
            $notificationData = (object) [
                'transaction_status' => $status->transaction_status ?? null,
                'transaction_id' => $status->transaction_id ?? null,
                'order_id' => $status->order_id ?? $orderNumber,
                'payment_type' => $status->payment_type ?? null,
                'fraud_status' => $status->fraud_status ?? null,
                'gross_amount' => $status->gross_amount ?? $order->total_price,
                'currency' => $status->currency ?? 'IDR',
                'signature_key' => $status->signature_key ?? null,
            ];

            // Save/update history
            $this->saveMidtransHistory($notificationData, $order, $statusArray);

            // Update order status based on transaction status
            $transactionStatus = $status->transaction_status ?? null;
            if ($transactionStatus && in_array($transactionStatus, ['capture', 'settlement'])) {
                $order->update(['status' => 'paid']);
            } elseif ($transactionStatus == 'pending') {
                $order->update(['status' => 'pending']);
            } elseif ($transactionStatus && in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                $orderStatus = $transactionStatus == 'expire' ? 'expired' : ($transactionStatus == 'cancel' ? 'cancelled' : 'failed');
                $order->update(['status' => $orderStatus]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully',
                'status' => $transactionStatus,
                'order_status' => $order->status,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to check transaction status', [
                'error' => $e->getMessage(),
                'order_number' => $orderNumber,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to check status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show success page.
     */
    public function success(Request $request)
    {
        $orderNumber = $request->order;
        $order = Order::where('order_number', $orderNumber)
            ->with('orderItems.product')
            ->first();

        if (!$order) {
            return redirect()->route('home')->with('error', 'Order not found');
        }

        return view('pages.checkout.success', [
            'order' => $order,
        ]);
    }

    /**
     * Save Midtrans transaction history to database.
     */
    private function saveMidtransHistory($notification, $order, $rawData = null)
    {
        try {
            $transactionId = $notification->transaction_id ?? null;

            // Check if transaction already exists
            $existingTransaction = null;
            if ($transactionId) {
                $existingTransaction = MidtransTransaction::where('transaction_id', $transactionId)->first();
            }

            // Get raw notification data
            $rawNotification = $rawData;
            if (!$rawNotification && method_exists($notification, 'getResponse')) {
                $rawNotification = $notification->getResponse();
            } elseif (!$rawNotification) {
                // Fallback: create array from notification object
                $rawNotification = [
                    'transaction_id' => $notification->transaction_id ?? null,
                    'order_id' => $notification->order_id ?? null,
                    'transaction_status' => $notification->transaction_status ?? null,
                    'payment_type' => $notification->payment_type ?? null,
                    'fraud_status' => $notification->fraud_status ?? null,
                    'gross_amount' => $notification->gross_amount ?? null,
                    'currency' => $notification->currency ?? null,
                ];
            }

            $data = [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'transaction_id' => $transactionId ?? 'TEMP-' . time(),
                'transaction_status' => $notification->transaction_status ?? 'unknown',
                'payment_type' => $notification->payment_type ?? null,
                'fraud_status' => $notification->fraud_status ?? null,
                'gross_amount' => $notification->gross_amount ?? $order->total_price,
                'currency' => $notification->currency ?? 'IDR',
                'raw_notification' => $rawNotification,
                'signature_key' => $notification->signature_key ?? null,
            ];

            if ($existingTransaction) {
                // Update existing transaction
                $existingTransaction->update($data);
                return $existingTransaction;
            } else {
                // Create new transaction history
                return MidtransTransaction::create($data);
            }
        } catch (\Exception $e) {
            Log::error('Failed to save Midtrans history', [
                'error' => $e->getMessage(),
                'order_id' => $order->id ?? null,
            ]);
            return null;
        }
    }

    /**
     * Handle Midtrans webhook notification (POST request from Midtrans server).
     * This is the most reliable way to handle payment status updates.
     * 
     * Configure this URL in Midtrans Dashboard:
     * Settings > Configuration > Payment Notification URL
     * Example: https://yourdomain.com/checkout/webhook
     */
    public function webhook(Request $request)
    {
        Log::info('Midtrans webhook received', [
            'request' => $request->all(),
        ]);

        try {
            $notification = new Notification();

            $orderNumber = $notification->order_id;
            $transactionStatus = $notification->transaction_status;
            $fraudStatus = $notification->fraud_status;
            $paymentType = $notification->payment_type;

            $order = Order::where('order_number', $orderNumber)->first();

            if (!$order) {
                Log::warning('Midtrans webhook: Order not found', [
                    'order_id' => $orderNumber,
                    'transaction_status' => $transactionStatus,
                ]);
                return response()->json(['message' => 'Order not found'], 404);
            }

            // Save transaction history with raw request data
            $this->saveMidtransHistory($notification, $order, $request->all());

            // Handle different transaction statuses
            if ($transactionStatus == 'capture') {
                // For credit card transaction, check fraud status
                if ($paymentType == 'credit_card') {
                    if ($fraudStatus == 'challenge') {
                        // Set transaction status on your database to 'challenge'
                        $order->update(['status' => 'challenge']);
                    } else if ($fraudStatus == 'accept') {
                        // Transaction success
                        $order->update(['status' => 'paid']);
                    }
                } else {
                    // Other payment types
                    $order->update(['status' => 'paid']);
                }
            } else if ($transactionStatus == 'settlement') {
                // Transaction is settled
                $order->update(['status' => 'paid']);
            } else if ($transactionStatus == 'pending') {
                // Waiting for payment
                $order->update(['status' => 'pending']);
            } else if ($transactionStatus == 'deny') {
                // Payment denied
                $order->update(['status' => 'failed']);
            } else if ($transactionStatus == 'expire') {
                // Payment expired
                $order->update(['status' => 'expired']);
            } else if ($transactionStatus == 'cancel') {
                // Payment cancelled
                $order->update(['status' => 'cancelled']);
            }

            Log::info('Midtrans webhook processed', [
                'order_id' => $orderNumber,
                'transaction_status' => $transactionStatus,
                'order_status' => $order->status,
            ]);

            return response()->json(['message' => 'Webhook processed'], 200);
        } catch (\Exception $e) {
            Log::error('Midtrans webhook error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['message' => 'Webhook processing failed'], 500);
        }
    }
}
