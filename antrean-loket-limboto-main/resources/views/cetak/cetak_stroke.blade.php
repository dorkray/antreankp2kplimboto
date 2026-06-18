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
</head>

<body onload="javascript:window.print()">
    <div class="containera rounded-2 border" style="color:black;">
        <div class="row p-2">
            <div class="col-8">
                <img src="{{ asset('mazer/assets/images/logo/djp-stroke.png') }}" alt="" width="80%">
            </div>
            <div class="col-4 text-end">
                KP2KP <br>
                LIMBOTO
            </div>
        </div>
        <div class="text-center mb-4">
            <hr class="p-0 m-0">
            <strong>NOMOR ANTREAN</strong>
            <hr class="p-0 m-0">
        </div>
        <div class="noantri rounded-3 text-center">
            <p style="font-size:32px"><b>A-002</b></p>
        </div>
        <div class="m-0 p-0 text-center mt-3">
            <small><strong>Sisa Antrian = 98</strong></small>
        </div>
        <div class="text-center">
            <small><i>Pajak Kuat Indonesia Maju</i></small>
        </div>
    </div>

    <script src="{{ asset('mazer/assets/js/bootstrap.js') }}"></script>
    <script src="{{ asset('mazer/assets/js/app.js') }}"></script>

</body>

</html>
