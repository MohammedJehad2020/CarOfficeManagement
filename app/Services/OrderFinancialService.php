<?php
namespace App\Services;

use App\Models\Order;

class OrderFinancialService
{
    public function calculate(Order $order) : void {
        $office = $order->office;
        $commissionPercent = $office->commission_value ?? 10;
        $commissionValue = ($order->total_amount * $commissionPercent) / 100;

        $driverProfit = $order->total_amount - $commissionValue;
        $order->update([
            'commission_value' => $commissionValue,
            'driver_profit' => $driverProfit,
        ]);
        
    }
}