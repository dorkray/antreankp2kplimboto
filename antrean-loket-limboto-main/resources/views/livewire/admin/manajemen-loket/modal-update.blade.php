<div>
    <div class="row">
        <div class="input-style-1">
            <label for="nama_loket">Nama Loket</label>
            <input type="number" class="form-control {{$errors->first('nama_loket') ? "is-invalid" : "" }}" wire:model="nama_loket" placeholder="Contoh : 1">
            @error('nama_loket')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>
        <br>
        <br>
        <div class="mt-3">
            <div class="float-end">
                <div wire:loading>
                    <button class="main-btn primary-btn btn-sm border-0" disabled>
                        Loading...
                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true">
                        </span>
                    </button>
                </div>
                <div wire:loading.remove>
                    <button wire:click="store" class="btn btn-primary border-0">
                        Save
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
