<?php

namespace App\Http\Livewire\Admin\RekapAntrean;

use App\Exports\AntreanExport;
use App\Models\Antrean;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Filters\DateFilter;

class RekapAntreanDatatable extends DataTableComponent
{
    protected $model = Antrean::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id')
        ->setUseHeaderAsFooterEnabled();
    }

    public function columns(): array
    {
        return [
            Column::make('Nomor', 'id')
                ->sortable(),
            Column::make('Nama Pengunjung', 'nama')
                ->sortable()
                ->searchable(),
            Column::make('NIK / NPWP', 'nik_atau_npwp')
                ->sortable()
                ->searchable(),
            Column::make('Nomor Telepon', 'no_telpon')
                ->sortable()
                ->searchable(),
            Column::make('Tanggal Berkunjung', 'date')
                ->sortable()
                ->searchable(),
            Column::make('Waktu Berkunjung', 'time')
                ->sortable()
                ->searchable(),
            Column::make('Nomor Antrean', 'no_urut')
                ->sortable()
                ->searchable(),
            Column::make('Loket', 'hasAntrean.nama_loket')
                ->sortable()
                ->searchable(),
            Column::make('Jenis Pelayanan', 'hasLayanan.nama_layanan')
                ->searchable(),
            Column::make('Pegawai', 'hasPegawai.name')
                ->sortable()
                ->searchable(),
            Column::make('Status', 'status')
                ->sortable()
                ->searchable(),
        ];
    }

    public function filters(): array
    {
        return [
            DateFilter::make('Dari')
                ->filter(function (Builder $builder, string $value) {
                    $builder->where('date', '>=', $value);
                }),
            DateFilter::make('Sampai')
                ->filter(function (Builder $builder, string $value) {
                    $builder->where('date', '<=', $value);
                }),
        ];
    }

    public function bulkActions(): array
    {
        return [
            'export' => 'Export',
        ];
    }

    public function export()
    {
        $data = $this->getSelected();

        $this->clearSelected();

        return Excel::download(new AntreanExport($data), 'Data Pengunjung - Di Export Pada Tanggal - '.now().'.xlsx');
    }
}
