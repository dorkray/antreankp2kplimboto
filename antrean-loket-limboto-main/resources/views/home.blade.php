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
</head>

<body onload="startTime()">

    <div class="container-fluid p-4">
        {{-- row ke-1 --}}
        <div class="row">
            <div class="col-6">
                <img src="{{ asset('mazer/assets/images/logo/djp_kp2kp.png') }}" alt="" width="50%">
            </div>
            <div class="col-4">

            </div>
            <div class="col-2">
                <div class="card text-end transparent p-2 text-center">
                    <h1><span class="text-white" id="waktu"></span></h1>
                </div>
            </div>
        </div>
        <br>
        {{-- row ke-2 --}}
        <div class="row">
            <div class="col-7">
                <div class="embed-responsive embed-responsive-item embed-responsive-16by9 w-100">
                    <iframe src="https://www.youtube.com/embed/2b9txcAt4e0" style="width: 100%" height="480"
                        allowfullscreen></iframe>
                </div>
            </div>
            <div class="col-5">
                <div class="card transparent">
                    <div class="card-content">
                        <div class="card-body">
                            <h4 class="card-title text-center" style="font-size: 34px"><span
                                    class="text-white">LOKET</span> <span class="text-warning">5</span></h4>
                        </div>
                    </div>
                </div> <br>
                <div class="card transparent" style="height: 360px">
                    <div class="card-content">
                        <div class="card-body">
                            <p class="card-title text-center text-white" style="font-size: 42px">NOMOR ANTREAN</p>
                            <div class="card transparent text-center p-5 mt-5 m-auto">
                                <h1 class="card-text"><span class="text-danger">A</span><span
                                        class="text-white">-005</span></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <div class="row">
            <div class="col-12 transparent p-4 rounded-3">
                <div class="row">
                    {{-- repeat loket 1-dst --}}
                    <div class="col-3 m-auto text-center">
                        <div class="card transparent p-3">
                            <h2 class="card-title"><span class="text-white">LOKET</span> <span
                                    class="text-warning">1</span></h2>
                            <h1 class="card-text"><span class="text-danger">A</span><span class="text-white">-001</span>
                            </h1>
                        </div>
                    </div>

                    <div class="col-3 m-auto text-center">
                        <div class="card transparent p-3">
                            <h2 class="card-title"><span class="text-white">LOKET</span> <span
                                    class="text-warning">2</span></h2>
                            <h1 class="card-text"><span class="text-danger">B</span><span class="text-white">-002</span>
                            </h1>
                        </div>
                    </div>

                    <div class="col-3 m-auto text-center">
                        <div class="card transparent p-3">
                            <h2 class="card-title"><span class="text-white">LOKET</span> <span
                                    class="text-warning">3</span></h2>
                            <h1 class="card-text"><span class="text-danger">A</span><span class="text-white">-003</span>
                            </h1>
                        </div>
                    </div>

                    <div class="col-3 m-auto text-center">
                        <div class="card transparent p-3">
                            <h2 class="card-title"><span class="text-white">LOKET</span> <span
                                    class="text-warning">4</span></h2>
                            <h1 class="card-text"><span class="text-danger">B</span><span class="text-white">-004</span>
                            </h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <div class="row">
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
        </div>
        <br>
        <br>
        <div class="text-center text-black">
            Sistem Antrean &copy; Copyright 2017
            <script>
                new Date().getFullYear() > 2017 && document.write("-" + new Date().getFullYear());
            </script>, KP2KP Limboto.

        </div>
    </div>
    <script src="{{ asset('mazer/assets/js/bootstrap.js') }}"></script>
    <script src="{{ asset('mazer/assets/js/app.js') }}"></script>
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
</body>

</html>
