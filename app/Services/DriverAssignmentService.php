<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Driver;
use App\Models\Order;

class DriverAssignmentService
{
    public function assignSpecificDriver(Order $order, int $driverId): bool 
    {
        $driver = Driver::find($driverId);
        if (!$driver) {
            return false;
        }

        $order->update([
            'driver_id' => $driver->id,
            'status' => OrderStatus::DRIVER_CONTACTED,
        ]);

        $driver->update([
            'free' => 0
        ]);
        $this->timeline($order, 'driver_assigned', 'Driver assigned manually');
        $this->sendNotification($order);
        return true;
    }

    public function assign(Order $order, $excludedDriverId = null): bool
    {
        $driver = Driver::query()
            ->where('office_id', $order->office_id)
            ->where('free', 1)
            ->where('online', 1)
            ->whereHas('category', function ($query) use ($order) {
                $query->where('number_of_passengers', $order->number_of_passengers);
            })
            ->when($excludedDriverId, function ($query) use ($excludedDriverId) {
                $query->where('id', '!=', $excludedDriverId);
            })
            ->withCount('today_orders')
            ->orderBy('today_orders_count', 'ASC')
            ->first();
        if (!$driver) {
            $order->update([
                'driver_id' => null,
                'status' => OrderStatus::WAITING_LIST,
            ]);

            $this->timeline($order, 'waiting_list', 'no available drivers');
            return false;
        }
        // ربط السائق
        $order->update([

            'driver_id' => $driver->id,

            'status' => OrderStatus::DRIVER_CONTACTED,
        ]);

        // تحديث السائق
        $driver->update([
            'free' => 0
        ]);
        // Timeline
        $this->timeline(
            $order,
            'driver_assigned',
            'Driver assigned automatically'
        );

        // إشعار
        $this->sendNotification($order);

        return true;
    }

    /**    
     *  Reassign Driver
     */
     public function reassign(Order $order): bool
    {
        $oldDriverId = $order->driver_id;

        if ($order->driver) {
            $order->driver->update([
                'free' => 1
            ]);
        }
        $newDriver = Driver::query()

        ->where('office_id', $order->office_id)

        ->where('free', 1)

        ->where('online', 1)

        ->where('id', '!=', $oldDriverId)

        ->whereHas('category', function ($query) use ($order) {

            $query->where(
                'number_of_passengers',
                $order->number_of_passengers
            );
        })

        ->withCount('today_orders')

        ->orderBy('today_orders_count')

        ->first();
        
        if (!$newDriver) {
            $order->update([
                'status' => OrderStatus::WAITING_LIST,
                'driver_id' => null,
            ]);
            $this->timeline($order, 'waiting_list', 'No available drivers');
            return false;
        }

        return $this->assignSpecificDriver($order, $newDriver->id);
    }

    /**
     * Driver Notification
     */
    protected function sendNotification(Order $order): void
    {
        $fcm_token = $order?->driver?->fcm_token;

        if (!$fcm_token) {
            return;
        }

        $data = [

            'title' => t('New Order'),

            'body' => t('From : ') . $order?->customer?->name,

            'type' => 'new order',

            'object' => [

                'order_id' => $order->id,
            ],

            'fcm_token' => $fcm_token,
        ];
        storeDriverNotification($order->driver_id, $data);

        sendNotification($data);
    }

    /**
     * Timeline
     */
    protected function timeline(
        Order $order,
        string $event,
        string $description
    ): void {

        $order->timelines()->create([

            'event' => $event,

            'description' => $description,

            'user_id' => auth()->id(),
        ]);
    }
}
