<div>
    <div class="containera rounded-2" style="color:black;">
        <div class="row p-2">
            <div class="col-8">
                <img src="{{ asset('mazer/assets/images/logo/djp-stroke.png') }}" alt="" width="80%">
            </div>
            <div class="col-4 text-end">
                KP2KP <br>
                LIMBOTO
            </div>
        </div>
        <div class="text-center mb-3">
            <hr class="p-0 m-0">
            <strong>NOMOR ANTREAN</strong>
            <hr class="p-0 m-0">
        </div>
        <div class="noantri rounded-3 text-center">
            <p style="font-size:32px"><b>{{ $kode }}-{{ $no }}</b></p>
        </div>
        <div class="m-0 p-0 text-center mt-2">
            <small><strong>Sisa Antrian = {{ $sisaAntrean }}</strong></small>
        </div>
        <div class="text-center">
            <small><i>Pajak Kuat Indonesia Maju</i></small>
            <br>
            <div class="pt-4">
            <small>
                <input type="checkbox" id="Puas" name="Puas" value="Puas">
                <label for="Puas"> Puas &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</label>
                <input type="checkbox" id="Tidak Puas" name="Tidak Puas" value="Tidak Puas">
                <label for="Tidak Puas"> Tidak Puas*</label>
            </small>
            </div>
            <div>
                <small style="font-size: 12px">*Kritik dan saran silahkan tulis di belakang kertas ini</small>
            </div>
        </div>
    </div>
</div>
