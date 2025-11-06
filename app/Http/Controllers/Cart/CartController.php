<?php

namespace App\Http\Controllers\Cart;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display the cart page.
     */
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to view your cart');
        }

        $cart = Cart::getOrCreateCart($user->id);
        $cartItems = $cart->cartItems()->with('product')->get();

        return view('pages.cart.index', [
            'cart' => $cart,
            'cartItems' => $cartItems,
        ]);
    }

    /**
     * Add product to cart.
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to add items to cart'
            ], 401);
        }

        $product = Product::findOrFail($request->product_id);
        $cart = Cart::getOrCreateCart($user->id);

        // Check if product already in cart
        $cartItem = $cart->cartItems()->where('product_id', $product->id)->first();

        if ($cartItem) {
            // Update quantity
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            // Create new cart item
            $cartItem = CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->price,
            ]);
        }

        $cart->refresh();
        $cartItem->load('product');

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart',
            'cart_item' => [
                'id' => $cartItem->id,
                'product_id' => $cartItem->product_id,
                'product_name' => $cartItem->product->name,
                'quantity' => $cartItem->quantity,
                'price' => (float) $cartItem->price,
                'subtotal' => (float) ($cartItem->quantity * $cartItem->price),
            ],
            'cart_total' => (float) $cart->total,
            'cart_items_count' => $cart->total_items,
        ]);
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to update cart'
            ], 401);
        }

        $cartItem = CartItem::whereHas('cart', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->findOrFail($id);

        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        $cart = $cartItem->cart;
        $cart->refresh();

        return response()->json([
            'success' => true,
            'message' => 'Cart updated',
            'cart_item' => [
                'id' => $cartItem->id,
                'product_id' => $cartItem->product_id,
                'quantity' => $cartItem->quantity,
                'price' => (float) $cartItem->price,
                'subtotal' => (float) ($cartItem->quantity * $cartItem->price),
            ],
            'cart_total' => (float) $cart->total,
            'cart_items_count' => $cart->total_items,
        ]);
    }

    /**
     * Remove item from cart.
     */
    public function remove($id)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to remove items from cart'
            ], 401);
        }

        $cartItem = CartItem::whereHas('cart', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->findOrFail($id);

        $cart = $cartItem->cart;
        $cartItem->delete();

        $cart->refresh();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart',
            'cart_total' => (float) $cart->total,
            'cart_items_count' => $cart->total_items,
        ]);
    }

    /**
     * Get cart summary (for AJAX requests).
     */
    public function summary()
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'cart_items_count' => 0,
                'cart_total' => 0,
            ]);
        }

        $cart = Cart::getOrCreateCart($user->id);
        $cart->load('cartItems');

        return response()->json([
            'success' => true,
            'cart_items_count' => $cart->total_items,
            'cart_total' => (float) $cart->total,
        ]);
    }
}
