<?php

use App\Http\Controllers\Api\Addresses\CustomerAddressesController;
use App\Http\Controllers\Api\Auth\CustomersController;
use App\Http\Controllers\Api\Auth\DriversController;
use App\Http\Controllers\Api\Auth\OfficeController;
use App\Http\Controllers\Api\CarsController;
use App\Http\Controllers\Api\CitiesController;
use App\Http\Controllers\Api\CustomersWallets\CustomersWalletsController;
use App\Http\Controllers\Api\DriverOrders\OrdersController as DriverOrdersController;
use App\Http\Controllers\Api\DriversWallets\DriversWalletsController;
use App\Http\Controllers\Api\DriverWaiting\DriverWaitingController;
use App\Http\Controllers\Api\Notifications\NotificationsController;
use App\Http\Controllers\Api\OrdersController;
use App\Http\Controllers\Api\Settings\SettingsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/



Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware(['auth:sanctum','Lang'])->group(function () {
    Route::group(['prefix'=>'driver','middleware'=>'abilities:drivers'], function(){
        Route::post('logout', [OfficeController::class, 'logout'])->middleware('abilities:drivers');
       //For mobile
       Route::get('/getProfile',[DriversController::class,'getProfile']);
       Route::post('/updatePersonalData',[DriversController::class,'updatePersonalData']);
       Route::post('/changeDriverStatus',[DriversController::class,'changeDriverStatus']);
       Route::get('/getOrdersByDate',[OrdersController::class,'getDriverOrdersByDate']);
       Route::get('/getAllDriverOrders',[OrdersController::class,'getAllDriverOrders']);
       Route::get('/getDriverWallet',[OrdersController::class,'getDriverWallet']);
       Route::get('/getDriverWalletTransaction',[DriversWalletsController::class,'getDriverWalletTransaction']);

       
       Route::get('/getOrderDetails',[OrdersController::class,'getDriverOrderDetails']);
       Route::get('/getTodayDetails',[OrdersController::class,'getDriverTodayDetails']);
       Route::get('/getCurrentOrder',[OrdersController::class,'getDriverCurrentOrder']);

       Route::post('/changeOrderStatus',[OrdersController::class,'changeOrderStatus']);
       Route::post('/changeOrderCost',[OrdersController::class,'changeOrderCost']);

       Route::get('/getNotifications',[NotificationsController::class,'index']);
       
       Route::post('/resetPassword',[DriversController::class,'resetPasswordMobileApi']);

       Route::post('/addOrder',[OrdersController::class,'addOrder']);

       ######### Driver Waiting #########
       Route::post('/startWaiting',[DriverWaitingController::class, 'startWaiting']);
       Route::post('/finishWaiting',[DriverWaitingController::class, 'finishWaiting']);


    });

    Route::group(['prefix'=>'office','middleware'=>'abilities:office'], function(){
        Route::post('logout', [OfficeController::class, 'logout']);
        Route::post('editOfficeProfile', [OfficeController::class, 'updateProfile']);
        Route::put('settings', [OfficeController::class, 'updateSettings']);
        Route::get('getAllDrivers', [DriversController::class, 'getAllDrivers']);
        Route::get('getDriverDetails', [DriversController::class, 'getDriverDetails']);
        Route::post('addDriver', [DriversController::class, 'addDriver']);
        Route::post('editDriver', [DriversController::class, 'editDriver']);
        Route::post('editDriverMobile', [DriversController::class, 'updateMobile']);
        Route::post('editDriverPassword', [DriversController::class, 'updatePassword']);
        Route::post('addDriverOrder', [DriversController::class, 'addDriverOrder']);
        Route::delete('deleteDriver',[DriversController::class,'delete']);
        Route::delete('deleteSomeDrivers',[DriversController::class,'deleteSomeDrivers']);
 
        Route::get('getAllCustomers', [CustomersController::class, 'index']);
        Route::post('addCutomer', [CustomersController::class, 'storeCutomer']);


    });

    Route::group(['prefix'=>'customer'], function(){
        Route::post('logout', [CustomersController::class, 'logout']);
        Route::post('/resetPassword',[CustomersController::class,'resetPasswordMobileApi']);
        Route::post('/findDriver', [CustomersController::class, 'findDriver']);
        Route::get('/getCustomerOrders',[OrdersController::class,'getCustomerOrders']);
        Route::get('/getProfile',[CustomersController::class,'getProfile']);
        Route::post('/updateProfile',[CustomersController::class,'updateProfile']);
        Route::get('/getCurrentOrder',[OrdersController::class,'getCustomerCurrentOrder']);
        Route::get('/getOrderDetails',[OrdersController::class,'getCustomerOrderDetails']);
        Route::post('/orderEvaluation',[OrdersController::class,'CustomerEvaluationOfOrder']);
        Route::get('/getCustomerAddresses',[CustomerAddressesController::class,'getCustomerAddresses']);
        Route::post('/addOrUpdateAddress',[CustomerAddressesController::class,'addOrUpdateAddress']);
        Route::delete('/deleteAddress',[CustomerAddressesController::class,'deleteAddress']);
        Route::get('/getNotifications',[NotificationsController::class,'getCustomerNotifications']);
        Route::get('/getLastOrder',[OrdersController::class,'getCustomerLastOrder']);
        Route::post('/changeOrderStatus',[OrdersController::class,'changeCustomerOrderStatus']);
        Route::get('/getOrdersByDate',[OrdersController::class,'getCustomerOrdersByDate']);
        Route::get('/getCustomerWallet',[CustomersWalletsController::class,'getCustomerWallet']);
        Route::get('/getCustomerWalletTransaction',[CustomersWalletsController::class,'getCustomerWalletTransaction']);


    });
    Route::get('cars', [CarsController::class, 'getAllCars']);
    Route::get('getAllCarsCategories', [CarsController::class, 'getAllCarsCategories']);
    Route::get('getAllCustomers', [CustomersController::class, 'getAllCustomers']);
    Route::get('getCustomerAddresses', [CustomersController::class, 'getCustomerAddresses']);
    Route::get('getAllCities', [CitiesController::class, 'getAllCities']);
    Route::get('getAllOfficeCustomers', [CustomersController::class, 'getAllOfficeCustomersByDriver']);


});

############ Without Auth ###########
Route::middleware(['Lang'])->group(function () {
    Route::group(['prefix'=>'driver'], function(){
        Route::post('/login',[DriversController::class,'login']);
        Route::post('/forgetPassword',[DriversController::class,'forgetPassword']);
        Route::post('/verifyPasswordCode',[DriversController::class,'verifyPasswordCode']);
        Route::get('/getSettings',[SettingsController::class,'getSettings']);
        Route::post('/changePassword',[DriversController::class,'changePasswordApi']);



    });
    Route::group(['prefix'=>'customer',], function(){
        Route::post('/login',[CustomersController::class,'login']);
        Route::post('register',[CustomersController::class, 'registerFromMobile']);
        Route::post('/forgetPassword',[CustomersController::class,'forgetPassword']);
        Route::post('/verifyPasswordCode',[CustomersController::class,'verifyPasswordCode']);
        Route::post('/changePassword',[CustomersController::class,'changePasswordApi']);
        Route::get('/getOtp',[CustomersController::class,'getOtp']);

    });
    Route::group(['prefix'=>'office', 'middleware'=>'CheckOfficeStatus'], function(){
        Route::post('/login',[OfficeController::class,'login']);
        Route::post('register',[OfficeController::class, 'register']);

    });

    Route::post('testSendNotification',[OfficeController::class, 'testSendNotification']);
    Route::post('changePassword',[OfficeController::class, 'changePassword']);
    Route::get('/migrate', function () {
        // Artisan::call('migrate');
        // Artisan::call('migrate', ['--path' => 'database/migrations/2023_09_17_104333_add_column_driver_wallet_to_orders_table.php']);
        dd("done");
    });

});


