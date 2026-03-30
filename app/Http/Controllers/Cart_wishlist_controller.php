<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Wishlist;

class Cart_wishlist_controller extends Controller
{
    /*
     Wishlist Section
     */

    public function show_wishlist($user_id)
    {
        $wishlist_products = Wishlist::with('product')
            ->whereHas('product')
            ->where('user_id', $user_id)
            ->get()
            ->pluck('product');
        $tab_title = "Wishlist | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item"><a href="{{route(\'home\')}}">Home</a></li>
                <li class="breadcrumb-item" aria-current="page">Wishlist</li>
            </ul>
        ';

        return view('wishlist', [
            'wishlist_products' => $wishlist_products,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]);
    }

    public function add_product_to_wishlist($product_id)
    {
        $wishlist = new Wishlist();
        $wishlist->user_id = Auth::user()->id;
        $wishlist->pr_id = $product_id;
        $wishlist->save();

        return redirect()->back();
    }

    public function remove_product_from_wishlist($product_id)
    {
        $wishlistItem = Wishlist::where('user_id', Auth::id())
            ->where('pr_id', $product_id)
            ->first();

        $wishlistItem->delete();

        return redirect()->back();
    }

    /*
     Cart Section
     */

    public function show_cart($user_id)
    {
        $cart_products = Cart::with('product')
            ->whereHas('product')
            ->where('user_id', $user_id)
            ->get();
        $tab_title = "Cart | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item"><a href="{{route(\'home\')}}">Home</a></li>
                <li class="breadcrumb-item" aria-current="page">Cart</li>
            </ul>
        ';

        return view('cart', [
            'cart_products' => $cart_products,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]);
    }

    public function add_product_to_cart($product_id, \Illuminate\Http\Request $request)
    {
        $cart = new Cart();
        $cart->user_id = Auth::user()->id;
        $cart->pr_id = $product_id;
        $cart->qnty = $request->has('quantity') && $request->quantity > 0 ? $request->quantity : 1;
        $cart->color = $request->color;
        $cart->size = $request->size;
        $cart->save();

        return redirect()->back();
    }

    public function remove_product_from_cart($product_id)
    {
        $cart_item = Cart::where('user_id', Auth::id())
            ->where('pr_id', $product_id)
            ->first();

        $cart_item->delete();

        return redirect()->back();
    }

    public function change_cart_qnty($product_id, $operation)
    {
        $cart_item = Cart::where('user_id', Auth::id())
            ->where('pr_id', $product_id)
            ->first();

        if ($operation == "increase") {
            $cart_item->qnty++;
        }
        elseif ($operation == "decrease") {
            $cart_item->qnty--;
        }

        $cart_item->save();
    }
}
