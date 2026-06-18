<div>
    @section('header-title', 'Data Pengunjung')
    @section('header-subtitle', 'Dashboard Data Pengunjung')
    @section('menu-rekap-antrean-active', 'active')
    @section('menu-rekap-pengunjung', 'active')
    @section('breadcrumb')
        <ol class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">
                <b>Dashboard</b> / Data Pengunjung
            </li>
        </ol>
    @endsection
    @section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <livewire:admin.rekap-antrean.rekap-antrean-datatable theme="bootstrap-5" />
                </div>
            </div>
        </div>
    </div>
    @endsection
</div>

@push('admin-script')
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endpush
