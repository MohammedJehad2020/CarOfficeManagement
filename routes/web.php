<?php

use App\Http\Controllers\Addresses\CustomerAddressesController;
use App\Http\Controllers\Customers\CustomersController;
use App\Http\Controllers\Drivers\DriversController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\Offices\CarsOfficeController;
use App\Http\Controllers\OfficeSettings\OfficeSettingsController;
use App\Http\Controllers\Orders\OrdersController;
use App\Http\Controllers\ProfileController;
use App\Models\CarOffice;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
], function () {

Route::get('/', function () {
    return view('welcome');
});

Route::resource('offices', CarsOfficeController::class);

Route::get('/dashboard', function () {
    $office_id = Auth::guard('web')->id();
    $customers_count = Customer::where('office_id', Auth::guard('web')->id())->count();
    $orders_count =Order::where('office_id', Auth::guard('web')->id())->count();
    $drivers_count = Driver::where('office_id', Auth::guard('web')->id())->count();
    $daily_income = Order::where('office_id', Auth::guard('web')->id())
                            ->where('status', 4)
                            ->whereDate('created_at', Carbon::today())
                            ->sum('commission_value');

    $today_orders = Order::where('office_id', Auth::guard('web')->id())
    ->whereDate('created_at', Carbon::today())
    ->where('status','!=', 4)->get();
    $customers = Customer::where('office_id', $office_id)->where('status', 'Enabled')->get();
    $drivers = Driver::where('office_id', $office_id)->where('status', 'Enabled')->get();

    return view('dashboard', compact('customers','drivers', 'today_orders', 'customers_count', 'drivers_count', 'orders_count','daily_income'));
})->middleware(['auth:web'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    #####--- Drivers -----######
    Route::post('drivers/updateMobile', [DriversController::class,'updateMobile'])->name('drivers.updateMobile');
    Route::put('drivers/updatePassword', [DriversController::class,'updatePassword'])->name('drivers.updatePassword');
    Route::resource('drivers', DriversController::class);
    Route::post('/delete-drivers', [DriversController::class, "del_ids"])->name("drivers.del_ids");
    Route::get('drivers/exports', [DriversController::class,'exportDrivers'])->name('drivers.exports');
    Route::get('drivers/new-order/{id}', [DriversController::class,'addOrder'])->name('drivers.addOrder');
    Route::post('driver/order-store', [DriversController::class,'storeDriverOrder'])->name('drivers.store.order');
    Route::get('driver/orders/{date}', [DriversController::class,'getDayOrders'])->name('driver.orders');
    Route::get('drivers/cars-categories/{id}', [DriversController::class,'carsCategories'])->name('drivers.cars_categories');
    Route::get('drivers/range-modal/{id}', [DriversController::class, 'showRangeModal'])->name('drivers.showRangeModal');
    Route::post('drivers/print-report', [DriversController::class, 'printReport'])->name('drivers.printReport');
    Route::get('driver/details/{id}', [DriversController::class, 'getDriverDetails'])->name('drivers.driverDetails');
    Route::get('/driver-orders/{driver_id}', [DriversController::class, 'getDriverOrdersDatatable'])->name('driver.ordersDatatable');
    Route::get('/driver/get-statistics/{driver_id}', [DriversController::class, 'getStatistics'])->name('driver.getStatistics');

    #####--- Customers -----###### 
    Route::post('customers/updateMobile', [CustomersController::class,'updateMobile'])->name('customers.updateMobile');
    Route::put('customers/updatePassword', [CustomersController::class,'updatePassword'])->name('customers.updatePassword');
    Route::resource('customers', CustomersController::class);
    Route::post('/delete-customers', [CustomersController::class, "del_ids"])->name("customers.del_ids");
    Route::post('customers/export', [CustomersController::class,'export'])->name('customers.export');
    Route::get('customers/new-order/{id}', [CustomersController::class,'addOrder'])->name('customers.addOrder');
    Route::post('customers/order-store', [CustomersController::class,'storeCustomerOrder'])->name('customers.store.order');
    Route::get('customers/orders/{date}', [CustomersController::class,'getDayOrders'])->name('customers.orders');
    Route::get('customers/range-modal/{id}', [CustomersController::class, 'showRangeModal'])->name('customers.showRangeModal');
    Route::post('customers/print-report', [CustomersController::class, 'printReport'])->name('customers.printReport');
    Route::get('/customer-orders/{customer_id}', [CustomersController::class, 'getCustomerOrdersDatatable'])->name('customer.ordersDatatable');
    Route::get('/customer/get-statistics/{customer_id}', [CustomersController::class, 'getStatistics'])->name('customer.getStatistics');

    #####--- Customer Addresses -----######
    Route::resource('addresses', CustomerAddressesController::class);
    Route::post('/delete-addresses', [CustomerAddressesController::class, "del_ids"])->name("addresses.del_ids");
    Route::get('addresses/customer/{id}', [CustomerAddressesController::class,'customerAddresses'])->name('addresses.customerAddresses');
    Route::get('addresses/data/{id}', [CustomerAddressesController::class,'addressData'])->name('addresses.addressData');
    Route::get('address/edit-modal/{id}', [CustomerAddressesController::class,'getAddressEditModal'])->name('address_from.editModal');
    Route::get('address-to-modal/{id}', [CustomerAddressesController::class,'getAddressToEditModal'])->name('address_to.editModal');
    Route::post('address/update-address', [CustomerAddressesController::class, "updateOrCreateFromAddress"])->name("address_from.update");
    Route::post('address/update-address-to', [CustomerAddressesController::class, "updateOrCreateToAddress"])->name("address_to.update");


    #####--- Orders -----######
    Route::resource('orders', OrdersController::class);
    Route::get('/get-orders-home', [OrdersController::class, "getHomePageOrders"])->name('orders.home_page');

    Route::post('/delete-orders', [OrdersController::class, "del_ids"])->name("orders.del_ids");
    Route::get('/print-order/{id}', [OrdersController::class, "printDetails"])->name('orders.printOrder');
    Route::post('orders/export', [OrdersController::class,'export'])->name('orders.export');
    Route::post('orders/send-notification/{driver_id}', [OrdersController::class,'resendNotification'])->name('orders.resendNotification');
    Route::get('/invoice/{id}', [OrdersController::class, "showInvoice"])->name('orders.invoice');
    Route::get('/orders/getDriver/{number_of_passengers}', [OrdersController::class, "getDriverByNumberOfPassengers"])->name('orders.getDriverByNumberOfPassengers');
    Route::get('/orders/getFreeDrivers/{number_of_passengers}', [OrdersController::class, "getFreeDriversByNumberOfPassengers"])->name('orders.getFreeDriversByNumberOfPassengers');
    Route::get('/edit-order-status/{id}', [OrdersController::class, "editStatusModel"])->name('orders.editStatus');
    Route::post('/update-order-status', [OrdersController::class, "updateOrderStatus"])->name('orders.updateStatus');
    Route::get('/edit-order-driver/{id}', [OrdersController::class, "editDriverModel"])->name('orders.editDriverModal');
    Route::post('/update-order-driver', [OrdersController::class, "updateOrderDriver"])->name('orders.updateDriver');
    #####--- Print Invoice -------######
    Route::get('/print-invoice/{id}', [OrdersController::class, 'printInvoice'])->name('order.print_invoice');


    #####--- Office settings -----######
    Route::resource('office_settings', OfficeSettingsController::class);

     #####--- Map -----######
     Route::get('map/show', [MapController::class, 'show'])->name('map.show');
     Route::get('map/driverLocations', [MapController::class, 'driversLatestLocations'])->name('drivers.locations');

});



Route::post('office/forgot', [CarsOfficeController::class, 'sendResetLink'])->name('office.password.link');
Route::post('office/resetPassword', [CarsOfficeController::class, 'resetPassword'])->name('office.resetPassword');


require __DIR__.'/auth.php';

});
