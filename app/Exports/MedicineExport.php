<?php

namespace App\Exports;

use App\Models\medicine;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MedicineExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return medicine::all();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Medicine Name',
            'Generic Name',
            'Category',
            'Quantity',
            'Expiration Date',
            'Price',
            'Status',
            'Created At',
            'Updated At'
        ];
    }
}
