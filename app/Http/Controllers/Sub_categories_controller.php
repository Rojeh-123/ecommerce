<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Main_categories;
use App\Models\Sub_categories;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class Sub_categories_controller extends Controller
{
    public function index($category_id)
    {
        $categories = Sub_categories::with('main_category')->where('main_category_id', $category_id)->get();
        $main_categories = Main_categories::all();
        $main_category = Main_categories::find($category_id);
        $tab_title = $main_category->name . " | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="' . route('main_categories') . '">Main Categories</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    ' . $main_category->name . '
                </li>
            </ul>
        ';

        return view('sub_categories', [
            'categories' => $categories,
            'main_categories' => $main_categories,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]);
    }

    public function show_all()
    {
        $categories = Sub_categories::with('main_category')->get();
        $main_categories = Main_categories::all();
        $tab_title = "Sub Categories | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    Sub Categories
                </li>
            </ul>
        ';

        return view('sub_categories', [
            'categories' => $categories,
            'main_categories' => $main_categories,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'main_category' => 'required',
        ]);

        $category = new Sub_categories();
        $category->name = $request->name;
        $category->main_category_id = $request->main_category;
        $category->created_by_user_id = Auth::user()->id;

        $path = Storage::disk('public')->put('sub_categories', $request->file('photo'));
        $category->photo = $path;

        $category->save();
        return redirect()->back();
    }

    public function edit($category_id){
        return Sub_categories::find($category_id);
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'main_category' => 'required',
        ]);

        $category = Sub_categories::findOrFail($request->category_id);

        $category->name = $request->name;
        $category->main_category_id = $request->main_category;
        $category->updated_by_user_id = Auth::user()->id;

        if ($request->hasFile('photo')) {

            if ($category->photo && Storage::disk('public')->exists($category->photo)) {
                Storage::disk('public')->delete($category->photo);
            }

            $path = Storage::disk('public')->put('sub_categories', $request->file('photo'));
            $category->photo = $path;
        }

        $category->save();

        return redirect()->back();
    }

    public function delete($category_id)
    {
        $category = Sub_categories::find($category_id);
        if($category->photo || $category->photo != ""){
            Storage::disk('public')->delete($category->photo);
        }
        $category->delete();
        return redirect()->back();
    }
}
