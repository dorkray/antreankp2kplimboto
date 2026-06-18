<div>
    <div class="card">
        <div class="card-header">List User <div class="float-end"><button class="btn btn-success" wire:click="createUser"><i
                        class="bi bi-clipboard-plus"></i> Create user</button></div>
        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Avatar</th>
                        <th>Username</th>
                        <th>Name</th>
                        <th>Alamat</th>
                        <th>No Telp</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if ($user['avatar'])
                                    <img src="{{ asset('storage/' . $user['avatar']) }}"
                                        width="70px">
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>{{ $user['username'] }}</td>
                            <td>{{ $user['name'] }}</td>
                            <td>{{ $user['alamat'] }}</td>
                            <td>{{ $user['no_telpon'] }}</td>
                            <td>
                                <button class="text-info border-0" wire:target="updateUser({{ $user['id'] }})"
                                    wire:loading.attr="disabled" wire:click="updateUser({{ $user['id'] }})">
                                    <div wire:target="updateUser({{ $user['id'] }})" wire:loading>
                                        <span class="spinner-border spinner-border-sm" role="status"
                                            aria-hidden="true">
                                        </span>
                                    </div>
                                    <div wire:target="updateUser({{ $user['id'] }})" wire:loading.remove>
                                        <i class="bi bi-box-arrow-in-down-left"></i>
                                    </div>
                                </button>
                                @if(\Illuminate\Support\Facades\Auth::user()->id != $user['id'])
                                    <button class="text-danger border-0"
                                            wire:target="confirmDeleteUser({{ $user['id'] }})" wire:loading.attr="disabled"
                                            wire:click="confirmDeleteUser({{ $user['id'] }})">
                                        <div wire:target="confirmDeleteUser({{ $user['id'] }})" wire:loading>
                                        <span class="spinner-border spinner-border-sm" role="status"
                                              aria-hidden="true">
                                        </span>
                                        </div>
                                        <div wire:target="confirmDeleteUser({{ $user['id'] }})" wire:loading.remove>
                                        </div>
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @endif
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
                        @if ($model == 'user' && $action == 'create')
                            Create User
                        @elseif ($model == 'user' && $action == 'update')
                            Edit User
                        @endif
                    </h5>
                    <button type="button" class="btn-close" wire:click="dismissShowModal" aria-label="Close"
                        style="color: white;"></button>
                </div>
                <div class="modal-body">
                    @if ($model == 'user' && ($action == 'update' || $action == 'create'))
                        @livewire('admin.manajemen-user.modal-update', [], key(time() . 'show-update-modal'))
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- End:Modal -->
</div>
