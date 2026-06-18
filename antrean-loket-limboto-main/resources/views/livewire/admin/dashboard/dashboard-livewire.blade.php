<div>
    @section('header-title', 'Dashboard')
    @section('header-subtitle', 'Dashboard Pegawai KP2KP Limboto')
    @section('breadcrumb')
        <ol class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">
                <b>Dashboard</b>
            </li>
        </ol>
    @endsection
    @php
        use Illuminate\Support\Arr;
    @endphp
    @section('menu-dashboard-active', 'active')
    <section class="row">
        @if (Auth::check())

            <div class="col-12">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Halo {{ Auth::user()->name }}, Bagimana Kabarmu?</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="stats-icon purple mb-2 p-2">
                                            <i class="iconly-boldShow"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">
                                            Total Pengunjung
                                        </h6>
                                        <h6 class="font-extrabold mb-0">{{ $totalPengunjung }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="stats-icon blue mb-2">
                                            <i class="iconly-boldStar"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">Pengunjung Hari Ini</h6>
                                        <h6 class="font-extrabold mb-0">{{ $pengunjungToday }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="stats-icon green mb-2">
                                            <i class="iconly-boldDocument"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">Loket Aktif</h6>
                                        <h6 class="font-extrabold mb-0">{{ $loketAktif }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="stats-icon red mb-2">
                                            <i class="iconly-boldProfile"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">Jumlah Pegawai</h6>
                                        <h6 class="font-extrabold mb-0">{{ $jumlahPegawai }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Jumlah Pengunjung Per Tahun {{ now()->format('Y') }}</h4>
                            </div>
                            <div class="card-body">
                                <canvas id="bar"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header text-center">
                                        <h4>Profil Akun</h4>
                                    </div>
                                    <div class="card-body pb-4 px-4">
                                        <div class="d-flex align-items-cente justify-content-center">
                                            <div class="avatar avatar-xl">
                                                @if (Auth::user()->avatar == null)
                                                    <img class="img-fluid"
                                                        src="{{ asset('mazer/assets/images/faces/1.jpg') }}"
                                                        alt="">
                                                @else
                                                    <img class="img-fluid"
                                                        src="{{ asset('storage/' . Auth::user()->avatar) }}" />
                                                @endif
                                            </div>
                                            <div class="ms-3 name">
                                                @if (Auth::user())
                                                    <h5 class="font-bold">{{ Auth::user()->name }} </h5>
                                                    <h6 class="text-muted mb-0">
                                                        {{ Auth::user()->userRoles[0]->hasRole->nama_role }}</h6>
                                                @else
                                                    <h5 class="font-bold">-</h5>
                                                    <h6 class="text-muted mb-0">-</h6>
                                                @endif

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header text-center">
                                        <h4><i>Quotes</i></h4>
                                        <figure>
                                            <blockquote class="blockquote" wire:poll.60000ms>
                                                <p>{{ Arr::random($quote) }}</p>
                                            </blockquote>
                                            <figcaption class="blockquote-footer">
                                                <cite title="Source Title">KP2KP Limboto</cite>
                                            </figcaption>
                                        </figure>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        @endif
    </section>
</div>
@push('admin-style')
    <link rel="stylesheet" href="{{ asset('mazer/assets/css/shared/iconly.css') }}" />
@endpush

@push('admin-script')
    <script src="{{ asset('mazer/assets/js/pages/chart-js/chart.js') }}"></script>

    <script>
        var ctxBar = document.getElementById("bar").getContext("2d")
        const bulan = [
            'Jan',
            'Feb',
            'Mar',
            'Apr',
            'Mei',
            'Jun',
            'Jul',
            'Agu',
            'Sept',
            'Okt',
            'Nov',
            'Des'
        ];
        var myBar = new Chart(ctxBar, {
            type: "bar",
            data: {
                labels: bulan,
                datasets: [{
                    label: "Pengunjung Tahun " + new Date().getFullYear(),
                    backgroundColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(255, 159, 64, 1)',
                        'rgba(255, 205, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(201, 203, 207, 1)',
                        'rgba(51, 47, 208, 1)',
                        'rgba(197, 57, 180, 1)',
                        'rgba(245, 213, 174, 1)',
                        'rgba(255, 225, 93, 1)',
                        'rgba(255, 248, 10, 1)'
                    ],
                    data: [
                        {{ $pengujungTahunan[0] }},
                        {{ $pengujungTahunan[1] }},
                        {{ $pengujungTahunan[2] }},
                        {{ $pengujungTahunan[3] }},
                        {{ $pengujungTahunan[4] }},
                        {{ $pengujungTahunan[5] }},
                        {{ $pengujungTahunan[6] }},
                        {{ $pengujungTahunan[7] }},
                        {{ $pengujungTahunan[8] }},
                        {{ $pengujungTahunan[9] }},
                        {{ $pengujungTahunan[10] }},
                        {{ $pengujungTahunan[11] }},
                    ],
                }, ],
            },
            options: {
                responsive: true,
                barRoundness: 1,
                title: {
                    display: true,
                    text: "Data Pengunjung",
                },
                legend: {
                    display: true,
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
            },
        })
    </script>
@endpush
