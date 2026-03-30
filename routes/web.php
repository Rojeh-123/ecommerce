<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Main_categories_controller;
use App\Http\Controllers\Sub_categories_controller;
use App\Http\Controllers\Products_controller;
use App\Http\Controllers\Products_settings_controller;
use App\Http\Controllers\Cart_wishlist_controller;
use App\Http\Controllers\Small_work_controller;
use App\Http\Controllers\Admin_orders_controller;
use App\Http\Controllers\Orders_controller;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('home');
    }
    else {
        return redirect()->route('login');
    }
})->name('products');

Route::middleware(['auth'])->group(function () {

    /*
     Main Categories Routes
     */

    Route::get('/main_categories', [Main_categories_controller::class , 'index'])->name('main_categories');

    Route::post('/main_categories', [Main_categories_controller::class , 'store'])->name('main_categories.store');

    Route::get('/main_category_edit/{category_id}', [Main_categories_controller::class , 'edit'])->name('main_categories.edit');

    Route::post('/main_categories/update', [Main_categories_controller::class , 'update'])->name('main_categories.update');

    Route::post('/main_categories/{category_id}', [Main_categories_controller::class , 'delete'])->name('main_category.destroy');

    /*
     Sub Categories Routes
     */

    Route::get('main_category/{category_id}', [Sub_categories_controller::class , 'index'])->name('sub_categories.show');

    Route::get('sub_categories/all', [Sub_categories_controller::class , 'show_all'])->name('sub_categories.all');

    Route::post('/sub_categories/store', [Sub_categories_controller::class , 'store'])->name('sub_categories.store');

    Route::get('/sub_category_edit/{category_id}', [Sub_categories_controller::class , 'edit'])->name('sub_categories.edit');

    Route::post('/sub_categories/update', [Sub_categories_controller::class , 'update'])->name('sub_categories.update');

    Route::post('/sub_categories/{category_id}', [Sub_categories_controller::class , 'delete'])->name('sub_category.destroy');

    /*
     Products Routes
     */

    Route::get('/home', [Products_controller::class , 'index'])->name('home');

    Route::get('sub_category/{category_id}', [Products_controller::class , 'show_by_sub_category'])->name('products.show_by_sub_category');

    Route::get('/products', [Products_controller::class , 'index'])->name('products');

    Route::get('/show_product/{product_id}', [Products_controller::class , 'show_product_details'])->name('products.show_details');

    Route::get('/products/create', [Products_controller::class , 'create'])->name('products.create');

    Route::get('/Products/get_sub_categories_by_main_category_id/{main_category_id}', [Products_controller::class , 'get_sub_categories_by_main_category_id'])->name('Products.get_sub_categories_by_main_category_id');

    Route::post('/products', [Products_controller::class , 'store'])->name('products.store');

    Route::post('/products/update', [Products_controller::class , 'update'])->name('products.update');

    Route::post('/products/{product_id}', [Products_controller::class , 'destroy'])->name('product.destroy');

    /*
     Brands Routes
     */

    Route::get('/brands', [Products_settings_controller::class , 'show_brands'])->name('show.brands');

    Route::get('/brand/{brand_id}', [Products_settings_controller::class , 'show_one_brand'])->name('show.one.brands');

    Route::post('/brands', [Products_settings_controller::class , 'store_brand'])->name('store.brand');

    Route::get('/brands_edit/{brand_id}', [Products_settings_controller::class , 'edit_brand'])->name('edit.brand');

    Route::post('/brands/update', [Products_settings_controller::class , 'update_brand'])->name('update.brand');

    Route::post('/brands/{brand_id}', [Products_settings_controller::class , 'destroy_brand'])->name('destroy.brand');

    /*
     Products Colors Routes
     */

    Route::get('/products/colors/{product_id}', [Products_settings_controller::class , 'show_colors'])->name('show.colors');

    Route::post('/store/colors', [Products_settings_controller::class , 'store_color'])->name('store.color');

    Route::post('/destroy/colors/{color_id}', [Products_settings_controller::class , 'destroy_color'])->name('destroy.color');

    /*
     Products Photos Routes
     */

    Route::get('/products/photos/{product_id}', [Products_settings_controller::class , 'show_photos'])->name('show.photos');

    Route::post('/store/photos', [Products_settings_controller::class , 'store_photo'])->name('store.photo');

    Route::post('/destroy/photos/{photo_id}', [Products_settings_controller::class , 'destroy_photo'])->name('destroy.photo');

    /*
     Products Sizes Routes
     */

    Route::get('/products/sizes/{product_id}', [Products_settings_controller::class , 'show_sizes'])->name('show.sizes');

    Route::post('/store/sizes', [Products_settings_controller::class , 'store_size'])->name('store.size');

    Route::post('/destroy/sizes/{size_id}', [Products_settings_controller::class , 'destroy_size'])->name('destroy.size');

    /*
     Products Packagings Routes
     */

    Route::get('/products/packagings/{product_id}', [Products_settings_controller::class , 'show_packagings'])->name('show.packagings');

    Route::post('/store/packagings', [Products_settings_controller::class , 'store_packaging'])->name('store.packaging');

    Route::post('/destroy/packagings/{packaging_id}', [Products_settings_controller::class , 'destroy_packaging'])->name('destroy.packaging');

    /*
     Products Prices Routes
     */

    Route::get('/products/prices/{product_id}', [Products_settings_controller::class , 'show_prices'])->name('show.prices');

    Route::post('/store/prices', [Products_settings_controller::class , 'store_price'])->name('store.price');

    Route::post('/destroy/prices/{price_id}', [Products_settings_controller::class , 'destroy_price'])->name('destroy.price');

    /*
     Products Rates Routes
     */

    Route::post('/store/rates', [Products_settings_controller::class , 'store_rate'])->name('store.rate');

    /*
     Wishlist Routes
     */

    Route::get('/wishlists/{user_id}', [Cart_wishlist_controller::class , 'show_wishlist'])->name('show.wishlist');

    Route::post('/add_to_wishlist/{product_id}', [Cart_wishlist_controller::class , 'add_product_to_wishlist'])->name('store.wishlist');

    Route::post('/remove_from_wishlist/{product_id}', [Cart_wishlist_controller::class , 'remove_product_from_wishlist'])->name('destroy.wishlist');

    /*
     Cart Routes
     */

    Route::get('/carts/{user_id}', [Cart_wishlist_controller::class , 'show_cart'])->name('show.cart');

    Route::post('/add_to_cart/{product_id}', [Cart_wishlist_controller::class , 'add_product_to_cart'])->name('store.cart');

    Route::post('/remove_from_cart/{product_id}', [Cart_wishlist_controller::class , 'remove_product_from_cart'])->name('destroy.cart');

    Route::post('/change_qnty/{product_id}/{operation}', [Cart_wishlist_controller::class , 'change_cart_qnty'])->name('change.qnty');

    /*
     Users Routes
     */

    Route::get('/users', [RegisteredUserController::class , 'show_users'])->name('users');

    Route::post('/user/store', [RegisteredUserController::class , 'store_user'])->name('store.user');

    Route::post('/user/disable/{user_id}', [RegisteredUserController::class , 'disable'])->name('user.disable');

    Route::post('/user/enable/{user_id}', [RegisteredUserController::class , 'enable'])->name('user.enable');

    Route::get('/profile/{user_id}', [RegisteredUserController::class , 'show_profile'])->name('user.profile');

    Route::post('/change_password', [RegisteredUserController::class , 'change_password'])->name('change.password');

    Route::post('/update_profile', [RegisteredUserController::class , 'update'])->name('update.profile');

    Route::get('/get_areas_by_province/{province_id}', [RegisteredUserController::class , 'get_areas_by_province'])->name('get.areas.by.province');

    Route::post('/store_address', [RegisteredUserController::class , 'store_address'])->name('store.address');

    Route::post('/destroy_address/{address_id}', [RegisteredUserController::class , 'destroy_address'])->name('destroy.address');

    /*
     Provinces Routes
     */

    Route::get('/provinces', [Small_work_controller::class , 'show_provinces'])->name('show.provinces');

    Route::post('/store/provinces', [Small_work_controller::class , 'store_province'])->name('store.province');

    Route::post('/destroy/provinces/{province_id}', [Small_work_controller::class , 'destroy_province'])->name('destroy.province');

    Route::post('/province/disable/{province_id}', [Small_work_controller::class , 'disable_province'])->name('province.disable');

    Route::post('/province/enable/{province_id}', [Small_work_controller::class , 'enable_province'])->name('province.enable');

    /*
     Areas Routes
     */

    Route::get('/areas/{province_id}', [Small_work_controller::class , 'show_areas'])->name('show.areas');

    Route::post('/store/areas', [Small_work_controller::class , 'store_area'])->name('store.area');

    Route::post('/destroy/areas/{area_id}', [Small_work_controller::class , 'destroy_area'])->name('destroy.area');

    Route::post('/area/disable/{area_id}', [Small_work_controller::class , 'disable_area'])->name('area.disable');

    Route::post('/area/enable/{area_id}', [Small_work_controller::class , 'enable_area'])->name('area.enable');

    /*
     Terms & Conditions Routes
     */

    Route::get('/terms_and_conditions', [Small_work_controller::class , 'show_terms_and_conditions'])->name('terms.conditions');

    Route::post('/terms_and_conditions/store', [Small_work_controller::class , 'store_terms_and_conditions'])->name('terms.conditions');

    /*
     Payment Methods Routes
     */

    Route::get('/payment_methods', [Small_work_controller::class , 'show_payment_methods'])->name('show.payment.methods');

    Route::post('/payment_methods/store', [Small_work_controller::class , 'store_payment_method'])->name('store.payment.method');

    Route::post('/payment_methods/destroy/{method_id}', [Small_work_controller::class , 'destroy_payment_method'])->name('destroy.payment.method');

    /*
     Delivery Cost Routes
     */

    Route::post('/update_delivery_cost', [Small_work_controller::class , 'update'])->name('delivery_cost.update');

    /*
     Orders Routes (Admin)
     */

    Route::get('/manage_orders', [Admin_orders_controller::class , 'index'])->name('admin.orders.index');
    Route::get('/manage_orders/{id}', [Admin_orders_controller::class , 'show'])->name('admin.orders.show');
    Route::post('/manage_orders/{id}/status', [Admin_orders_controller::class , 'update_status'])->name('admin.orders.update_status');

    /*
     Orders Routes (Customer)
     */

    Route::get('/my_orders', [Orders_controller::class , 'index'])->name('customer.orders.index');
    Route::get('/my_orders/{id}', [Orders_controller::class , 'show'])->name('customer.orders.show');
    Route::post('/my_orders/checkout', [Orders_controller::class , 'store'])->name('customer.orders.store');

});

/*
 Authentication Routes */

Route::get('/login', [RegisteredUserController::class , 'show_login'])->name('login');

Route::post('/login', [RegisteredUserController::class , 'store_login'])->name('login.store');

Route::get('/register', [RegisteredUserController::class , 'create'])->name('register');

Route::post('/register', [RegisteredUserController::class , 'store'])->name('register.store');

Route::get('/logout', [RegisteredUserController::class , 'logout'])->name('logout');