<div>
    @section('header-title', 'Loket ' . $getLoketData->nama_loket)
    @section('header-subtitle', 'Dashboard Loket ' . $getLoketData->nama_loket)
    @section('breadcrumb')
        <ol class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">
                <b>Loket</b> / Loket {{ $getLoketData->nama_loket }}
            </li>
        </ol>
    @endsection
    @section('menu-antrean-active', 'active')
    @php
        use Illuminate\Support\Str;
    @endphp
    <div class="row">
        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-header bg-primary ">
                    <h5 class="text-center text-white">Antrean Berlangsung</h5>
                </div>
                <div class="card-body text-center mt-3">
                    @if ($mulai)
                        <h5 class="card-title">Nomor :</h5>
                        <p class="card-text" style="font-size: 4rem">{{ $antreanData->hasLayanan->kode_layanan }} -
                            {{ $antreanData->no_urut }}</p>
                    @else
                        <h5 class="card-title">Antrean Off</h5>
                        <p class="card-text" style="font-size: 2rem">Silahkan Tekan Tombol Mulai</p>
                    @endif
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="d-flex justify-content-between">
                            @if ($mulai)
                                <button class="btn btn-lg btn-danger" wire:click.prevent='panggil' wire:key='loket-{{$getLoketData->id}}-call-queue'
                                    {{ $tombol ? 'disabled' : '' }}><i
                                        class="bi bi-volume-up-fill px-2"></i>Panggil</button>
                                <button class="btn btn-lg btn-primary" type="button" data-bs-toggle="modal"
                                    data-bs-target="#loketModal"><i
                                        class="bi bi-arrow-right-square px-2" wire:key='loket-{{$getLoketData->id}}-button-modal'></i>Selanjutnya</button>
                            @else
                                <button class="btn btn-lg btn-danger" type="button"
                                    wire:click.prevent='mulaiAntrean'><i class="bi bi-record-fill px-2" wire:key='loket-{{$getLoketData->id}}-start-queue'></i>Mulai
                                    Antrean
                                </button>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-header bg-primary">
                    <h5 class="text-center text-white">Identitas Pengunjung</h5>
                </div>
                <div class="card-body">
                    <table style="font-size: 1.5rem" class="mt-3">
                        <tr>
                            <td>Nama Lengkap</td>
                            <td>:</td>
                            <td></td>
                            <td>
                                @if ($mulai)
                                    {{ $antreanData->nama }}
                                @else
                                    {{ '-' }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>NIK / NPWP</td>
                            <td>:</td>
                            <td></td>
                            <td>
                                @if ($mulai)
                                    {{ $antreanData->nik_atau_npwp }}
                                @else
                                    {{ '-' }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Jenis Layanan</td>
                            <td>:</td>
                            <td></td>
                            <td>
                                @if ($mulai)
                                    {{ $antreanData->hasLayanan->nama_layanan }}
                                @else
                                    {{ '-' }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>No. Telepon</td>
                            <td>:</td>
                            <td></td>
                            <td>
                                @if ($mulai)
                                    {{ $antreanData->no_telpon }}
                                @else
                                    {{ '-' }}
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>

            </div>
        </div>
    </div>
    <div class="row" wire:poll>
        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-header bg-danger">
                    <h5 class="text-center text-white">Sisa Antrean</h5>
                </div>
                <div class="card-body text-center mt-3">
                    <p class="card-text" style="font-size: 2rem">Antrean Tersisa : {{ $sisaAntrean }}</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-header bg-warning">
                    <h5 class="text-center">Antrean Terlewat</h5>
                </div>
                <div class="card-body text-center mt-3">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>No. Antrean</th>
                                    <th>Nama</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($skipAntrean2 as $antrean)
                                <tr wire:key='daftar-antrean-{{$antrean->id}}'>
                                    <td>{{$antrean->no_urut}}</td>
                                    <td>{{$antrean->nama}}</td>
                                    <td>{{$antrean->status}}</td>
                                    <td>
                                        @if($mulai)
                                            <button class="btn bg-primary text-white mt-1" wire:click.prevent="skipPanggil({{$antrean->id}})" type="button" data-bs-toggle="modal" data-bs-target="#loketModal2"><span  class="bi bi-file-earmark-person"> Layani</span></button>
                                        @else
                                            <button class="btn bg-primary text-white mt-1" wire:click.prevent="skipPanggil({{$antrean->id}})"><span  class="bi bi-file-earmark-person"> Layani</span></button>
                                        @endif
                                    </td>
                                </tr>

                            @endforeach
                            </tbody>
                        </table>
                        <br>
                        <ul class="pagination justify-content-center">
                            {{$skipAntrean2->links()}}
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        @if ($mulai)
            <!-- Modal Selanutnya / SKip-->
            <div class="modal" id="loketModal" tabindex="-1" aria-labelledby="loketModalLabel" aria-hidden="true"
                wire:ignore.self>
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="loketModalLabel">Konfirmasi Pelayanan Pengunjung</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Apakah Pengunjung Telah Selesai Dilayani?</p>
                            <p><strong>Nomor Antrean : {{ $antreanData->hasLayanan->kode_layanan }} -
                                    {{ $antreanData->no_urut }}</strong></p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" wire:key='loket-{{$getLoketData->id}}-cancel'>Tutup</button>
                            <button type="button" class="btn btn-danger" wire:click.prevent='skipAntrean' wire:key='loket-{{$getLoketData->id}}-skip'>Lewati
                                Antrean</button>
                            <button type="button" class="btn btn-primary"
                                wire:click.prevent='selanjutnyaAntrean' wire:key='loket-{{$getLoketData->id}}-done'>Selesai
                                Dilayani</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Konfirmasi-->
            <div class="modal" id="loketModal2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" wire:ignore.self>
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title text-danger" id="exampleModalLabel">Peringatan! Data Antrean {{$antreanData->hasLayanan->kode_layanan}} - {{$antreanData->no_urut}} Belum Disimpan!</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Apakah anda ingin menyimpan data?
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" wire:key='loket-{{$getLoketData->id}}-confirm-close'>Tutup</button>
                            <button type="button" class="btn btn-primary" wire:click.prevent="dataSementara" wire:key='loket-{{$getLoketData->id}}-confirm-save'>Selesai, Simpan Data</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @push('admin-script')
        <script>
            window.onbeforeunload = function() {
                return "Peringatan! Jika Anda Memuat Kembali Halaman Ini Maka Terdapat Data Yang Tidak Tersimpan Apakah Anda Yakin?";
            };
        </script>

        <script>
            window.addEventListener('antrean', event => {
                Swal.fire({
                    position: 'center',
                    icon: 'info',
                    title: 'Tidak Ada Antrean!',
                    text: event.detail.pesan,
                    showConfirmButton: false,
                    timer: 1500
                })
            })
        </script>

        <script>
            window.addEventListener('tutupModal', event => {
                $('#loketModal').modal("toggle");
            });
            window.addEventListener('removeBackdrop', event => {
                $('.modal-backdrop').hide();
            });
            window.addEventListener('closeModal', event => {
                $('#loketModal2').modal().hide();
                $('.modal-backdrop').hide();
            });
            window.addEventListener('showModal', event => {
                $('.modal-backdrop').show();
                $('#loketModal2').modal().show();
            });
        </script>

        <script>
            window.addEventListener('audioPlay', event => {
                setTimeout(function() {
                    Livewire.emit('suaraHabis')
                }, 8000);
            })
        </script>
    @endpush
