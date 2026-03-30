<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Support\Facades\Auth;

class Admin_orders_controller extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('order_number', 'like', "%{$search}%")
                ->orWhereHas('user', function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('order_status', $request->status);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(10);
        $tab_title = "Manage Orders | Admin";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item"><a href="' . route('home') . '">Home</a></li>
                <li class="breadcrumb-item" aria-current="page">Manage Orders</li>
            </ul>
        ';

        return view('admin_orders.index', compact('orders', 'tab_title', 'bread_crumb'));
    }

    public function show($id)
    {
        $order = Order::with(['items.product', 'user', 'statusHistory.updater'])->findOrFail($id);
        $tab_title = "Order Details | Admin";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item"><a href="' . route('home') . '">Home</a></li>
                <li class="breadcrumb-item"><a href="' . route('admin.orders.index') . '">Manage Orders</a></li>
                <li class="breadcrumb-item" aria-current="page">Order #' . $order->order_number . '</li>
            </ul>
        ';

        return view('admin_orders.show', compact('order', 'tab_title', 'bread_crumb'));
    }

    public function update_status(Request $request, $id)
    {
        $request->validate([
            'order_status' => 'required',
        ]);

        $order = Order::findOrFail($id);

        if ($order->order_status != $request->order_status) {
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'old_status' => $order->order_status,
                'new_status' => $request->order_status,
                'updated_by' => Auth::id(),
                'reason' => $request->reason,
            ]);

            $order->order_status = $request->order_status;
            $order->updated_by_user_id = Auth::id();
            $order->save();
        }

        return back()->with('success', 'Order status updated successfully');
    }
}
