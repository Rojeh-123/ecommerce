<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Main_categories;
use App\Models\Sub_categories;
use App\Models\Brands;
use App\Models\Products;
use App\Models\Color;
use App\Models\Size;
use App\Models\Price;
use App\Models\Photo;
use App\Models\Packaging;
use App\Models\Rate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class Products_controller extends Controller
{

    public function index(Request $request)
    {
        $products = Products::all();
        $tab_title = "Products | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    Products
                </li>
            </ul>
        ';

        return view('home', [
            'products' => $products,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]);
    }

    public function show_product_details($product_id)
    {
        $rates          = Rate::where('pr_id', $product_id)->orderBy('updated_at', 'desc')->paginate(5);
        $all_rates      = Rate::where('pr_id', $product_id)->get();
        $product        = Products::find($product_id);
        $colors         = Color::where('pr_id', $product_id)->get();
        $sizes          = Size::where('pr_id', $product_id)->get();
        $prices         = Price::where('pr_id', $product_id)->get();
        $photos         = Photo::where('pr_id', $product_id)->get();
        $packagings     = Packaging::where('pr_id', $product_id)->get();
        $categories     = Main_categories::all();
        $main_category  = Main_categories::where('id', $product->main_category_id)->first();
        $sub_category   = Sub_categories::where('id', $product->sub_category_id)->first();
        $brand          = Brands::where('id', $product->brand_id)->first();
        $brands         = Brands::all();
        $avg_rating     = $all_rates->avg('rate') ?? 0;
        $total_count    = $all_rates->count();
        $stars_count    = [
            5 => $all_rates->where('rate', 5)->count(),
            4 => $all_rates->where('rate', 4)->count(),
            3 => $all_rates->where('rate', 3)->count(),
            2 => $all_rates->where('rate', 2)->count(),
            1 => $all_rates->where('rate', 1)->count(),
        ];
        $tab_title      = $product->name  . " | E-commerce";
        $bread_crumb    = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="' . route('products') . '">Products</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    ' . $product->name . '
                </li>
            </ul>
        ';

        return view('product_details', [
            'product'       => $product,
            'main_category' => $main_category,
            'sub_category'  => $sub_category,
            'brand'         => $brand,
            'colors'        => $colors,
            'sizes'         => $sizes,
            'prices'        => $prices,
            'photos'        => $photos,
            'packagings'    => $packagings,
            'rates'         => $rates,
            'total_count'   => $total_count,
            'stars_count'   => $stars_count,
            'avg_rating'    => $avg_rating,
            'categories'    => $categories,
            'brands'        => $brands,
            'tab_title'     => $tab_title,
            'bread_crumb'   => $bread_crumb,
        ]);
    }

    public function show_by_sub_category($category_id)
    {
        $category = Sub_categories::find($category_id);
        $sub_category = Sub_categories::with('main_category')->find($category_id);
        $main_category = $sub_category->main_category;
        $products = Products::with('sub_categories')->where('sub_category_id', $category_id)->get();
        $tab_title = $category->name . " | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="' . route('main_categories') . '">' . $main_category->name . '</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    ' . $category->name . '
                </li>
            </ul>
        ';

        return view('home', [
            'products' => $products,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]);
    }

    public function create()
    {
        $categories = Main_categories::all();
        $brands = Brands::all();
        $tab_title = "Add Product | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="' . route('products') . '">Products</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    Add Product
                </li>
            </ul>
        ';

        return view('add_product', [
            'categories' => $categories,
            'brands' => $brands,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]);
    }

    public function get_sub_categories_by_main_category_id($main_category_id)
    {
        $sub_categories = Sub_categories::where('main_category_id', $main_category_id)->get();
        return response()->json($sub_categories);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric'],
            'brand_id' => ['required', 'exists:brands,id'],
            'main_category_id' => ['required', 'exists:main_categories,id'],
            'sub_category_id' => ['required', 'exists:sub_categories,id'],
            'description' => ['required', 'string'],
            'datasheet' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,csv,txt,xml,json,html', 'max:10240'],
            'qnty' => ['required', 'integer', 'min:0'],
        ]);

        $product = new Products();
        $product->name = $request->name;
        $product->model = $request->model;
        $product->price = $request->price;
        $product->brand_id = $request->brand_id;
        $product->main_category_id = $request->main_category_id;
        $product->sub_category_id = $request->sub_category_id;
        $product->description = $request->description;
        $product->created_by_user_id = Auth::user()->id;

        $path = Storage::disk('public')->put('products_datasheets', $request->file('datasheet'));
        $product->datasheet = $path;

        $product->save();

        return redirect()->route('products.show_details', $product->id);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => ['required', 'exists:products,id'],
            'name' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric'],
            'brand_id' => ['required', 'exists:brands,id'],
            'main_category_id' => ['required', 'exists:main_categories,id'],
            'sub_category_id' => ['required', 'exists:sub_categories,id'],
            'description' => ['required', 'string'],
            'datasheet' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,csv,txt,xml,json,html', 'max:10240'],
            'qnty' => ['required', 'integer', 'min:0'],
        ]);

        $product = Products::findOrFail($request->id);

        $product->name = $request->name;
        $product->model = $request->model;
        $product->price = $request->price;
        $product->brand_id = $request->brand_id;
        $product->main_category_id = $request->main_category_id;
        $product->sub_category_id = $request->sub_category_id;
        $product->description = $request->description;
        $product->qnty = $request->qnty;
        $product->updated_by_user_id = Auth::user()->id;

        if ($request->hasFile('datasheet')) {
            if ($product->datasheet && Storage::disk('public')->exists($product->datasheet)) {
                Storage::disk('public')->delete($product->datasheet);
            }
            $path = Storage::disk('public')->put('products_datasheets', $request->file('datasheet'));
            $product->datasheet = $path;
        }

        $product->save();

        return redirect()->back();
    }

    public function destroy($product_id)
    {
        $product = Products::find($product_id);
        $category_id = $product->sub_category_id;

        if($product->datasheet || $product->datasheet != ""){
            Storage::disk('public')->delete($product->datasheet);
        }
        $product->delete();

        return redirect()->route("products.show_by_sub_category", $category_id);
    }
}
