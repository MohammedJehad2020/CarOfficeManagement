<?php

namespace App\Http\Controllers\Api\Auth;

use App\Events\TestSendNotification;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\OfficeLoginRequest;
use App\Http\Requests\OfficeRequest;
use App\Http\Requests\OfficeSettingsRequest;
use App\Http\Requests\UpdateOfficeRequest;
use App\Http\Resources\Office\OfficeResource;
use App\Http\Resources\OfficeSettings\OfficeSettingsResource;
use App\Models\CarOffice;
use App\Models\OfficeSetting;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class OfficeController extends Controller
{
    public function login(OfficeLoginRequest $request)
    {
        try{
            $office = CarOffice::where('email', $request->email)->first();
            if ($office && Hash::check($request->password, $office->password)) {
                $device = $request->input('device_name', $request->userAgent());
                $token = $office->createToken($device);
                $data = [
                    'access_token' => $token->plainTextToken,
                    'userInfo' => new OfficeResource($office),
                ];
                return apiResponse($data,true,[],t('Success'), 200);
            }
            return apiResponse(null,false,[],t('Login Failed: Your mobile or password is incorrect'), 401);

        }catch (\Exception $e) {
            DB::rollBack();
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }


    public function register(OfficeRequest $request)
    {
        try{
            $request->merge(['password' => Hash::make($request->password),'status' => 'Enabled']);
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
            Auth::guard('office')->login($office);
            $device = $request->input('device_name', $request->userAgent());
            $token = $office->createToken($device);
            $data = [
                'access_token' => $token->plainTextToken,
                'userInfo' => new OfficeResource($office),
            ];
            return apiResponse($data,true,[],t('Registerd Successfully'));
      }catch(\Exception $e){
        return apiResponse(null,false,[$e->getMessage()],'',401);
      }
    }


    public function logout(Request $request)
    {
        try{
            $office = Auth::guard('sanctum')->user();
            // Logout from current device
            $office->currentAccessToken()->delete();
            return apiResponse(null,true,[],t('Logout Successfully'), 401);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }


    public function updateSettings(OfficeSettingsRequest $request)
    {
        try{
            $office_id =Auth::guard('sanctum')->id();
            $office_setting = OfficeSetting::updateOrCreate(
                [
                  'office_id'=>$office_id,
               ],[
                'commission'=>$request->commission,
                'min_cost'=>$request->min_cost,
                'kl_cost'=>$request->kl_cost,
                'min_balance'=>$request->min_balance,
            ]);
              return apiResponse(new OfficeSettingsResource($office_setting),true,[],t('Success'),200);
         }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function updateProfile(UpdateOfficeRequest $request)
    {
        try{
            $office =Auth::guard('sanctum')->user();
            $request->merge(['password' => Hash::make($request->password),'status' => 'Enabled']);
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
            return apiResponse(new OfficeResource($office),true,[],t('Registerd Successfully'));
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }

    }

    public function testSendNotification(Request $request)
    {
        $message = $request->message;
        event(new TestSendNotification($message));
        return apiResponse(null,true,[],t('send Notification Successfully'));

    }

    public function changePassword(Request $request)
    {
        $office = CarOffice::where('email',$request->email)->first();
       if($office){
        $office->update([
            'password' => Hash::make($request->password),
        ]);
        return apiResponse(null,true,[],t('change Password Successfully'));
       }
        

    }
}
