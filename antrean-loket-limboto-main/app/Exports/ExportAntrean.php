<?php

namespace App\Exports;

use App\Models\{
    Antrean
};
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportAntrean implements FromCollection, WithHeadings
{
    protected $tgl_awal;

    protected $tgl_akhir;

    public function __construct($tgl_awal, $tgl_akhir)
    {
        $this->tgl_awal = $tgl_awal;
        $this->tgl_akhir = $tgl_akhir;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $antreans = Antrean::select('antreans.id as no', 'date', 'time', 'nama', 'nik_atau_npwp', 'antreans.no_telpon', 'no_urut', 'status', 'layanans.nama_layanan', 'lokets.nama_loket', 'users.name')
                        ->leftJoin('layanans', 'layanans.id', '=', 'antreans.layanan_id')
                        ->leftJoin('lokets', 'lokets.id', '=', 'antreans.loket_id')
                        ->leftJoin('users', 'users.id', '=', 'antreans.user_id')
                        ->whereBetween('date', [$this->tgl_awal, $this->tgl_akhir])
                        ->get();
        $iter = 1;
        foreach ($antreans as $antrean) {
            $antrean->no = $iter++;
        }

        return $antreans;
    }

    public function headings(): array
    {
        return ['No', 'Tanggal', 'Waktu', 'Nama', 'NIK/NPWP', 'No Telp', 'No Urut', 'Status', 'Layanan', 'Loket', 'Pegawai'];
    }
}
