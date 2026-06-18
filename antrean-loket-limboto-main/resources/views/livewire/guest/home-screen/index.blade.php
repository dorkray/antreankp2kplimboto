<div>
    {{-- row ke-1 --}}
    <div class="row" style="margin-top: 50px">
        <div class="col-lg-6 col-md-6">
            <img src="{{ asset('mazer/assets/images/logo/djp_kp2kp.png') }}" alt="" width="50%">
        </div>
        <div class="col-lg-4 col-md-4">

        </div>
        <div class="col-lg-2 col-md-2" wire:ignore>
            <div class="card text-end transparent p-2 text-center">
                <h1><span class="text-white" id="waktu"></span></h1>
            </div>
        </div>
    </div>
    <br>
    {{-- row ke-2 --}}
    <div class="row" style="margin-top: 50px">
        <div class="col-lg-8 col-md-8">
            <div id="carouselExampleControls" class="carousel slide" wire:ignore>
                <div class="carousel-inner">
                    @forelse ($video as $konten)
                        <div class="carousel-item @if ($loop->iteration == 1) active @endif embed-responsive embed-responsive-16by9">
                            @if ($jumlah != 1)
                                <video id="video{{ $loop->iteration }}" class="img-fluid"
                                    @if (!$cekBrowser) autoplay muted onloadedmetadata="setRenggangWaktu({{ $loop->iteration }})" @endif>
                                    <source
                                        src="@if ($konten->file_video != null) {{ asset('storage/' . $konten->file_video) }}@else{{ asset($konten->url_video) }} @endif"
                                        type="video/mp4" />
                                </video>
                            @else
                                <video id="videoPlay" class="img-fluid" autoplay loop
                                    @if (!$cekBrowser) muted onloadedmetadata="setWaktu({{ $loop->iteration }})" @endif>
                                    <source
                                        src="@if ($konten->file_video != null) {{ asset('storage/' . $konten->file_video) }}@else{{ asset($konten->url_video) }} @endif"
                                        type="video/mp4" />
                                </video>
                            @endif
                        </div>
                    @empty
                        <div class="carousel-item active embed-responsive embed-responsive-16by9">
                            <video class="img-fluid" autoplay loop muted>
                                <source src="{{ asset('video/demo.mp4') }}" type="video/mp4" />
                            </video>
                        </div>
                    @endforelse
                </div>
                <button class="carousel-control-prev visually-hidden" type="button"
                    data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next visually-hidden" type="button"
                    data-bs-target="#carouselExampleControls" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 m-auto">
            <div class="row" wire:poll.5s="refreshAntreanTerakhir">
                <div class="col-lg-12 col-md-12 card transparent mb-4">
                    <div class="card-content">
                        <div class="card-body">
                            <h4 class="card-title text-center" style="font-size: 50px"><span
                                    class="text-white">LOKET</span>
                                <span class="text-warning">
                                    @if ($antreanTerakhir)
                                        {{ $antreanTerakhir->hasAntrean->nama_loket }}
                                    @endif
                                </span>
                            </h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 card transparent" style="height: 220px">
                    <div class="card-content m-auto">
                        <div class="card-body p-3">
                            <p class="card-title text-center text-white" style="font-size: 34px"><b>NOMOR ANTREAN</b>
                            </p>
                            <div class="card transparent text-center p-4 m-auto">
                                @if ($antreanTerakhir)
                                    <h1 class="card-text" style="font-size: 60px"><span
                                            class="text-danger">{{ $antreanTerakhir->hasLayanan->kode_layanan }}</span><span
                                            class="text-white">-{{ str_pad($antreanTerakhir->no_urut, 3, '0', STR_PAD_LEFT) }}</span>
                                    </h1>
                                @else
                                    <h1 class="card-text">
                                        <span class="text-white">-</span>
                                    </h1>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    {{-- row ke-3 --}}
    <div class="row" style="margin-top: 50px">
        <div class="col-lg-12 col-md-12 transparent p-4 rounded-3">
            <div class="row" wire:poll.5s="refreshLoket">
                @foreach ($lokets as $loket)
                    <div class="col">
                        <div class="row justify-content-center m-auto text-center">
                            @if (count($lokets) > 10)
                                <div class="card transparent p-2 m-2" style="width: 14rem;">
                                    <h2 class="card-title"><span class="text-white" style="font-size: 28px">LOKET</span>
                                        <span class="text-warning">{{ $loket->nama_loket }}</span>
                                    </h2>
                                    <h1 class="card-text">
                                        @if ($loket->antreanAktif())
                                            <span
                                                class="text-danger">{{ $loket->antreanAktif()->hasLayanan->kode_layanan }}</span><span
                                                class="text-white">-{{ str_pad($loket->antreanAktif()->no_urut, 3, '0', STR_PAD_LEFT) }}</span>
                                        @else
                                            <span class="text-white">-</span>
                                        @endif
                                    </h1>
                                </div>
                            @else
                                <div class="card transparent p-2 m-2">
                                    <h2 class="card-title"><span class="text-white" style="font-size: 28px">LOKET</span>
                                        <span class="text-warning">{{ $loket->nama_loket }}</span>
                                    </h2>
                                    <h1 class="card-text">
                                        @if ($loket->antreanAktif())
                                            <span
                                                class="text-danger">{{ $loket->antreanAktif()->hasLayanan->kode_layanan }}</span><span
                                                class="text-white">-{{ str_pad($loket->antreanAktif()->no_urut, 3, '0', STR_PAD_LEFT) }}</span>
                                        @else
                                            <span class="text-white">-</span>
                                        @endif
                                    </h1>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    {{-- <div class="row">
        <div class="col-12 card transparent p-1">
            <div class="m-auto">
                <h3 class="text-warning m-auto">
                    <marquee behavior="" direction=""> <i>Lorem ipsum dolor sit amet, consectetur adipisicing
                            elit.
                            Nulla et nobis delectus ab quo quaerat obcaecati dicta corrupti deleniti ullam.
                            Perspiciatis
                            sint eligendi beatae molestiae tempora alias nobis laboriosam consequuntur.</i>
                    </marquee>

                </h3>
            </div>
        </div>
    </div> --}}
</div>

@push('script')
    {{-- Script Video --}}
    <script>
        var isFirefox = typeof InstallTrigger !== 'undefined';
        var nomor = 0;
        var jumlah = 0;

        if (isFirefox) {
            @if ($jumlah != 1)
                var vid = document.getElementById("video1");

                vid.play();
                vid.volume = 0.5;
            @else
                var vid2 = document.getElementById("videoPlay");
                vid2.volume = 0.5;
            @endif
            $('#carouselExampleControls').on('slid.bs.carousel', function() {
                $('#video' + nomor).trigger('play');
                var getVideo = document.getElementById("video" + nomor);
                getVideo.volume = 0.5;
            });
        }

        if (!isFirefox) {
            function setRenggangWaktu(id) {
                var cek = Number.isInteger(id);
                if (cek) {
                    var video_duration = document.getElementById('video' + id).duration;
                    document.getElementById("video" + id).setAttribute("data-interval", video_duration);
                    var video = document.getElementById("video" + id);

                    $(document).on("click", function(e) {
                        video.muted = !video.muted;
                        video.volume = 0.5;
                    });
                }
            }

            function setWaktu(id) {
                var cek = Number.isInteger(id);
                if (cek) {
                    var video = document.getElementById("videoPlay");

                    $(document).on("click", function(e) {
                        video.muted = !video.muted;
                        video.volume = 0.5;
                    });
                }
            }

            $('#carouselExampleControls').on('slid.bs.carousel', function() {
                $('#video' + nomor).trigger('play');

            });
        }

        @foreach ($video as $item)
            $('#video{{ $loop->iteration }}').on('ended', function(e) {
                if (nomor >= jumlah) {
                    nomor = 1;
                } else {
                    nomor = {{ $loop->iteration }} + 1;
                }
                $('.carousel-inner').carousel('next');
                $('#video{{ $loop->iteration }}').trigger('pause');
            });
            jumlah += 1;
        @endforeach
    </script>
@endpush
