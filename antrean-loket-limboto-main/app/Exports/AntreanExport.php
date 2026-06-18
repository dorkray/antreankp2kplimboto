<?php

namespace App\Exports;

use App\Models\Antrean;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AntreanExport implements FromView, WithHeadings, ShouldAutoSize
{
    public $antrean;

    public function __construct($antrean)
    {
        $this->antrean = $antrean;
    }

    public function view(): View
    {
        $data = Antrean::whereIn('id', $this->antrean)->get();
        $datacount = $data->count();

        return view('exports.invoices', [
            'data' => $data,
            'total_data' => $datacount,
        ]);
    }
    // public function collection()
    // {
    //     $data = Antrean::whereIn('id', $this->antrean)->get();
    //     // dd($data);
    //     $lastData = [
    //         'nama' => '',
    //         'nik_atau_npwp' => '',
    //         'no_telpon' => '',
    //         'date' => '',
    //         'time' => '',
    //         'layanan_id' => 'testtt',
    //     ];
    //     $collectData = collect($data);
    //     $collectLastData = collect($lastData);
    //     $finalData = $collectData->merge($collectLastData);
    //     dd($finalData);
    //     return $data;
    // }

    // public function map($dataAntrean): array
    // {
    //     return [
    //         $dataAntrean->nama,
    //         $dataAntrean->nik_atau_npwp,
    //         $dataAntrean->no_telpon,
    //         $dataAntrean->date,
    //         $dataAntrean->time,
    //         $dataAntrean->hasLayanan->nama_layanan,
    //     ];
    // }

    public function headings(): array
    {
        return [
            'Nama',
            'Nomor NIK / NPWP',
            'No. Telpon',
            'Tanggal Berkunjung',
            'Waktu Berkunjung',
            'Jenis',
        ];
    }
}
