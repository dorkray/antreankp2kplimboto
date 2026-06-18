<div>
    <div class="row">
        {{-- <div class="input-style-1">
            <label for="type">Tipe</label>
            <select wire:model="type"
                class="form-control {{$errors->first('type') ? "is-invalid" : "" }}">
                <option value="">-- Select Type --</option>
                <option value="url">Url</option>
                <option value="video">Video</option>
            </select>
            @error('type')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div> --}}
        {{-- @if ($type == 'url')
            <div class="input-style-1">
                <label for="url">Link</label>
                <input type="text" class="form-control {{$errors->first('url') ? "is-invalid" : "" }}" wire:model="url">
                @error('url')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>
        @elseif($type == 'video')
        @endif --}}
        <div class="input-style-1">
            <div x-data="{isUploading: false, progress: 0}"
                x-on:livewire-upload-start="isUploading = true"
                x-on:livewire-upload-finish="isUploading = false"
                x-on:livewire-upload-error="isUploading = false"
                x-on:livewire-upload-progress="progress = $event.detail.progress"
            >
                <label for="file">File Video</label>
                <input id="file" wire:model="file" type="file" class="form-control {{$errors->first('file') ? "is-invalid" : "" }}" aria-describedby="file">
                @error('file')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
                <div x-show="isUploading" class="progress">
                  <div class="progress-bar progress-bar-striped" role="progressbar" x-bind:style="`width: ${progress}%`" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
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