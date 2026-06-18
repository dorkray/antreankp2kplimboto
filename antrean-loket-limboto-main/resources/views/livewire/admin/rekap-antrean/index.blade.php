<div>
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="container">
                    Laporan <div class="float-end">
                        <form action="{{url('/admin/rekap-antrean/export-excel')}}" method="POST">
                            @csrf
                            <input type="hidden" wire:model="tgl_awal" name="tgl_awal">
                            <input type="hidden" wire:model="tgl_akhir" name="tgl_akhir">
                            <button class="btn btn-success" type="submit"><i class="bi bi-file-earmark-excel"></i> Export Excel</button></div>
                        </form>
                </div>
            </div>
            <div class="row my-3">
                <div class="col-md-5">
                    <input class="form-control" wire:change="changeDate" wire:model="tgl_awal" type="date" />
                </div>
                <div class="col-md-2 text-center">To</div>
                <div class="col-md-5">
                    <input class="form-control" wire:change="changeDate" wire:model="tgl_akhir" type="date" />
                </div>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Waktu</th>
                        <th>Jumlah Antrean</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($antreans as $antrean)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $antrean['date'] }}</td>
                            <td>{{ $antrean['antrean'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
