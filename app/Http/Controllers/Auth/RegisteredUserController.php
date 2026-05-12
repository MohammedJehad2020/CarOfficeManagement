<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\OfficeRequest;
use App\Models\CarOffice;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(OfficeRequest $request)
    {
        // dd($request);
        // $request->validate([
            // 'name' => ['required', 'string', 'max:255'],
            // 'email' => ['required', 'string', 'email', 'max:255', 'unique:'.CarOffice::class],
            // 'password' => ['required', 'confirmed', Rules\Password::defaults()],
        // ]);
        // dd($request);
        $office = CarOffice::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone'=> $request->phone,
            'mobile' => $request->mobile,
            'address' => $request->address ,
            'owner_name' => $request->owner_name ,
            'license_expire' => $request->license_expire ,
        ]);

        event(new Registered($office));

        Auth::login($office);

        // return redirect()->route('dashboard');
    }
}
