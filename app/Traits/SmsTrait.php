<?php
namespace App\Http\Traits;

use App\Models\Driver;
use App\Services\FirebaseCloudMessaging;
use Kutia\Larafirebase\Facades\Larafirebase;


trait SmsTrait {

    public function sendVerifyCode($user_id, $number){
        $code = genereteCode();
        $msg = ' كود التفعيل:  '.$code;

        User::find($user_id)->update([
            'verify_code' => $code
        ]);
        // sendSms($number,$msg);
    }

    public function sendForgetPasswordCode($user_id, $number){
        $code = genereteCode(true);
        $msg = 'Reset Password code : '.$code;
        $user = Driver::findOrFail($user_id);
        $user->update([
            'forget_password_code' => $code,
        ]);
        // sendSms($number,$msg);
    }



// Send Notification
function sendNotification($data)
{

   $response = (new FirebaseCloudMessaging())
    ->withTitle($data['title'])
    ->withBody($data['body'])
    ->withPriority('high')
    ->withAdditionalData([
        'type' => $data['type'],
        'title' => $data['title'],
        'description' =>$data['body'],

        "sound" => "default",
    ])
    ->sendNotification($data['fcm_token']);

    return "done";


}

}
