<?php

namespace App\Http\Controllers\Api\Notifications;

use App\Http\Controllers\Controller;
use App\Http\Resources\Notifications\NotificationResource;
use App\Models\Customer;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationsController extends Controller
{
    public function index(Request $request)
    {
        try{
            $user = Auth::guard('sanctum')->user();
            $per_page = $request->per_page ?? 10;
            if ($user) {
                $notifications = Notification::where('notifyable_id',$user->id)
                                            ->orderBy('created_at', 'desc')
                                            ->paginate($per_page);
                $user->notifications()->update([
                    'isRead' => 1
                ]);
                $nextPageUrl = $notifications->nextPageUrl();
                $data =[
                    'current_page'=> $notifications->currentPage(),
                    'notifications'=>NotificationResource::collection($notifications),
                    'per_page' => $notifications->perPage(),
                    'total_pages' => $notifications->lastPage(),
                    'next_page_url' => $nextPageUrl,
                    'prev_page_url' => $notifications->previousPageUrl(),
                ];
                return apiResponse($data, true,[],t('return Successfully'));
            }
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function getCustomerNotifications(Request $request)
    {
        try{
            $customer = Auth::guard('sanctum')->user();
            if ($customer) {
                $per_page = $request->per_page ?? 10;
                $notifications = Notification::where('notifyable_id',$customer->id)
                                            ->where('notifyable_type', Customer::class)
                                            ->orderBy('id', 'desc')->paginate($per_page);
                $customer->notifications()->update([
                    'isRead' => 1
                ]);
                $nextPageUrl = $notifications->nextPageUrl();
                $data =[
                    'current_page'=> $notifications->currentPage(),
                    'notifications'=>NotificationResource::collection($notifications),
                    'per_page' => $notifications->perPage(),
                    'total_pages' => $notifications->lastPage(),
                    'next_page_url' => $nextPageUrl,
                    'prev_page_url' => $notifications->previousPageUrl(),
                ];

                return apiResponse($data, true,[],t('return Successfully'));
            }
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }
}
