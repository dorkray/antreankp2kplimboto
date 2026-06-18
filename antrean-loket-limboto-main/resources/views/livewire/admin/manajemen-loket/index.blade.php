<div>
    <div class="card">
        <div class="card-header">List Loket <div class="float-end"><button class="btn btn-success" wire:click="createLoket" ><i class="bi bi-clipboard-plus"></i> Create Loket</button></div></div>
        <div class="card-body">
          <table class="table table-striped" id="table1">
            <thead>
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
                @foreach ($lokets as $loket)
                <tr>
                  <td>{{$loop->iteration}}</td>
                  <td>{{$loket['nama_loket']}}</td>
                  <td>
                    <button class="text-info border-0" wire:target="updateLoket({{ $loket['id'] }})"
                        wire:loading.attr="disabled" wire:click="updateLoket({{ $loket['id'] }})">
                        <div wire:target="updateLoket({{ $loket['id'] }})" wire:loading>
                            <span class="spinner-border spinner-border-sm" role="status"
                                aria-hidden="true">
                            </span>
                        </div>
                        <div wire:target="updateLoket({{ $loket['id'] }})" wire:loading.remove>
                            <i class="bi bi-box-arrow-in-down-left"></i>
                        </div>
                    </button>
                    <button class="text-danger border-0"
                        wire:target="confirmDeleteLoket({{ $loket['id'] }})"
                        wire:loading.attr="disabled"
                        wire:click="confirmDeleteLoket({{ $loket['id'] }})">
                        <div wire:target="confirmDeleteLoket({{ $loket['id'] }})" wire:loading>
                            <span class="spinner-border spinner-border-sm" role="status"
                                aria-hidden="true">
                            </span>
                        </div>
                        <div wire:target="confirmDeleteLoket({{ $loket['id'] }})"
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
          aria-hidden="true">
          <div class="modal-dialog modal-lg">
              <div class="modal-content">
                  <div class="modal-header">
                      <h5 class="modal-title" id="exampleModalLabel">
                          @if ($model == 'loket' && $action == 'create')
                              Create Loket
                          @elseif ($model == 'loket' && $action == 'update')
                                  Edit Loket
                          @endif
                      </h5>
                      <button type="button" class="btn-close" wire:click="dismissShowModal" aria-label="Close"
                          style="color: white;"></button>
                  </div>
                  <div class="modal-body">
                      @if ($model == 'loket' && ($action == 'update' || $action == 'create'))
                          @livewire('admin.manajemen-loket.modal-update', [], key(time() . 'show-update-modal'))
                      @endif
                  </div>
              </div>
          </div>
      </div>
      <!-- End:Modal -->
</div>
