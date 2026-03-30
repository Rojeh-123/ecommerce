<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Orders_controller extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->orderBy('created_at', 'desc')->paginate(10);

        $tab_title = "My Orders | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    My Orders
                </li>
            </ul>
        ';

        return view('customer_orders.index', compact('orders', 'tab_title', 'bread_crumb'));
    }

    public function show($id)
    {
        $order = Order::with(['items.product', 'statusHistory'])->where('user_id', Auth::id())->findOrFail($id);

        $tab_title = "Order Details | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="' . route('customer.orders.index') . '">My Orders</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    Order #' . $order->order_number . '
                </li>
            </ul>
        ';

        return view('customer_orders.show', compact('order', 'tab_title', 'bread_crumb'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'delivery_name' => 'required|string|max:255',
            'delivery_number' => 'required|string|max:255',
            'area_id' => 'required|integer',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string'
        ]);

        $cartItems = Cart::with('product')->whereHas('product')->where('user_id', Auth::id())->get();
        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Your cart is empty.');
        }

        $base_subtotal = 0;
        $discount = 0;
        foreach ($cartItems as $item) {
            // Find the best quantity tier offer
            $bestPrice = \App\Models\Price::where('pr_id', $item->pr_id)
                ->where('qnty', '<=', $item->qnty)
                ->orderByDesc('qnty')
                ->first();

            $base_unit_price = $item->product->price;
            $unit_price = $base_unit_price;

            if ($bestPrice) {
                // If tier explicitly changes price, use that as the starting point
                $tier_price = $bestPrice->price > 0 ? $bestPrice->price : $base_unit_price;

                // Subtract the percentage discount defined in the offer
                $discount_amount = $tier_price * ($bestPrice->discount / 100);
                $unit_price = $tier_price - $discount_amount;
            }

            $item->_computed_price = $unit_price; // Save for creation step

            $base_subtotal += ($base_unit_price * $item->qnty);
            $discount += (($base_unit_price - $unit_price) * $item->qnty);
        }

        $subtotal = $base_subtotal;
        $delivery_fee = config('services.delivery.default_fee', 10); // Standard fallback
        $total = $subtotal - $discount + $delivery_fee;

        $order = Order::create([
            'order_number' => strtoupper(Str::random(10)),
            'user_id' => Auth::id(),
            'delivery_name' => $request->delivery_name,
            'delivery_number' => $request->delivery_number,
            'area_id' => $request->area_id,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'delivery_fee' => $delivery_fee,
            'total' => $total,
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
            'order_status' => 'new',
            'notes' => $request->notes,
            'created_by_user_id' => Auth::id(),
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->pr_id,
                'product_name' => $item->product->name,
                'qty' => $item->qnty,
                'unit_price' => $item->_computed_price,
                'total_price' => $item->_computed_price * $item->qnty,
                'color' => $item->color,
                'size' => $item->size,
                'created_by_user_id' => Auth::id(),
            ]);
        }

        // Clear cart
        Cart::where('user_id', Auth::id())->delete();

        return redirect()->route('customer.orders.show', $order->id)->with('success', 'Order placed successfully.');
    }
}
