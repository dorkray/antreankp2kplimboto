<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sistem Antrean KP2KP Limboto </title>
    <meta name="description" content="Sistem Antrean KP2KP Limboto">
    <meta name="author" content="Develop By : Dhaniaffa, A., M., Rizal, A., P., Rizal, T., H.,">
    <link rel="stylesheet" href="{{ asset('mazer/assets/css/main/app.css') }}" />

    <link rel="shortcut icon" href="{{ asset('mazer/assets/images/logo/icondjp.png') }}" type="image/x-icon" />
    <link rel="shortcut icon" href="{{ asset('mazer/assets/images/logo/icondjp.png') }}" type="image/png" />
    <style>
        body {
            background: url('{{ asset('mazer/assets/images/bg/bg_transparant.png') }}');
            background-repeat: no-repeat;
            background-size: cover;
        }

        .transparent {
            background: rgba(0, 0, 0, 0.5);
            margin: 0px auto;
            color: #fff;
            text-align: center;
        }
    </style>
    @livewireStyles
</head>

<body onload="startTime()">

    <div class="container-fluid p-4">
        @livewire('guest.home-screen.index', [], key(time()))
        <br>
        <div class="text-center text-black">
            Sistem Antrean &copy; Copyright
            <script>
                document.write("" + new Date().getFullYear());
            </script>, KP2KP Limboto.

        </div>
    </div>
    <audio id="intro" src="{{ asset('audio/panggil/intro_1_5.mp3') }}" type="audio/mp3" controlslist="nodownload">
        <audio id="nomorantrean" src="{{ asset('audio/panggil/nomor_antrian.mp3') }}" type="audio/mp3"
            controlslist="nodownload">
            <audio id="silahkan" src="{{ asset('audio/panggil/silahkan_menuju.mp3') }}" type="audio/mp3"
                controlslist="nodownload"></audio>
            <audio id="seratus" src="{{ asset('audio/panggil/seratus.mp3') }}" type="audio/mp3"
                controlslist="nodownload"></audio>
            <audio id="seribu" src="{{ asset('audio/panggil/seribu.mp3') }}" type="audio/mp3"
                controlslist="nodownload"></audio>
            <audio id="belas" src="{{ asset('audio/panggil/belas.mp3') }}" type="audio/mp3"
                controlslist="nodownload"></audio>
            <audio id="puluh" src="{{ asset('audio/panggil/puluh.mp3') }}" type="audio/mp3"
                controlslist="nodownload"></audio>
            <audio id="ratus" src="{{ asset('audio/panggil/ratus.mp3') }}" type="audio/mp3"
                controlslist="nodownload"></audio>
            <audio id="KodeA" src="{{ asset('audio/panggil/A.mp3') }}" type="audio/mp3"
                controlslist="nodownload"></audio>
            <audio id="KodeB" src="{{ asset('audio/panggil/B.mp3') }}" type="audio/mp3"
                controlslist="nodownload"></audio>
            <audio id="1" src="{{ asset('audio/panggil/1.mp3') }}" type="audio/mp3"
                controlslist="nodownload"></audio>
            <audio id="2" src="{{ asset('audio/panggil/2.mp3') }}" type="audio/mp3"
                controlslist="nodownload"></audio>
            <audio id="3" src="{{ asset('audio/panggil/3.mp3') }}" type="audio/mp3"
                controlslist="nodownload"></audio>
            <audio id="4" src="{{ asset('audio/panggil/4.mp3') }}" type="audio/mp3"
                controlslist="nodownload"></audio>
            <audio id="5" src="{{ asset('audio/panggil/5.mp3') }}" type="audio/mp3"
                controlslist="nodownload"></audio>
            <audio id="6" src="{{ asset('audio/panggil/6.mp3') }}" type="audio/mp3"
                controlslist="nodownload"></audio>
            <audio id="7" src="{{ asset('audio/panggil/7.mp3') }}" type="audio/mp3"
                controlslist="nodownload"></audio>
            <audio id="8" src="{{ asset('audio/panggil/8.mp3') }}" type="audio/mp3"
                controlslist="nodownload"></audio>
            <audio id="9" src="{{ asset('audio/panggil/9.mp3') }}" type="audio/mp3"
                controlslist="nodownload"></audio>
            <audio id="10" src="{{ asset('audio/panggil/10.mp3') }}" type="audio/mp3"
                controlslist="nodownload"></audio>
            <audio id="11" src="{{ asset('audio/panggil/11.mp3') }}" type="audio/mp3"
                controlslist="nodownload"></audio>

            {{-- Script --}}
            <script src="{{ asset('mazer/assets/js/bootstrap.js') }}"></script>
            <script src="{{ asset('mazer/assets/js/jquery.min.js') }}"></script>
            <script src="{{ asset('mazer/assets/js/app.js') }}"></script>
            <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
            <script type="text/javascript">
            </script>
            <script type="text/javascript">
                // Pusher.logToConsole = true;
                var pusher = new Pusher("@php echo env('PUSHER_APP_KEY'); @endphp", {
                    cluster: 'ap1'
                });

                var channel = pusher.subscribe('audio');
                channel.bind('new-audio-request', function(data) {
                    var videos = document.getElementsByTagName('video').length
                    if(videos == 1)
                    {
                        var videoHome = document.getElementById('videoPlay');
                        videoHome.volume = 0;
                    } else {
                        for (i=0;i<videos;i++)
                        {
                            document.getElementsByTagName('video')[i].volume = 0;
                        }
                    }
                    // Set Audio Video Jadi 0

                    // Play Audio Intro
                    document.getElementById('intro').pause();
                    document.getElementById('intro').currentTime = 0;
                    document.getElementById('intro').play();

                    totalwaktu = document.getElementById('intro').duration * 1000;

                    // Play Audio Nomor Antrean
                    setTimeout(function() {
                        document.getElementById('nomorantrean').pause();
                        document.getElementById('nomorantrean').currentTime = 0;
                        document.getElementById('nomorantrean').play();
                    }, totalwaktu);
                    totalwaktu = totalwaktu + 2000;

                    // Play Audio Kode Antrean
                    setTimeout(function() {
                        document.getElementById('Kode' + data.kode).pause();
                        document.getElementById('Kode' + data.kode).currentTime = 0;
                        document.getElementById('Kode' + data.kode).play();
                    }, totalwaktu);
                    totalwaktu = totalwaktu + 500;

                    // Play Audio Nomor Antrean 1-9
                    if (data.noUrut < 10) {
                        // Play Audio Silahkan Menuju Ke Loket
                        setTimeout(function() {
                            document.getElementById(data.noUrut).pause();
                            document.getElementById(data.noUrut).currentTime = 0;
                            document.getElementById(data.noUrut).play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1000;
                    } else if (data.noUrut == 10) {
                        setTimeout(function() {
                            document.getElementById('10').pause();
                            document.getElementById('10').currentTime = 0;
                            document.getElementById('10').play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1500;
                    } else if (data.noUrut == 11) {
                        setTimeout(function() {
                            document.getElementById('11').pause();
                            document.getElementById('11').currentTime = 0;
                            document.getElementById('11').play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1500;
                    } else if (data.noUrut == 100) {
                        setTimeout(function() {
                            document.getElementById('seratus').pause();
                            document.getElementById('seratus').currentTime = 0;
                            document.getElementById('seratus').play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1000;
                    } else if (data.noUrut == 1000) {
                        setTimeout(function() {
                            document.getElementById('seribu').pause();
                            document.getElementById('seribu').currentTime = 0;
                            document.getElementById('seribu').play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1000;
                    } else if (data.noUrut > 11 && data.noUrut < 20) {
                        setTimeout(function() {
                            document.getElementById(data.noUrut % 10).pause();
                            document.getElementById(data.noUrut % 10).currentTime = 0;
                            document.getElementById(data.noUrut % 10).play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1000;
                        setTimeout(function() {
                            document.getElementById('belas').pause();
                            document.getElementById('belas').currentTime = 0;
                            document.getElementById('belas').play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1000;
                    } else if (data.noUrut < 100) {
                        setTimeout(function() {
                            document.getElementById(Math.floor(data.noUrut / 10) % 10).pause();
                            document.getElementById(Math.floor(data.noUrut / 10) % 10).currentTime = 0;
                            document.getElementById(Math.floor(data.noUrut / 10) % 10).play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1000;
                        setTimeout(function() {
                            document.getElementById('puluh').pause();
                            document.getElementById('puluh').currentTime = 0;
                            document.getElementById('puluh').play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1000;
                        setTimeout(function() {
                            document.getElementById(data.noUrut % 10).pause();
                            document.getElementById(data.noUrut % 10).currentTime = 0;
                            document.getElementById(data.noUrut % 10).play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1000;
                    } else if (data.noUrut < 110) {
                        setTimeout(function() {
                            document.getElementById('seratus').pause();
                            document.getElementById('seratus').currentTime = 0;
                            document.getElementById('seratus').play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1000;
                        setTimeout(function() {
                            document.getElementById(data.noUrut % 10).pause();
                            document.getElementById(data.noUrut % 10).currentTime = 0;
                            document.getElementById(data.noUrut % 10).play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1000;
                    } else if (data.noUrut == 110) {
                        setTimeout(function() {
                            document.getElementById('seratus').pause();
                            document.getElementById('seratus').currentTime = 0;
                            document.getElementById('seratus').play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1000;
                        setTimeout(function() {
                            document.getElementById('10').pause();
                            document.getElementById('10').currentTime = 0;
                            document.getElementById('10').play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1000;
                    } else if (data.noUrut == 111) {
                        setTimeout(function() {
                            document.getElementById('seratus').pause();
                            document.getElementById('seratus').currentTime = 0;
                            document.getElementById('seratus').play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1000;
                        setTimeout(function() {
                            document.getElementById('11').pause();
                            document.getElementById('11').currentTime = 0;
                            document.getElementById('11').play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1000;
                    } else if (data.noUrut > 111 && data.noUrut < 120) {
                        setTimeout(function() {
                            document.getElementById('seratus').pause();
                            document.getElementById('seratus').currentTime = 0;
                            document.getElementById('seratus').play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1000;
                        setTimeout(function() {
                            document.getElementById(data.noUrut % 10).pause();
                            document.getElementById(data.noUrut % 10).currentTime = 0;
                            document.getElementById(data.noUrut % 10).play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 800;
                        setTimeout(function() {
                            document.getElementById('belas').pause();
                            document.getElementById('belas').currentTime = 0;
                            document.getElementById('belas').play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1000;
                    } else if (data.noUrut > 111 && data.noUrut < 199) {
                        setTimeout(function() {
                            document.getElementById('seratus').pause();
                            document.getElementById('seratus').currentTime = 0;
                            document.getElementById('seratus').play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1000;
                        setTimeout(function() {
                            document.getElementById(Math.floor(data.noUrut / 10) % 10).pause();
                            document.getElementById(Math.floor(data.noUrut / 10) % 10).currentTime = 0;
                            document.getElementById(Math.floor(data.noUrut / 10) % 10).play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 800;
                        setTimeout(function() {
                            document.getElementById('puluh').pause();
                            document.getElementById('puluh').currentTime = 0;
                            document.getElementById('puluh').play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1000;
                        setTimeout(function() {
                            document.getElementById(data.noUrut % 10).pause();
                            document.getElementById(data.noUrut % 10).currentTime = 0;
                            document.getElementById(data.noUrut % 10).play();
                        }, totalwaktu);
                        totalwaktu = totalwaktu + 1000;
                    } else if (data.noUrut > 199 && data.noUrut < 1000) {
                        if (Math.floor(data.noUrut / 10) % 10 == 0 && data.noUrut % 10 == 0) {
                            setTimeout(function() {
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).pause();
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).currentTime = 0;
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                            setTimeout(function() {
                                document.getElementById('ratus').pause();
                                document.getElementById('ratus').currentTime = 0;
                                document.getElementById('ratus').play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                        } else if (Math.floor(data.noUrut / 10) % 10 == 0 && data.noUrut % 10 != 0) {
                            setTimeout(function() {
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).pause();
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).currentTime = 0;
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                            setTimeout(function() {
                                document.getElementById('ratus').pause();
                                document.getElementById('ratus').currentTime = 0;
                                document.getElementById('ratus').play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                            setTimeout(function() {
                                document.getElementById(data.noUrut % 10).pause();
                                document.getElementById(data.noUrut % 10).currentTime = 0;
                                document.getElementById(data.noUrut % 10).play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                        } else if (Math.floor(data.noUrut / 10) % 10 == 1 && data.noUrut % 10 == 0) {
                            setTimeout(function() {
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).pause();
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).currentTime = 0;
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                            setTimeout(function() {
                                document.getElementById('ratus').pause();
                                document.getElementById('ratus').currentTime = 0;
                                document.getElementById('ratus').play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                            setTimeout(function() {
                                document.getElementById('10').pause();
                                document.getElementById('10').currentTime = 0;
                                document.getElementById('10').play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                        } else if (Math.floor(data.noUrut / 10) % 10 == 1 && data.noUrut % 10 == 1) {
                            setTimeout(function() {
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).pause();
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).currentTime = 0;
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                            setTimeout(function() {
                                document.getElementById('ratus').pause();
                                document.getElementById('ratus').currentTime = 0;
                                document.getElementById('ratus').play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                            setTimeout(function() {
                                document.getElementById('11').pause();
                                document.getElementById('11').currentTime = 0;
                                document.getElementById('11').play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                        } else if (Math.floor(data.noUrut / 10) % 10 == 1 && data.noUrut % 10 != 1) {
                            setTimeout(function() {
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).pause();
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).currentTime = 0;
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                            setTimeout(function() {
                                document.getElementById('ratus').pause();
                                document.getElementById('ratus').currentTime = 0;
                                document.getElementById('ratus').play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                            setTimeout(function() {
                                document.getElementById(data.noUrut % 10).pause();
                                document.getElementById(data.noUrut % 10).currentTime = 0;
                                document.getElementById(data.noUrut % 10).play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                            setTimeout(function() {
                                document.getElementById('belas').pause();
                                document.getElementById('belas').currentTime = 0;
                                document.getElementById('belas').play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                        } else if (Math.floor(data.noUrut / 10) % 10 != 1) {
                            setTimeout(function() {
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).pause();
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).currentTime = 0;
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                            setTimeout(function() {
                                document.getElementById('ratus').pause();
                                document.getElementById('ratus').currentTime = 0;
                                document.getElementById('ratus').play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                            setTimeout(function() {
                                document.getElementById(Math.floor(data.noUrut / 10) % 10).pause();
                                document.getElementById(Math.floor(data.noUrut / 10) % 10).currentTime = 0;
                                document.getElementById(Math.floor(data.noUrut / 10) % 10).play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                            setTimeout(function() {
                                document.getElementById('puluh').pause();
                                document.getElementById('puluh').currentTime = 0;
                                document.getElementById('puluh').play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                            setTimeout(function() {
                                document.getElementById(data.noUrut % 10).pause();
                                document.getElementById(data.noUrut % 10).currentTime = 0;
                                document.getElementById(data.noUrut % 10).play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                        }
                    } else if (data.noUrut > 1000 && data.noUrut < 1200) {
                        if (data.noUrut < 1010) {
                            setTimeout(function() {
                                document.getElementById('seribu').pause();
                                document.getElementById('seribu').currentTime = 0;
                                document.getElementById('seribu').play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;

                            setTimeout(function() {
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).pause();
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).currentTime = 0;
                                document.getElementById(Math.floor(data.noUrut / 100) % 10).play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                        } else if (data.noUrut == 1010) {
                            setTimeout(function() {
                                document.getElementById('seribu').pause();
                                document.getElementById('seribu').currentTime = 0;
                                document.getElementById('seribu').play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                            setTimeout(function() {
                                document.getElementById('10').pause();
                                document.getElementById('10').currentTime = 0;
                                document.getElementById('10').play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                        } else if (data.noUrut == 1011) {
                            setTimeout(function() {
                                document.getElementById('seribu').pause();
                                document.getElementById('seribu').currentTime = 0;
                                document.getElementById('seribu').play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                            setTimeout(function() {
                                document.getElementById('11').pause();
                                document.getElementById('11').currentTime = 0;
                                document.getElementById('11').play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                        } else if (data.noUrut < 1020) {
                            setTimeout(function() {
                                document.getElementById('seribu').pause();
                                document.getElementById('seribu').currentTime = 0;
                                document.getElementById('seribu').play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;

                            setTimeout(function() {
                                document.getElementById(data.noUrut % 10).pause();
                                document.getElementById(data.noUrut % 10).currentTime = 0;
                                document.getElementById(data.noUrut % 10).play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;

                            setTimeout(function() {
                                document.getElementById('belas').pause();
                                document.getElementById('belas').currentTime = 0;
                                document.getElementById('belas').play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                        } else if (data.noUrut >= 1020 && data.noUrut < 1099) {
                            setTimeout(function() {
                                document.getElementById('seribu').pause();
                                document.getElementById('seribu').currentTime = 0;
                                document.getElementById('seribu').play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;

                            setTimeout(function() {
                                document.getElementById(Math.floor(data.noUrut / 10) % 10).pause();
                                document.getElementById(Math.floor(data.noUrut / 10) % 10).currentTime = 0;
                                document.getElementById(Math.floor(data.noUrut / 10) % 10).play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;

                            setTimeout(function() {
                                document.getElementById('puluh').pause();
                                document.getElementById('puluh').currentTime = 0;
                                document.getElementById('puluh').play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                            setTimeout(function() {
                                document.getElementById(data.noUrut % 10).pause();
                                document.getElementById(data.noUrut % 10).currentTime = 0;
                                document.getElementById(data.noUrut % 10).play();
                            }, totalwaktu);
                            totalwaktu = totalwaktu + 1000;
                        }
                    }



                    // Play Audio Silahkan Menuju Ke Loket
                    setTimeout(function() {
                        document.getElementById('silahkan').pause();
                        document.getElementById('silahkan').currentTime = 0;
                        document.getElementById('silahkan').play();
                    }, totalwaktu);
                    totalwaktu = totalwaktu + 2500;

                    // Play Audio Loket Berapa
                    setTimeout(function() {
                        document.getElementById(data.loket).pause();
                        document.getElementById(data.loket).currentTime = 0;
                        document.getElementById(data.loket).play();
                    }, totalwaktu);
                    totalwaktu = totalwaktu + 1500;

                    // Set Audio Video Jadi 50%
                    setTimeout(function() {
                        if(videos == 1)
                        {
                            videoHome.volume = 0.5;
                        } else {
                            for (i=0;i<videos;i++)
                            {
                                document.getElementsByTagName('video')[i].volume = 0.5;
                            }
                        }
                    }, totalwaktu);

                });
            </script>
            <script>
                function startTime() {
                    const today = new Date();
                    let h = today.getHours();
                    let m = today.getMinutes();
                    m = checkTime(m);
                    document.getElementById('waktu').innerHTML = h + ":" + m;
                    setTimeout(startTime, 1000);
                }

                function checkTime(i) {
                    if (i < 10) {
                        i = "0" + i
                    }; // add zero in front of numbers < 10
                    return i;
                }


            </script>
            @livewireScripts
            @stack('script')
            <x-livewire-alert::scripts />
</body>

</html>
