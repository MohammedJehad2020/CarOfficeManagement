<?php

use App\Models\CustomerAddresses;
use Illuminate\Support\Facades\Storage;
use Kutia\Larafirebase\Facades\Larafirebase;
use App\Models\Driver;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\OfficeSetting;
use App\Models\Order;

function t($key)
{
    $lang = lang();
    $path = resource_path() . '/lang' . '/';

    $file = $path . $lang . '.json';

    if (!file_exists($file)) {
        $array[$key] = $key;
        file_put_contents($file, json_encode($array, JSON_UNESCAPED_UNICODE));
        return $key;
    } else {
        $strJsonFileContents = file_get_contents($file);
        $array = json_decode($strJsonFileContents, true);
        if (@$array[$key]) return $array[$key];
        $array[$key] = $key;
        file_put_contents($file, json_encode($array, JSON_UNESCAPED_UNICODE));
        return $key;
    }
}
function lang()
{
    return app()->getLocale();
}

function uploadImage($file, $path){
    $extension = $file->getClientOriginalExtension(); // getting image extension
    $fileName = rand(11111, 99999) . '.' . $extension; // renameing image
    $pathImage = $path. $fileName;
    Storage::disk('public')->put($pathImage, file_get_contents($file));
    return $fileName;
}

function apiResponse($data = null, $status = true, $error = [], $message = 'Success', $code = 200)
{
    $array = [
        'data' => $data,
        'status' => $status,
        'message' => $message,
        'error' => $error ?   is_array($error) ? $error : [$error] : [],
    ];
    return response($array, $code);
}

function arabicDateTime($time)
{
    $months = ["Jan" => "يناير", "Feb" => "فبراير", "Mar" => "مارس", "Apr" => "أبريل", "May" => "مايو", "Jun" => "يونيو", "Jul" => "يوليو", "Aug" => "أغسطس", "Sep" => "سبتمبر", "Oct" => "أكتوبر", "Nov" => "نوفمبر", "Dec" => "ديسمبر"];
    $days = ["Sat" => "السبت", "Sun" => "الأحد", "Mon" => "الإثنين", "Tue" => "الثلاثاء", "Wed" => "الأربعاء", "Thu" => "الخميس", "Fri" => "الجمعة"];
    $am_pm = ['AM' => 'ص', 'PM' => 'م'];

    $day = $days[date('D', $time)];
    $month = $months[date('M', $time)];
    $am_pm = $am_pm[date('A', $time)];
    $date = date('d', $time) . ' ' . $month . ' ' . date('Y', $time) . '  ' . date('h:i', $time) . ' ' . $am_pm;
    $numbers_ar = ["٠", "١", "٢", "٣", "٤", "٥", "٦", "٧", "٨", "٩"];
    $numbers_en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

    return str_replace($numbers_en, $numbers_ar, $date);
}

function genereteCode($password = false)
{
    return random_int(10000, 99999);
}

function sendNotification($data)
{
    return Larafirebase::withTitle($data['title'])
        ->withBody($data['body'])
        // ->withImage($data['image'])
        // ->withIcon('https://seeklogo.com/images/F/firebase-logo-402F407EE0-seeklogo.com.png')
        // ->withClickAction('admin/notifications')
        ->withPriority('high')
        ->withAdditionalData(array_merge($data['object'], ['type' => $data['type']]))
        ->sendNotification($data['fcm_token']);
}

function storeDriverNotification($driver_id, $data)
{
    $notification = Notification::create([
        'title' => $data['title'],
        'body' => $data['body'],
        'type' => $data['type'],
        'object' => json_encode($data['object']),
        'notifyable_type'=> 'App\Models\Driver',
        'notifyable_id'=> $driver_id,
    ]);
    return $notification;
}

function storeCustomerNotification($customer_id, $data)
{
    $notification = Notification::create([
        'title' => $data['title'],
        'body' => $data['body'],
        'type' => $data['type'],
        'object' => json_encode($data['object']),
        'notifyable_type'=> 'App\Models\Customer',
        'notifyable_id'=> $customer_id,
    ]);
    return $notification;
}

 function createCustomerInvoice($order_id,$customer_id,$invoice_title)
{
    $invoice = Invoice::create([
        'order_id'=>$order_id,
        'user_id'=>$customer_id,
        'title'=>$invoice_title,
    ]);
    return $invoice;
}

function getInvoiceNumber($office_id)
{
    $last_order = Order::where('office_id', $office_id)
                        ->whereNotNull('invoice_number')
                        ->orderBy('created_at', 'desc')
                        ->first();
    if ($last_order) {
        $last_invoice_number = $last_order->invoice_number;
        $new_invoice_number = $last_invoice_number + 1;
    }else{
        $settings = OfficeSetting::where('office_id', $office_id)->first();
        $new_invoice_number = $settings->invoice_start ?? 1;
    }

    return $new_invoice_number;
}