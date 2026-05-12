<?php
namespace App\Exports;
use App\Models\Driver;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;

class DriverExport implements FromCollection, WithHeadings, WithMapping, WithEvents
{
    protected $data;
    function __construct($data)
    {
        $this->data = $data;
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
        return Driver::whereIn('id', $this->data)->get();
    }

    public function map($data): array
    {
        return [
            $data?->name,
            $data?->mobile,
            $data?->address,
            $data?->created_at?->format('d-m-Y'),
            $data->status,
        ];
    }

    public function headings(): array
    {
        return [
            t('Name'),
            t('Mobile'),
            t('Address'),
            t('Join Date'),
            t('Status'),
        ];
    }
}
