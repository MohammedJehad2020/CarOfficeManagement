<?php

use App\Models\Order;
use App\Models\OrderTimeline;

class OrderTimelineService
{
    public function store(
        Order $order,
        string $event,
        ?string $description = null
    ): void {

        OrderTimeline::create([

            'order_id' => $order->id,

            'event' => $event,

            'description' => $description,
        ]);
    }
}