<?php

use App\Models\Invoice;
use App\Models\Order;

class InvoiceService
{
    public function create(Order $order, string $title): void
    {
        $order->update([

            'invoice_number'
                => getInvoiceNumber($order->office_id),
        ]);

        Invoice::create([

            'order_id' => $order->id,

            'user_id' => $order->customer_id,

            'title' => $title,
        ]);
    }
}