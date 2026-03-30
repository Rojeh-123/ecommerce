<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Color;
use App\Models\Photo;
use App\Models\Size;
use App\Models\Brands;
use App\Models\Packaging;
use App\Models\Products;
use App\Models\Price;
use App\Models\Rate;

class Products_settings_controller extends Controller
{
    /*
        Brands section
    */

    public function show_brands()
    {
        $brands = Brands::all();
        $tab_title = "Brands | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    Brands
                </li>
            </ul>
        ';

        return view('brands', [
            'brands' => $brands,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]);
    }

    public function show_one_brand($brand_id)
    {
        $brand = Brands::find($brand_id);
        $products = Products::with('brands')
                    ->where('brand_id', $brand_id)
                    ->get();
        $tab_title = $brand->name . " | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="' . route('show.brands') . '">Brands</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    ' . $brand->name . '
                </li>
            </ul>
        ';

        return view('home', [
            'products' => $products,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]);
    }

    public function store_brand(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $brand = new Brands();
        $brand->name = $request->name;
        $brand->created_by_user_id = Auth::user()->id;

        $path = Storage::disk('public')->put('brands_logos', $request->file('logo'));
        $brand->logo = $path;

        $brand->save();
        return redirect()->back();
    }

    public function edit_brand($brand_id)
    {
        return Brands::find($brand_id);
    }

    public function update_brand(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $brand = Brands::findOrFail($request->brand_id);

        $brand->name = $request->name;
        $brand->updated_by_user_id = Auth::user()->id;

        if ($request->hasFile('logo')) {

            if ($brand->logo && Storage::disk('public')->exists($brand->logo)) {
                Storage::disk('public')->delete($brand->logo);
            }

            $path = Storage::disk('public')->put('brands_logos', $request->file('logo'));
            $brand->logo = $path;
        }

        $brand->save();

        return redirect()->back();
    }

    public function destroy_brand($brand_id)
    {
        $brand = Brands::find($brand_id);
        if($brand->logo || $brand->logo != ""){
            Storage::disk('public')->delete($brand->logo);
        }
        $brand->delete();
        return redirect()->back();
    }

    /*
        Colors Section
    */

    public function show_colors($product_id)
    {
        $colors = Color::with('product')
                    ->where('pr_id', $product_id)
                    ->get();
        $product = Products::find($product_id);
        $tab_title = $product->name . " Colors | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="' . route('products.show_details', $product->id) . '">' . $product->name . '</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    Colors
                </li>
            </ul>
        ';

        return view('pr_colors', [
            'colors' => $colors,
            'product_id' => $product_id,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]);
    }

    public function store_color(Request $request)
    {
        $request->validate([
            'pr_id' => 'required',
            'color' => 'required',
        ]);

        $color = new Color();
        $color->pr_id = $request->pr_id;
        $color->color = $request->color;
        $color->created_by_user_id = Auth::user()->id;

        $color->save();
        return redirect()->back();
    }

    public function destroy_color($color_id)
    {
        $color = Color::find($color_id);
        $color->delete();
        return redirect()->back();
    }

    /*
        Photos Section
    */
        
    public function show_photos($product_id)
    {
        $photos = Photo::with('product')
                    ->where('pr_id', $product_id)
                    ->get();
        $product = Products::find($product_id);
        $tab_title = $product->name . " Photos | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="' . route('products.show_details', $product->id) . '">' . $product->name . '</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    Photos
                </li>
            </ul>
        ';

        return view('pr_photos', [
            'photos' => $photos,
            'product_id' => $product_id,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]);
    }

    public function store_photo(Request $request)
    {
        $request->validate([
            'pr_id' => 'required',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $photo = new Photo();
        $photo->pr_id = $request->pr_id;

        $path = Storage::disk('public')->put('products_photos', $request->file('photo'));
        $photo->photo = $path;
        $photo->created_by_user_id = Auth::user()->id;

        $photo->save();
        return redirect()->back();
    }

    public function destroy_photo($photo_id)
    {
        $photo = Photo::find($photo_id);
        if($photo->photo || $photo->photo != ""){
            Storage::disk('public')->delete($photo->photo);
        }
        $photo->delete();
        return redirect()->back();
    }

    /*
        Sizes Section
    */

    public function show_sizes($product_id)
    {
        $sizes = Size::with('product')
                    ->where('pr_id', $product_id)
                    ->get();
        $product = Products::find($product_id);
        $tab_title = $product->name . " Sizes | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="' . route('products.show_details', $product->id) . '">' . $product->name . '</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    Sizes
                </li>
            </ul>
        ';

        return view('pr_sizes', [
            'sizes' => $sizes,
            'product_id' => $product_id,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]);
    }

    public function store_size(Request $request)
    {
        $request->validate([
            'pr_id' => 'required',
            'size' => 'required',
        ]);

        $size = new Size();
        $size->pr_id = $request->pr_id;
        $size->size = ucfirst(strtolower($request->size));
        $size->created_by_user_id = Auth::user()->id;

        $size->save();
        return redirect()->back();
    }

    public function destroy_size($size_id)
    {
        $size = Size::find($size_id);
        $size->delete();
        return redirect()->back();
    }

    /*
        Packagings Section
    */

    public function show_packagings($product_id)
    {
        $packagings = Packaging::with('product')
                    ->where('pr_id', $product_id)
                    ->get();
        $product = Products::find($product_id);
        $tab_title = $product->name . " Packagings | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="' . route('products.show_details', $product->id) . '">' . $product->name . '</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    Packagings
                </li>
            </ul>
        ';

        return view('pr_packagings', [
            'packagings' => $packagings,
            'product_id' => $product_id,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]);
    }

    public function store_packaging(Request $request)
    {
        $request->validate([
            'pr_id' => 'required',
            'name' => 'required',
            'details' => 'required',
        ]);

        $packaging = new Packaging();
        $packaging->pr_id = $request->pr_id;
        $packaging->details = $request->details;
        $packaging->name = ucfirst(strtolower($request->name));
        $packaging->created_by_user_id = Auth::user()->id;

        $packaging->save();
        return redirect()->back();
    }

    public function destroy_packaging($packaging_id)
    {
        $packaging = Packaging::find($packaging_id);
        $packaging->delete();
        return redirect()->back();
    }

    /*
        Prices Section
    */

    public function show_prices($product_id)
    {
        $prices = Price::with('product')
                    ->where('pr_id', $product_id)
                    ->get();
        $product = Products::find($product_id);
        $tab_title = $product->name . " Prices | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="' . route('products.show_details', $product->id) . '">' . $product->name . '</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    Prices
                </li>
            </ul>
        ';

        return view('pr_prices', [
            'prices' => $prices,
            'product_id' => $product_id,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]);
    }

    public function store_price(Request $request)
    {
        $request->validate([
            'pr_id' => 'required',
            'price' => 'required',
            'quantity' => 'required',
            'discount' => 'required',
        ]);

        $price = new Price();
        $price->pr_id = $request->pr_id;
        $price->price = $request->price;
        $price->qnty = $request->quantity;
        $price->discount = $request->discount;
        $price->created_by_user_id = Auth::user()->id;

        $price->save();
        return redirect()->back();
    }

    public function destroy_price($price_id)
    {
        $price = Price::find($price_id);
        $price->delete();
        return redirect()->back();
    }

    /*
        Rates Section
    */

    public function store_rate(Request $request)
    {
        $request->validate([
            'pr_id' => 'required|exists:products,id',
            'rate' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $user_id = Auth::user()->id;

        $existing = Rate::where('pr_id', $request->pr_id)
                        ->where('customer_id', $user_id)
                        ->first();

        if ($existing) {
            $existing->update([
                'rate' => $request->rate,
                'comment' => $request->comment,
                'status' => 1,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Review updated successfully'
            ]);
        }

        Rate::create([
            'pr_id' => $request->pr_id,
            'customer_id' => $user_id,
            'rate' => $request->rate,
            'status' => 1,
            'comment' => $request->comment,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Review submitted successfully'
        ]);
    }
}
