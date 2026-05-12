<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\DriverLoginRequest;
use App\Http\Requests\Api\UpdateDriverMobileRequest as ApiUpdateDriverMobileRequest;
use App\Http\Requests\Api\UpdateDriverPasswordRequest;
use App\Http\Requests\Api\UpdatePersonalDataRequest;
use App\Http\Requests\DriverOrderRequest;
use App\Http\Requests\DriverRequest;
use App\Http\Resources\Driver\DriverResource;
use App\Models\CustomerAddresses;
use App\Models\Driver;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\FractalServiceProvider;

class DriversController extends Controller
{
    public function login(DriverLoginRequest $request)
    {
        try{
            $driver = Driver::where('mobile', $request->mobile)->first();
            if ($driver && Hash::check($request->password, $driver->password)) {
                $device = $request->input('device_name', $request->userAgent());
                $token = $driver->createToken($device);
                $driver->update(['fcm_token'=> $request->fcm_token]);
                $data = [
                    'access_token' => $token->plainTextToken,
                    'userInfo' => new DriverResource($driver),
                ];
                return apiResponse($data,true,[],t('Success'), 200);
            }
            return apiResponse(null,false,[],t('Login Failed: Your mobile or password is incorrect'), 200);

        }catch (\Exception $e) {
            DB::rollBack();
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function getProfile(Request $request)
    {
        try{
            $driver = Auth::guard('sanctum')->user();
            $data = [
                'access_token' => $request->bearerToken(),
                'userInfo' => new DriverResource($driver),
            ];
            return apiResponse($data,true,[],t('return Successfully'), 200);
        }catch (\Exception $e) {
            DB::rollBack();
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function forgetPassword(Request $request)
    {
        try{
            $user = Driver::where('mobile', $request->mobile)->first();
            if(!$user) return apiResponse(null,false,[],t('The Mobile number is not exists'), 401);
            $code = $this->sendForgetPasswordCode($user->id, $user->mobile);
            return apiResponse(['code'=>$code],true,[],t('A message has been sent to the mobile number.'), 200);
        }catch (\Exception $e) {
            DB::rollBack();
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function sendForgetPasswordCode($user_id, $number){
        $code = genereteCode(true);
        $msg = 'Password reset code: '.$code;
        $user = Driver::findOrFail($user_id);
        $user->update([
            'forget_password_code' => $code,
        ]);
        return $code;
        // sendSms($number,$msg);
    }

    public function verifyPasswordCode(Request $request)
    {
        try{
            $user = Driver::where('mobile', $request->mobile)->where('forget_password_code', $request->code)->first();
            if(!$user) return apiResponse(null,false,[],t('Verification code is incorrect'), 422);
            $user->update([
                'forget_password_code' => null,
            ]);
            return apiResponse(null,true,[],t('Verification code is correct'), 200);
        }catch (\Exception $e) {
            DB::rollBack();
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }


    public function changePasswordApi(Request $request)
    {
        try{
            $user = Driver::where('mobile', $request->mobile)->first();
            if(!$user) return apiResponse(null,false,[],t('Verification code is incorrect'), 422);
            $password = Hash::make($request->password);
            $updatePassword =  $user->update(['password' => $password,'forget_password_code'=>null]);
            return apiResponse(null,true,[],t('Password changed successfully'), 200);
        }catch (\Exception $e) {
            DB::rollBack();
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }    
    }


    public function resetPasswordMobileApi(Request $request)
    {
        $request->validate([
            'old_password'=>'required',
            'new_password'=>'required',
        ]);
        try{
            $password = Hash::make($request->get('new_password'));
            $user = Auth::guard('sanctum')->user();
            if (!(Hash::check($request->get('old_password'), $user->password))) {
                return apiResponse(null,false,[],t('old password is incorrect'), 422);
            }
            $updatePassword =  $user->update(['password' => $password,'forget_password_code'=>null]);
            if ($updatePassword) {
                return apiResponse(null,true,[],t('Password changed successfully'), 200);
            }
        }catch (\Exception $e) {
            DB::rollBack();
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }    
    }

    public function changeDriverStatus(Request $request)
    {
        $request->validate([
            'online'=>'required',
        ]);
       try{
            $driver = Auth::guard('sanctum')->user();
            $driver->update([
                'online'=>$request->online,
            ]);
            $data = [
                'access_token' => $request->bearerToken(),
                'userInfo' => new DriverResource($driver),
            ];
            return apiResponse($data,true,[],t('Edited Successfully'), 200);
       }catch (\Exception $e) {
            DB::rollBack();
            return apiResponse(null,false,[$e->getMessage()],'',401);
       }     
    }

    public function updatePersonalData(Request $request)
    {
       try{
            $driver = Auth::guard('sanctum')->user();
            if($request->name == null) $request->name = $driver->name;
            $driver->name=$request->name;
            $driver->email=$request->email;
            $driver->gender=$request->gender;
            $driver->online=$request->online;
            if($request->id_card_number)$driver->id_card_number=$request->id_card_number;
            if($request->id_card_expire_date)$driver->id_card_expire_date=$request->id_card_expire_date;
            if($request->license_number)$driver->license_number=$request->license_number;
            if($request->license_expire_date)$driver->license_expire_date=$request->license_expire_date;
            $driver->save();
            if ($request->image) {
                $fileName = uploadImage($request->image, 'uploads/drivers-images/');
                $driver->image = $fileName;
                $driver->save();
            }
            if ($request->id_card_image) {
                $fileName = uploadImage($request->id_card_image, 'uploads/drivers/IdCardsImages/');
                $driver->id_card_image = $fileName;
                $driver->save();
            }
            if ($request->license_image) {
                $fileName = uploadImage($request->license_image, 'uploads/drivers/licenseImages/');
                $driver->license_image = $fileName;
               $driver->save();
            }
            $data = [
                'access_token' => $request->bearerToken(),
                'userInfo' => new DriverResource($driver),
            ];
            return apiResponse($data,true,[],t('Edited Successfully'), 200);
       }catch (\Exception $e) {
            DB::rollBack();
            return apiResponse(null,false,[$e->getMessage()],'',401);
       }     
    }

    public function logout(Request $request)
    {
        try{
            $driver = Auth::guard('sanctum')->user();
            // Logout from current device
            $driver->currentAccessToken()->delete();
            return apiResponse(null,true,[],t('Logout Successfully'), 401);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function getAllDrivers(Request $request)
    {
        try{
            $office_id = Auth::guard('sanctum')->id();
            $drivers = Driver::query()->where('office_id', $office_id)->orderBy('id', 'desc')->paginate(10);
            return apiResponse(DriverResource::collection($drivers),true,[],t('return All Drivers Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function addDriver(DriverRequest $request)
    {
        try{
            $office_id = Auth::guard('sanctum')->id();
            $req = $request->merge(['office_id' => $office_id, 'free'=>1]);
            $driver = parent::saveModel($req, Driver::class, 'uploads/drivers-images/');
            return apiResponse(null,true,[],t('Added Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function getDriverDetails(Request $request)
    {
        try{
            $driver = Driver::findOrFail($request->driver_id);
            return apiResponse(new DriverResource($driver),true,[],t('success'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function editDriver(Request $request)
    {
        try{
            $driver = parent::saveModel($request, Driver::class, 'uploads/drivers-images/');
            return apiResponse(new DriverResource($driver),true,[],t('Edited Success'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function updateMobile(ApiUpdateDriverMobileRequest $request)
    {
        try{
            $driver = Driver::findOrFail($request->id)->update([
                'mobile' => $request->mobile,
            ]);
            return apiResponse(null,true,[],t('Updated Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function updatePassword(UpdateDriverPasswordRequest $request)
    {
        try{
            $driver = Driver::findOrFail($request->id);
            if (!(Hash::check($request->get('current_password'), $driver->password))) {
                return apiResponse(null,true,[],t('current password is not valid'),422);
            }
            $driver->update([
                'password' => Hash::make($request->new_password),
            ]);
            return apiResponse(null,true,[],t('Updated Successfully'),422);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }      
    }

    public function delete(Request $request)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,id',
        ]);
        try{
            $driver = Driver::find($request->driver_id);
            if(!$driver)return apiResponse(null,false,[],t('The driver is not exists'),404);
            $driver->delete();
            return apiResponse(null,true,[],t('Deleted Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function deleteSomeDrivers(Request $request)
    {
        $request->validate([
            'drivers_ids' => 'required',
        ]);
        try{
            $array = $request->drivers_ids;
            preg_match_all("/\d+/", $array, $numbers);
            $drivers_ids = array();
            foreach ($numbers[0] as $number) {
                array_push($drivers_ids, (int)$number); // Convert each number to integer and push it to the new array
            }
            $drivers = Driver::whereIn('id', $drivers_ids)->get();
            foreach($drivers as $driver){
                if ($driver->orders)$driver->orders()->delete();
                $driver->delete();
            }
            return apiResponse(null,true,[],t('Deleted Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function addDriverOrder(DriverOrderRequest $request)
    {
        try{
            $office_id = Auth::guard('sanctum')->id();
            $request = $request->merge(['office_id'=> $office_id]);
            if($request->customer_id == 0){
                $reqAddCustomer = new Request($request->only(['office_id', 'name', 'mobile']));
                $customer = parent::saveModel($reqAddCustomer, Customer::class, '');
                CustomerAddresses::insert([
                    [
                        'customer_id'=> $customer->id,
                        'title' => $request->from_title,
                        'address' => $request->address_from,
                    ],[
                        'customer_id'=> $customer->id,
                        'title' => $request->to_title,
                        'address' => $request->address_to,
                    ]
                ]);

                $requestWithCustomerId = $request->merge(['customer_id' => $customer->id]);
                $req = new Request($requestWithCustomerId->except(['name', 'mobile']));
                $order = parent::saveModel(new Request($request->except(['name', 'mobile'])), Order::class, '');
            }else{
                if($request->address_from_id == 0){
                    $from_address = CustomerAddresses::create([
                            'customer_id'=> $request->customer_id,
                            'title' => $request->from_title,
                            'address' => $request->address_from,
                    ]);
                    $request->merge(['address_from_id' => $from_address->id ]);
                }
                if($request->address_to_id == 0){
                    $to_address =CustomerAddresses::create([
                            'customer_id'=> $request->customer_id,
                            'title' => $request->to_title,
                            'address' => $request->address_to,
                    ]);
                $request->merge(['address_to_id' => $to_address->id ]);
                }
                $order = parent::saveModel(new Request($request->except(['name', 'mobile'])), Order::class, '');
            }
        
            $driver = Driver::where('id', $request->driver_id)->first()->update(['free'=> 0]);
            return apiResponse(null,true,[],t('Order Added Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

}
