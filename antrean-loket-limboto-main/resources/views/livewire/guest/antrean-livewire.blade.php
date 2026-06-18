<div>
    <a href="{{route('guest.antrean')}}" class=" d-flex justify-content-center mb-5">
        <img src="{{ asset('mazer/assets/images/logo/djp.png')}}" alt="">
    </a>

    <form wire:submit.prevent='store' style="color: #00157A" autocomplete="off">
        @csrf
        <div class="form-group mb-4">
            <label class="fs-4">
                Nama Lengkap<sup class="text-danger">*</sup>
            </label>
            <input
            type="text"
            class="form-control form-control-xl @error('nama') is-invalid @enderror"
            placeholder="Masukkan Nama Lengkap Anda"
            wire:model='nama'
            />
            @error('nama')
                <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
        <div class="form-group mb-4">
            <label class="fs-4">
                NIK Atau NPWP<sup class="text-danger">*</sup>
            </label>
            <input
            type="number"
            pattern=""
            class="form-control form-control-xl @error('niknpwp') is-invalid @enderror"
            placeholder="Masukkan NIK Atau NPWP Anda"
            wire:model='niknpwp'
            />
            @error('niknpwp')
                <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
        <div class="form-group mb-4">
            <label class="fs-4">
                No. Handphone<sup class="text-danger">*</sup>
            </label>
            <input
            type="number"
            class="form-control form-control-xl @error('notelpon') is-invalid @enderror"
            placeholder="Masukkan Nomor Handphone Anda"
            wire:model='notelpon'
            />
            @error('notelpon')
                <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
        <div class="form-group mb-4">
            <label class="fs-4">
                Jenis Pelayanan<sup class="text-danger">*</sup>
            </label>
            <select class="form-control form-control-xl @error('jenislayanan') is-invalid @enderror"
                wire:model='jenislayanan'
                >
                <option value="" hidden>Silahkan Pilih Jenis Layanan</option>
                @foreach ($getLayananData as $layananData)
                <option value="{{$layananData->id}}">{{$loop->iteration}}. {{$layananData->nama_layanan}}</option>
                @endforeach
            </select>
            @error('jenislayanan')
                <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
        <button class="btn btn-primary btn-block btn-lg shadow-lg mt-2" type="submit">
            Submit
        </button>
    </form>

    @push('guestscript')
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        window.addEventListener('alert', event => {
            Swal.fire({
                position: 'center',
                icon: 'success',
                title: 'Berhasil!',
                text: event.detail.pesan,
                showConfirmButton: false,
                timer: 2000
            })
        })
    </script>

    <script>
        window.addEventListener('cetak', (event)=> {
            let closeWindow = window.open(event.detail.url+"/"+event.detail.antrean, "_blank");
            setTimeout(function closeTab(){
                closeWindow.close();
            }, 3000);
        })
    </script>
@endpush
</div>

