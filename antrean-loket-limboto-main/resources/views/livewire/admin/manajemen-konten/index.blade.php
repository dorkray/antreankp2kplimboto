<div>
    <div class="card">
        <div class="card-header">List Konten <div class="float-end"><button class="btn btn-success" wire:click="createKonten" ><i class="bi bi-clipboard-plus"></i> Create Konten</button></div></div>
        <div class="card-body">
          <table class="table table-striped" id="table1">
            <thead>
              <tr>
                <th>#</th>
                <th>File</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
                @foreach ($kontens as $konten)
                <tr>
                  <td>{{$loop->iteration}}</td>
                  <td> 
                        <a href="{{Storage::url($konten['file_video'])}}">
                            {{$konten['file_video']}}
                        </a>
                  </td>
                  <td>
                    <button class="text-info border-0" wire:target="updateKonten({{ $konten['id'] }})"
                        wire:loading.attr="disabled" wire:click="updateKonten({{ $konten['id'] }})">
                        <div wire:target="updateKonten({{ $konten['id'] }})" wire:loading>
                            <span class="spinner-border spinner-border-sm" role="status"
                                aria-hidden="true">
                            </span>
                        </div>
                        <div wire:target="updateKonten({{ $konten['id'] }})" wire:loading.remove>
                            <i class="bi bi-box-arrow-in-down-left"></i>
                        </div>
                    </button>
                    <button class="text-danger border-0"
                        wire:target="confirmDeleteKonten({{ $konten['id'] }})"
                        wire:loading.attr="disabled"
                        wire:click="confirmDeleteKonten({{ $konten['id'] }})">
                        <div wire:target="confirmDeleteKonten({{ $konten['id'] }})" wire:loading>
                            <span class="spinner-border spinner-border-sm" role="status"
                                aria-hidden="true">
                            </span>
                        </div>
                        <div wire:target="confirmDeleteKonten({{ $konten['id'] }})"
                            wire:loading.remove>
                        </div>
                        <i class="bi bi-trash"></i>
                    </button>
                  </td>
                </tr>
                @endforeach
            </tbody>
          </table>
        </div>
      </div>
      <!-- Modal -->
      <div wire:ignore.self class="modal fade" id="modalShowForm" tabindex="-1" aria-labelledby="#showModalLabel"
          aria-hidden="true" data-bs-backdrop="static">
          <div class="modal-dialog modal-lg">
              <div class="modal-content">
                  <div class="modal-header">
                      <h5 class="modal-title" id="exampleModalLabel">
                            @if ($model == 'konten' && $action == 'create')
                                    Create Konten
                            @elseif ($model == 'konten' && $action == 'update')
                                    Edit Konten
                            @endif
                      </h5>
                      <button type="button" class="btn-close" wire:click="dismissShowModal" aria-label="Close"
                          style="color: white;"></button>
                  </div>
                  <div class="modal-body">
                      @if ($model == 'konten' && ($action == 'update' || $action == 'create'))
                          @livewire('admin.manajemen-konten.modal-update', [], key(time() . 'show-update-modal'))
                      @endif
                  </div>
              </div>
          </div>
      </div>
      <!-- End:Modal -->
</div>
@push('admin-script')
    <script defer src="{{ asset('vendor/alpine/alpine.min.js') }}"></script>
@endpush