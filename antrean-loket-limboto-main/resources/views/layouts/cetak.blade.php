<html>

<head>
    <title>Stroke</title>
    <meta name="description" content="Sistem Antrean KP2KP Limboto">
    <meta name="author" content="Develop By : Dhaniaffa, A., M., Rizal, A., P., Rizal, T., H.,">
    <link rel="stylesheet" href="{{ asset('mazer/assets/css/main/app.css') }}" />
    <style>
        .bodystroke {
            background-color: #fff;
        }

        .containera {
            width: 8cm;
            height: 6.5cm;
        }

        .noantri {
            width: 6cm;
            height: 1.5cm;
            outline: solid 1px #607080;
            padding: 10px 0px 10px 0px;
            margin: auto;
        }
    </style>
    @livewireStyles()
</head>

<body onload="javascript:window.print()">
    @yield('cetak')
    <script src="{{ asset('mazer/assets/js/bootstrap.js') }}"></script>
    <script src="{{ asset('mazer/assets/js/app.js') }}"></script>
    @livewireScripts()
</body>

</html>
