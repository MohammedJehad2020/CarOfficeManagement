<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;

class ExportOrders implements FromCollection, WithMapping ,WithHeadings,WithEvents
{
    protected $ids;
    function __construct($ids)
    {
        $this->ids = $ids;
    }

    public function registerEvents(): array
    {
        return [

            BeforeSheet::class  => function (BeforeSheet $event) {
                $event->getDelegate()->setRightToLeft(true);
            },
            AfterSheet::class    => function (AfterSheet $event) {

                $event->sheet->getDelegate()->getStyle('1')->getFont()->setSize(12);
            },

        ];
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Order::whereIn('id', $this->ids)->get();
    }

    public function map($data): array
    {
        return [
            $data?->driver?->name,
            $data?->customer?->name,
            $data?->created_at?->format('d-m-Y'),
            $data?->started_at,
            $data?->end_at,
            $data?->address_from,
            $data?->address_to,
            $data->cost,
            $data->status,
        ];
    }

    public function headings(): array
    {
        return [
            t('Driver Name'),
            t('Customer Name'),
            t('Date'),
            t('Started At'),
            t('End At'),
            t('From Address'),
            t('To Address'),
            t('Cost'),
            t('Status'),
        ];
    }
}
