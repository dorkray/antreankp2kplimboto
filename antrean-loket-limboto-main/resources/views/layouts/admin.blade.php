<!DOCTYPE html>
<html lang="en">

@include('includes.admin.header')

<body>
    <div id="app">
        @include('includes.admin.sidebar')
        <div id="main" class="layout-navbar">
            <header class="mb-3">
                <nav class="navbar navbar-expand navbar-light navbar-top">
                    <div class="container-fluid">
                        <a href="#" class="burger-btn d-block">
                            <i class="bi bi-justify fs-3"></i>
                        </a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        @if (Auth::check())
                            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                <ul class="navbar-nav ms-auto mb-lg-0">
                                </ul>
                                <div class="dropdown">
                                    <a href="#" data-bs-toggle="dropdown" aria-expanded="false">
                                        <div class="user-menu d-flex">
                                            <div class="user-name text-end me-3">
                                                <h6 class="mb-0 text-gray-600">{{ Auth::user()->name }}</h6>
                                                <p class="mb-0 text-sm text-gray-600">
                                                    {{ Auth::user()->userRoles[0]->hasRole->nama_role }}</p>
                                            </div>
                                            <div class="user-img d-flex align-items-center">
                                                @if (Auth::user()->avatar == null)
                                                    <div class="avatar avatar-md">
                                                        <img src="{{ asset('mazer/assets/images/faces/1.jpg') }}"
                                                            alt="">
                                                    </div>
                                                    <span class="avatar-status bg-success"></span>
                                                @else
                                                    <div class="avatar avatar-md">
                                                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" />
                                                    </div>
                                                    <span class="avatar-status bg-success"></span>
                                                @endif
                                            </div>
                                        </div>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton"
                                        style="min-width: 11rem">
                                        <li>
                                            <h6 class="dropdown-header">Halo,
                                                {{ Str::limit(Auth::user()->name, 15, '...') }}</h6>
                                        </li>
                                        <hr>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('signout') }}"><i
                                                    class="icon-mid bi bi-box-arrow-left me-2"></i>
                                                Logout</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        @endif
                    </div>
                </nav>

            </header>
            <div id="main-content">
                <div class="page-heading">
                    <div class="page-title">
                        <div class="row">
                            <div class="col-12 col-md-6 order-md-1 order-last">
                                <h3>@yield('header-title')</h3>
                                <p class="text-subtitle text-muted">
                                    @yield('header-subtitle')
                                </p>
                            </div>
                            <div class="col-12 col-md-6 order-md-2 order-first">
                                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                    @yield('breadcrumb')
                                </nav>
                            </div>
                        </div>
                    </div>
                    <section class="section">
                        @yield('content')
                    </section>
                </div>

                @include('includes.admin.footer')
            </div>
        </div>
    </div>
    <script src="{{ asset('mazer/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('mazer/assets/js/bootstrap.js') }}"></script>
    <script src="{{ asset('mazer/assets/js/app.js') }}"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('admin-script')
    <script>
        window.addEventListener('closeUpdateModal', event => {
            $("#modalUpdateForm").modal('hide');
        })

        window.addEventListener('openUpdateModal', event => {
            $("#modalUpdateForm").modal('show');
        })

        window.addEventListener('closeUploadModal', event => {
            $("#modalUploadForm").modal('hide');
        })

        window.addEventListener('openUploadModal', event => {
            $("#modalUploadForm").modal('show');
        })

        window.addEventListener('closeUploadModalPembayaran', event => {
            $("#modalUploadPembayaranForm").modal('hide');
        })

        window.addEventListener('openUploadModalPembayaran', event => {
            $("#modalUploadPembayaranForm").modal('show');
        })

        window.addEventListener('openShowModal', event => {
            $("#modalShowForm").modal('show');
        })

        window.addEventListener('closeShowModal', event => {
            $("#modalShowForm").modal('hide');
        })
        window.addEventListener('closeShowModalId', event => {
            $("#modalShowForm" + event.detail.id).modal('hide');
        })
    </script>
    @livewireScripts

    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <x-livewire-alert::scripts />
</body>

</html>
