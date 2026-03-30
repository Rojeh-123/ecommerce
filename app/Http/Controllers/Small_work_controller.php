<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Province;
use App\Models\Area;
use App\Models\Delivery_cost;
use App\Models\Payment_method;
use App\Models\Terms_and_conditions;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class Small_work_controller extends Controller
{
    /*
        Provinces Section
    */

    public function show_provinces()
    {
        $provinces = Province::all();
        $tab_title = "Provinces | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    Provinces
                </li>
            </ul>
        ';

        return view('provinces', [
            'provinces' => $provinces,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]);
    }

    public function store_province(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $province = new Province();
        $province->name = ucfirst(strtolower($request->name));
        $province->status = 'active';
        $province->created_by_user_id = Auth::user()->id;

        $province->save();
        return redirect()->back();
    }

    public function destroy_province($province_id)
    {
        $province = Province::find($province_id);
        $province->delete();
        return redirect()->back();
    }

    public function disable_province($id)
    {
        $province = Province::findOrFail($id);
        $province->status = 'disabled';
        $province->save();

        return back();
    }

    public function enable_province($id)
    {
        $province = Province::findOrFail($id);
        $province->status = 'active';
        $province->save();

        return back();
    }

    /*
        Areas Section
    */

    public function show_areas($province_id)
    {
        $province = Province::findOrFail($province_id);

        $areas = Area::with('delivery_cost')
            ->where('province_id', $province_id)
            ->get();

        $tab_title = "Areas | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="' . route('show.provinces') . '">' . ($province->name ?? 'Province') . '</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    Areas
                </li>
            </ul>
        ';

        return view('areas', [
            'areas' => $areas,
            'province_id' => $province_id,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]);
    }

    public function store_area(Request $request)
    {
        $request->validate([
            'province_id' => 'required',
            'name' => 'required',
        ]);

        $area = new Area();
        $area->name = ucfirst(strtolower($request->name));
        $area->status = 'active';
        $area->province_id = $request->province_id;
        $area->created_by_user_id = Auth::user()->id;

        $area->save();
        return redirect()->back();
    }

    public function destroy_area($area_id)
    {
        $area = Area::find($area_id);
        $area->delete();
        return redirect()->back();
    }

    public function disable_area($id)
    {
        $area = Area::findOrFail($id);
        $area->status = 'disabled';
        $area->save();

        return back();
    }

    public function enable_area($id)
    {
        $area = Area::findOrFail($id);
        $area->status = 'active';
        $area->save();

        return back();
    }

    /*
        Terms & Conditions Section
    */

    public function show_terms_and_conditions()
    {
        $terms_and_conditions = Terms_and_conditions::first();
        $tab_title = "Terms & Conditions | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    Terms & Conditions
                </li>
            </ul>
        ';
        return view('terms_and_conditions', [
            'terms_and_conditions' => $terms_and_conditions,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]);
    }

    public function store_terms_and_conditions(Request $request)
    {
        $terms = Terms_and_conditions::first();

        if (!$terms) {
            $terms = new Terms_and_conditions();
        }

        $terms->text = $request->text;
        $terms->created_by_user_id = Auth::user()->id;
        $terms->save();

        return response()->json(['success' => true]);
    }

    /*
        Payment Methods Section
    */
    
    public function show_payment_methods()
    {
        $payment_methods = Payment_method::all();
        $tab_title = "Payment Methods | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    Payment Methods
                </li>
            </ul>
        ';
        return view('payment_methods', [
            'methods' => $payment_methods,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]);
    }
    
    public function store_payment_method(Request $request)
    {
        $request->validate([
            'icon' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'name' => 'required',
        ]);

        $method = new Payment_method();
        $method->name = ucfirst(strtolower($request->name));
        $method->created_by_user_id = Auth::user()->id;

        $path = Storage::disk('public')->put('payment_methods', $request->file('icon'));
        $method->icon = $path;

        $method->save();
        return redirect()->back();
    }

    public function destroy_payment_method($method_id)
    {
        $method = Payment_method::find($method_id);
        if($method->icon || $method->icon != ""){
            Storage::disk('public')->delete($method->icon);
        }
        $method->delete();
        return redirect()->back();
    }

    /*
        Delivery Cost Section
    */

    public function update(Request $request)
    {
        $request->validate([
            'area_id' => 'required|exists:areas,id',
            'delivery_cost' => 'required|numeric|min:0',
            'estimated_days' => 'required|numeric|min:0',
            'is_active' => 'required',
        ]);

        $area = Area::find($request->area_id);

        if (!$area) {
            return response()->json(['error' => 'Area not found'], 404);
        }

        $deliveryCost = Delivery_cost::firstOrNew(['area_id' => $area->id]);
        $deliveryCost->fill([
            'province_id' => $area->province_id,
            'delivery_cost' => $request->delivery_cost,
            'estimated_days' => $request->estimated_days,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'updated_by_user_id' => Auth::id(),
        ]);
        $deliveryCost->save();

        return redirect()->back();
    }
}
