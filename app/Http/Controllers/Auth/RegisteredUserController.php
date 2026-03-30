<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Province;
use App\Models\Area;
use App\Models\Customer_address;
use App\Models\Terms_and_conditions;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class RegisteredUserController extends Controller
{

    public function create()
    {
        $tab_title = "Register | E-commerce";
        $terms = Terms_and_conditions::first();

        return view('register', [
            'tab_title' => $tab_title,
            'terms' => $terms,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'mobile_number' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'gender' => 'required|string|max:255',
            'birthdate' => 'required|string|max:255',
            'photo' => 'nullable|image|max:2048',
        ]);

        $user = User::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'mobile_number' => $request->mobile_number,
            'username' => $request->username,
            'account_type' => 'customer',
            'gender' => $request->gender,
            'birthdate' => $request->birthdate,
            'email_verified_at' => now(),
        ]);

        $path = Storage::disk('public')->put('profile_photos', $request->file('photo'));
        $user->photo = $path;

        $user->created_by_user_id = $user->id;
        $user->save();

        Auth::login($user);

        return redirect()->route('home');
    }

    public function show_login()
    {
        $tab_title = "Log In | E-commerce";
        return view('login', [
            'tab_title' => $tab_title,
        ]);
    }

    public function store_login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ]);
        }

        if(!($user->status == "active")) {
            return back()->withErrors([
                'email' => 'This account is disabled, you can not log in using this account.',
            ]);
        }

        Auth::login($user);

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function show_users()
    {
        $users = User::all();
        $tab_title = "Users | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    Users
                </li>
            </ul>
        ';

        return view('users', [
            'users' => $users,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]);
    }

    public function disable($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'disabled';
        $user->save();

        return back();
    }

    public function enable($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'active';
        $user->save();

        return back();
    }

    public function store_user(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'mobile_number' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'gender' => 'required|string|max:255',
            'birthdate' => 'required|string|max:255',
            'photo' => 'nullable|image|max:2048',
            'account_type' => 'nullable',
        ]);

        $user = User::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'mobile_number' => $request->mobile_number,
            'username' => $request->username,
            'account_type' => $request->account_type,
            'gender' => $request->gender,
            'birthdate' => $request->birthdate,
            'email_verified_at' => now(),
        ]);

        $path = Storage::disk('public')->put('profile_photos', $request->file('photo'));
        $user->photo = $path;

        $user->created_by_user_id = Auth::user()->id;
        $user->save();

        return redirect()->back();
    }

    public function show_profile($user_id)
    {
        $user = User::find($user_id);
        $provinces = Province::all();
        $addresses = Customer_address::with(['customer', 'province', 'area'])
            ->where('customer_id', $user_id)
            ->get();
        $tab_title = $user->username . " Profile | E-commerce";
        $bread_crumb = '
            <ul class="breadcrumb mb-3">
                <li class="breadcrumb-item">
                    <a href="' . route('home') . '">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="' . route('users') . '">Users</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">
                    ' . $user->username . '
                </li>
            </ul>
        ';

        return view('profile', [
            'user' => $user,
            'provinces' => $provinces,
            'addresses' => $addresses,
            'tab_title' => $tab_title,
            'bread_crumb' => $bread_crumb,
        ]); 
    }

    public function change_password(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'old_password' => 'required|string|max:255',
            'password' => 'required|string|min:8',
        ]);

        $user = User::find($request->id);

        if (!$user || !Hash::check($request->old_password, $user->password)) {
            return back()->withErrors([
                'old_password' => 'The old password you entered is incorrect.',
            ]);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->back();
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|',
            'mobile_number' => 'required|string|max:255',
            'username' => 'required|string|max:255|',
            'gender' => 'required|string|max:255',
            'account_type' => 'nullable',
            'birthdate' => 'required|string|max:255',
            'photo' => 'nullable|image|max:2048',
        ]);
        
        $user = User::find($request->id);
        $user->full_name = $request->full_name;
        $user->email = $request->email;
        $user->mobile_number = $request->mobile_number;
        $user->username = $request->username;
        $user->gender = $request->gender;
        $user->birthdate = $request->birthdate;

        if(!(Auth::user()->id == $request->id) && Auth::user()->account_type == "manager" && Auth::user()->status == "active"){
            $user->account_type = $request->account_type;
        }

        if ($request->hasFile('photo')) {

            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            $path = Storage::disk('public')->put('profile_photos', $request->file('photo'));
            $user->photo = $path;
        }

        $user->updated_by_user_id = Auth::user()->id;
        $user->save();

        return redirect()->back();
    }

    public function get_areas_by_province($province_id)
    {
        $areas = Area::with('province')
            ->where('province_id', $province_id)
            ->get();

        return $areas;
    }

    public function store_address(Request $request)
    {
        $validated = $request->validate([
            'address_label' => 'required|string|max:255',
            'location'      => 'required',
            'province'      => 'required|exists:provinces,id',
            'area'          => 'required|exists:areas,id',
            'street_name'   => 'required|string|max:255',
            'building_no'   => 'required|string|max:50',
            'building_name' => 'nullable|string|max:255',
        ]);

        Customer_address::create([
            'customer_id'        => Auth::user()->id,
            'address_label'      => $validated['address_label'],
            'location'           => $validated['location'],
            'province_id'        => $validated['province'],
            'area_id'            => $validated['area'],
            'street_name'        => $validated['street_name'],
            'building_no'        => $validated['building_no'],
            'building_name'      => $validated['building_name'] ?? null,
        ]);

        return redirect()->back();
    }

    public function destroy_address($address_id)
    {
        $address = Customer_address::find($address_id);
        $address->delete();
        return redirect()->back();
    }
}