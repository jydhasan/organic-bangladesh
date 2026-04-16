<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to checkout.');
        }

        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $total = $cartItems->sum('subtotal');
        $user = Auth::user();

        return view('checkout.index', compact('cartItems', 'total', 'user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_fullname' => 'required|string|max:255',
            'shipping_email' => 'required|email|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'shipping_city' => 'required|string|max:255',
            'shipping_postal_code' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
            'same_as_shipping' => 'nullable|boolean',
            'billing_fullname' => 'required_if:same_as_shipping,false|string|max:255',
            'billing_email' => 'required_if:same_as_shipping,false|email|max:255',
            'billing_phone' => 'required_if:same_as_shipping,false|string|max:20',
            'billing_address' => 'required_if:same_as_shipping,false|string',
            'billing_city' => 'required_if:same_as_shipping,false|string|max:255',
            'billing_postal_code' => 'nullable|string|max:20',
        ]);

        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Check stock availability
        foreach ($cartItems as $item) {
            if ($item->product->quantity < $item->quantity) {
                return redirect()->back()->with('error', 'Insufficient stock for ' . $item->product->name);
            }
        }

        $grandTotal = $cartItems->sum('subtotal');

        // Create order
        $order = Order::create([
            'order_number' => 'ORD-' . strtoupper(Str::random(10)),
            'user_id' => Auth::id(),
            'status' => 'pending',
            'grand_total' => $grandTotal,
            'item_count' => $cartItems->count(),
            'payment_status' => false,
            'shipping_fullname' => $request->shipping_fullname,
            'shipping_email' => $request->shipping_email,
            'shipping_phone' => $request->shipping_phone,
            'shipping_address' => $request->shipping_address,
            'shipping_city' => $request->shipping_city,
            'shipping_postal_code' => $request->shipping_postal_code,
            'billing_fullname' => $request->same_as_shipping ? $request->shipping_fullname : $request->billing_fullname,
            'billing_email' => $request->same_as_shipping ? $request->shipping_email : $request->billing_email,
            'billing_phone' => $request->same_as_shipping ? $request->shipping_phone : $request->billing_phone,
            'billing_address' => $request->same_as_shipping ? $request->shipping_address : $request->billing_address,
            'billing_city' => $request->same_as_shipping ? $request->shipping_city : $request->billing_city,
            'billing_postal_code' => $request->same_as_shipping ? $request->shipping_postal_code : $request->billing_postal_code,
            'notes' => $request->notes,
        ]);

        // Create order items
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'price' => $item->product->price,
                'quantity' => $item->quantity,
            ]);

            // Update product quantity
            $item->product->decrement('quantity', $item->quantity);
        }

        // Clear cart
        Cart::where('user_id', Auth::id())->delete();

        return redirect()->route('payment.initiate', $order->id)->with('success', 'Order placed successfully. Please proceed to payment.');
    }
}