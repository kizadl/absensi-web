<?php

namespace App\Exports;

use App\Http\Controllers\Admin\PresensiController;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PresensiExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private Request $request) {}

    public function collection()
    {
        return PresensiController::filteredQuery($this->request)->get();
    }

    public function headings(): array
    {
        return ['Tanggal', 'Nama', 'NIM', 'Matkul', 'Kode', 'Masuk', 'Pulang', 'Status', 'Alamat Masuk', 'Alamat Pulang'];
    }

    public function map($row): array
    {
        return [
            Carbon::parse($row->date)->format('Y-m-d'),
            $row->user?->name,
            $row->user?->nim,
            $row->course?->name ?? '-',
            $row->course?->code ?? '-',
            $row->check_in_at ? Carbon::parse($row->check_in_at)->format('H:i') : '-',
            $row->check_out_at ? Carbon::parse($row->check_out_at)->format('H:i') : '-',
            $row->check_in_status ?? '-',
            $row->check_in_address ?? '-',
            $row->check_out_address ?? '-',
        ];
    }
}
