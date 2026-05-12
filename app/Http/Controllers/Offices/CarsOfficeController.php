<?php

namespace App\Http\Controllers\Offices;

use App\Http\Controllers\Controller;
use App\Http\Requests\OfficeRequest;
use App\Http\Requests\UpdateOfficeRequest;
use App\Models\CarOffice;
use App\Notifications\ResetPasswordNotification;
use App\Providers\RouteServiceProvider;
use Carbon\Carbon;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CarsOfficeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OfficeRequest $request)
    {
        $request->merge(['password' => Hash::make($request->password),'status' => 'Disabled']);
        $office = CarOffice::create($request->all());
        if ($request->logo) {
            $fileName = uploadImage($request->logo, 'offices/logo');
            $office->logo = $fileName;
        }
        if ($request->license_image) {
            $fileName = uploadImage($request->license_image, 'offices/license');
            $office->license_image = $fileName;
        }
        $office->save();

        event(new Registered($office));
         Auth::guard('web')->login($office);
        return redirect()->route('dashboard');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOfficeRequest $request)
    {
        $office = CarOffice::findOrFail($request->id);
        $request->merge(['password' => Hash::make($request->password)]);
        $office->update($request->all());
        if ($request->logo) {
            $fileName = uploadImage($request->logo, 'offices/logo');
            $office->logo = $fileName;
        }
        if ($request->license_image) {
            $fileName = uploadImage($request->license_image, 'offices/license');
            $office->license_image = $fileName;
        }
        if($request->logo_remove == '1'){
            $path = 'offices/logo' . $office->logo;
            if(Storage::disk('public')->exists($path)){
                Storage::disk('public')->delete($path);
                $office->logo = null;
            }
        }
        if($request->license_image_remove == '1'){
            $path = 'offices/license' . $office->license_image;
            if(Storage::disk('public')->exists($path)){
                Storage::disk('public')->delete($path);
                $office->license_image = null;
            }
        }
        $office->save();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
           'email'=> 'required|email|exists:car_offices,email'
        ]);
        $token = Str::random(64);
        DB::table('password_reset_tokens')->insert([
              'email' => $request->email,
              'token' => $token,
              'created_at' => Carbon::now(),
        ]);
        $user = CarOffice::where('email', $request->email)->first();
        $user->notify(new ResetPasswordNotification($token, $request->email));

        return redirect()->back()->with('status', 'A password change link has been sent to you via email');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'=> 'required|email|exists:car_offices,email',
            'password'=>'required|min:5|confirmed',
            'password_confirmation' => 'required'
         ]);

         $check_token = DB::table('password_reset_tokens')->where([
            'email' => $request->email,
            'token' => $request->token
         ])->first();

         if(!$check_token){
            return back()->with('fail', 'Invalid token');
         }else{
            CarOffice::where('email', $request->email)->update([
                'password' => Hash::make($request->password),
            ]);

            DB::table('password_reset_tokens')->where([
                'email'=> $request->email
            ])->delete();
            return redirect()->route('login')->with('status', 'Your password has been changed! We can login with new password');
         }

    }
}
