<table>
    <thead>
    <tr>
        <th style="font-weight: bold;">No.</th>
        <th style="font-weight: bold;">Nama</th>
        <th style="font-weight: bold;">Nomor NIK / NPWP</th>
        <th style="font-weight: bold;">No. Telpon</th>
        <th style="font-weight: bold;">Tanggal Berkunjung</th>
        <th style="font-weight: bold;">Waktu Berkunjung</th>
        <th style="font-weight: bold;">Nomor Antrean</th>
        <th style="font-weight: bold;">Jenis</th>
        <th style="font-weight: bold;">Loket</th>
        <th style="font-weight: bold;">Pegawai</th>
        <th style="font-weight: bold;">Status</th>
    </tr>
    </thead>
    <tbody>
    @foreach($data as $item)
        <tr>
            <td>{{ $loop->iteration}}</td>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->nik_atau_npwp }}</td>
            <td>{{ $item->no_telpon }}</td>
            <td>{{ $item->date }}</td>
            <td>{{ $item->time }}</td>
            <td>{{ $item->no_urut }}</td>
            <td>{{ $item->hasLayanan->nama_layanan }}</td>
            <td>Loket {{ $item->hasAntrean->nama_loket }}</td>
            <td>{{ $item->hasPegawai->name }}</td>
            <td>{{ $item->status }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="7" style="font-weight: bold;">Total Data</th>
            <th style="font-weight: bold;">{{$total_data}}</th>
        </tr>
    </tfoot>
</table>

