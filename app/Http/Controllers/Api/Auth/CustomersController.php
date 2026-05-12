<?php

namespace App\Http\Controllers\Api\Auth;

use App\Events\CustomerAddNewOrder;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CustomerLoginRequest;
use App\Http\Requests\Api\RegisterCustomerRequest;
use App\Http\Requests\CustomerRequest;
use App\Http\Resources\CustomersAddresses\CustomerAddressesResource;
use App\Http\Resources\Customers\CustomerResource;
use App\Http\Resources\Customers\CustomersDataResource;
use App\Http\Resources\Orders\OrdersResource;
use App\Models\Customer;
use App\Models\CustomerAddresses;
use App\Models\Driver;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CustomersController extends Controller
{

    public function login(CustomerLoginRequest $request)
    {
        try{
            $customer = Customer::where('mobile', $request->mobile)->first();
            if ($customer && Hash::check($request->password, $customer->password)) {
                $device = $request->input('device_name', $request->userAgent());
                $token = $customer->createToken($device);
                $customer->update(['fcm_token'=> $request->fcm_token]);
                $data = [
                    'access_token' => $token->plainTextToken,
                    'userInfo' => new CustomerResource($customer),
                ];
                return apiResponse($data,true,[],t('Success'), 200);
            }
            return apiResponse(null,false,[],t('Login Failed: Your mobile or password is incorrect'), 200);

        }catch (\Exception $e) {
            DB::rollBack();
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function index(Request $request)
    {
        try{
            $office_id = Auth::guard('sanctum')->id();
            $customers = Customer::where('office_id', $office_id)->orderBy('id', 'desc')->paginate(10);
            return apiResponse(CustomersDataResource::collection($customers));
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }


    public function getProfile(Request $request)
    {
        try{
            $customer = Auth::guard('sanctum')->user();
            $data = [
                'access_token' => $request->bearerToken(),
                'userInfo' => new CustomerResource($customer),
            ];
            return apiResponse($data,true,[],t('return Profile Data Successfully'), 200);
        }catch (\Exception $e) {
            DB::rollBack();
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function updateProfile(Request $request)
    {
        try{
            $customer_id = Auth::guard('sanctum')->id();
            $request->merge(['id'=>$customer_id]);
            $customer = parent::saveModel($request, Customer::class, 'uploads/customers-images/');
            $data = [
                'access_token' => $request->bearerToken(),
                'userInfo' => new CustomerResource($customer),
            ];
            return apiResponse($data,true,[],t('return Profile Data Successfully'), 200);
        }catch (\Exception $e) {
            DB::rollBack();
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }


    public function storeCutomer(CustomerRequest $request)
    {
        try{
            $office_id = Auth::guard('sanctum')->id();
            $password =Str::password(10);
            $reqCustomerData = new Request($request->except(['address', 'city_id', 'location_lon', 'location_lat']));
            $req = $reqCustomerData->merge(['office_id'=>$office_id , 'password'=>$password]);
            $customer = parent::saveModel($req, Customer::class, 'uploads/customers-images/');
            $customer->addresses()->updateOrCreate([
                'customer_id' => $customer->id,
            ], [
                'address' => $request->address,
                'city_id' => $request->city_id,
                'location_lon' => $request->location_lon,
                'location_lat' => $request->location_lat,
                'is_default' => 1,
            ]);
            return apiResponse(new CustomersDataResource($customer));
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }



    public function getAllCustomers(Request $request)
    {
        try{
            $office_id = Auth::guard('sanctum')->id();
            $customers = Customer::where('office_id', $office_id)->where('status', 'Enabled')->paginate(10);
            return apiResponse(CustomerResource::collection($customers));
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }


    public function getAllOfficeCustomersByDriver(Request $request)
    {
        try{
            $driver = Auth::guard('sanctum')->user();
            $customers = Customer::where('office_id', $driver->office_id)->where('status', 'Enabled')->paginate(10);
            return apiResponse(CustomerResource::collection($customers));
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }


    public function getCustomerAddresses(Request $request)
    {
        try{
            $customers = CustomerAddresses::where('customer_id', $request->customer_id)->get();
            return apiResponse(CustomerAddressesResource::collection($customers));
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function forgetPassword(Request $request)
    {
        try{
            $user = Customer::where('mobile', $request->mobile)->first();
            if(!$user) return apiResponse(null,false,[],t('The Mobile number is not exists'), 401);
            $code = $this->sendForgetPasswordCode($user->id, $user->mobile);
            return apiResponse(['code'=>$code],true,[],t('A message has been sent to the mobile number.'), 200);
        }catch (\Exception $e) {
            DB::rollBack();
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function changePasswordApi(Request $request)
    {
        try{
            $user = Customer::where('mobile', $request->mobile)->first();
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

    public function verifyPasswordCode(Request $request)
    {
        try{
            $user = Customer::where('mobile', $request->mobile)->where('forget_password_code', $request->code)->first();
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

    public function registerFromMobile(RegisterCustomerRequest $request)
    {
        try{
            $password = Hash::make($request->password);
            $customer = Customer::create([
                'name' => $request->name,
                'mobile' => $request->mobile,
                'password' => $password,
                'office_id' => $request->office_id,
            ]);
            $device = $request->input('device_name', $request->userAgent());
            $token = $customer->createToken($device);
            $customer->update(['fcm_token'=> $request->fcm_token]);
            $data = [
                'access_token' => $token->plainTextToken,
                'userInfo' => new CustomerResource($customer),
            ];
            return apiResponse($data,true,[],t('Successfully Registered'), 200);
        }catch (\Exception $e) {
            DB::rollBack();
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }


    public function logout(Request $request)
    {
        try{
            $customer = Auth::guard('sanctum')->user();
            // Logout from current device
            $customer->currentAccessToken()->delete();
            return apiResponse(null,true,[],t('Logout Successfully'), 401);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function sendForgetPasswordCode($user_id, $number){
        $code = genereteCode(true);
        $msg = 'Password reset code: '.$code;
        $user = Customer::findOrFail($user_id);
        $user->update([
            'forget_password_code' => $code,
        ]);
        return $code;
        // sendSms($number,$msg);
    }

    public function getOtp(Request $request)
    {
        try{
            $code = genereteCode(true);
            $data = [
                'code'=>$code,
            ];
            return apiResponse($data,true,[],t('return Otp Successfully'), 401);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function findDriver(Request $request)
    {
        try{
            $drivers_ids = json_decode($request->driver_id);
            $nearest_drivers = Driver::whereIn('id', $drivers_ids)->get();
            $customer = Auth::guard('sanctum')->user();
            $request->merge(['customer_id'=>$customer->id, 'drivers_ids'=> $drivers_ids]);
            $order = parent::saveModel(new Request($request->except(['driver_id','with_invoice', 'invoice_title'])), Order::class, '');
            if($request->with_invoice == 1){
                $order->invoice_number = getInvoiceNumber($order->office_id); 
                $order->save();
                createCustomerInvoice($order->id,$order->customer_id,$request->invoice_title);
            }
            if($nearest_drivers){
                foreach($nearest_drivers as $driver){
                    $fcm_token=$driver?->fcm_token;
                    if($fcm_token){
                        $data = [
                            'title' => t('New Order'),
                            'body' => t('From : '). $order?->customer?->name,
                            'type' => 'new order',
                            'object' => [
                                'order_id' => $order->id,
                            ],
                            'fcm_token' => $fcm_token,
                        ];  
                        storeDriverNotification($driver->id, $data);
                        sendNotification($data);
                    }
                }
            }
            event(new CustomerAddNewOrder($order));
            return apiResponse(['order'=>new OrdersResource($order)],true,[],t('Order Added Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }
}
