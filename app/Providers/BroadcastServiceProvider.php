<?php

namespace App\Providers;

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\ServiceProvider;

class BroadcastServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Broadcast::routes();

        require base_path('routes/channels.php');
        
        Broadcast::channel('order-status-changed', function () {
            return true; // You can customize the authorization logic if needed
        });

        Broadcast::channel('driver-add-new-order', function () {
            return true; // You can customize the authorization logic if needed
        });

        Broadcast::channel('customer-add-new-order', function () {
            return true; // You can customize the authorization logic if needed
        });

        Broadcast::channel('test-send-notification', function () {
            return true; // You can customize the authorization logic if needed
        });

        Broadcast::channel('customer-change-order-status', function () {
            return true; // You can customize the authorization logic if needed
        });
    }
}
