<div>
    <div class="row">
        {{-- Form Avatar --}}
        <div class="input-style-1">
            <label for="avatar">Avatar image</label>
            <input id="avatar" name="avatar" type="file"
                class="form-control {{ $errors->first('avatar') ? 'is-invalid' : '' }}" wire:model="avatar">
            @error('avatar')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="input-style-1">
            <label for="username">Username</label>
            <input type="text" class="form-control {{ $errors->first('username') ? 'is-invalid' : '' }}"
                wire:model="username">
            @error('username')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="input-style-1">
            <label for="name">Name</label>
            <input type="text" class="form-control {{ $errors->first('name') ? 'is-invalid' : '' }}"
                wire:model="name">
            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="input-style-1">
            <label for="alamat">Alamat</label>
            <input type="text" class="form-control {{ $errors->first('alamat') ? 'is-invalid' : '' }}"
                wire:model="alamat">
            @error('alamat')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="input-style-1">
            <label for="no_telpon">No Telpon</label>
            <input type="number" class="form-control {{ $errors->first('no_telpon') ? 'is-invalid' : '' }}"
                wire:model="no_telpon">
            @error('no_telpon')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        @if ($roles)
            <div class="input-style-1">
                <label for="role_terpilih">Role</label>
                <select wire:model="role_terpilih"
                    class="form-control {{ $errors->first('role_terpilih') ? 'is-invalid' : '' }}">
                    <option value="">-- Select Role --</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}">{{ __($role->nama_role) }}</option>
                    @endforeach
                </select>
                @error('role_terpilih')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        @endif
        @if ($lokets)
            <div class="input-style-1">
                <label for="loket_terpilih">Loket</label>
                <select wire:model="loket_terpilih"
                    class="form-control {{ $errors->first('loket_terpilih') ? 'is-invalid' : '' }}">
                    <option value="">-- Select Loket --</option>
                    @foreach ($lokets as $loket)
                        <option value="{{ $loket->id }}">{{ __($loket->nama_loket) }}</option>
                    @endforeach
                </select>
                @error('loket_terpilih')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        @endif
        <div class="input-style-1">
            <label for="password">Password <span class="text-gray">
                    @if ($user)
                        (Kosongi jika tidak ingin mengganti)
                    @endif
                </span></label>
            <input type="password" class="form-control {{ $errors->first('password') ? 'is-invalid' : '' }}"
                wire:model="password" autocomplete="off">
            @error('password')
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
