<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Main_categories;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class Main_categories_controller extends Controller
{
    public function index()
    {
        $categories = Main_categories::all();
        $tab_title = "Main Categories | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    Main Categories
                </li>
            </ul>
        ';
        
        return view('main_categories', [
            'categories' => $categories,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $category = new Main_categories();
        $category->name = $request->name;
        $category->created_by_user_id = Auth::user()->id;

        $path = Storage::disk('public')->put('main_categories', $request->file('photo'));
        $category->photo = $path;

        $category->save();
        return redirect()->back();
    }

    public function edit($category_id)
    {
        return Main_categories::find($category_id);
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $category = Main_categories::findOrFail($request->category_id);

        $category->name = $request->name;
        $category->updated_by_user_id = Auth::user()->id;

        if ($request->hasFile('photo')) {

            if ($category->photo && Storage::disk('public')->exists($category->photo)) {
                Storage::disk('public')->delete($category->photo);
            }

            $path = Storage::disk('public')->put('main_categories', $request->file('photo'));
            $category->photo = $path;
        }

        $category->save();

        return redirect()->back();
    }

    public function delete($category_id)
    {
        $category = Main_categories::find($category_id);
        if($category->photo || $category->photo != ""){
            Storage::disk('public')->delete($category->photo);
        }
        $category->delete();
        return redirect()->back();
    }
}
