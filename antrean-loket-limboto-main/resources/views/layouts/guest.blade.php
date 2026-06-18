<!DOCTYPE html>
<html lang="en">
    @include('includes.guest.header')
  <body>
    <div id="auth">
      <div class="row h-100">
        <div class="col-lg-5 col-12">
            <div id="auth-left">
                @yield('content')
            </div>
        </div>
        <div class="col-lg-7 d-none d-lg-block">
          <div id="auth-right">
            <div class="d-flex justify-content-center align-middle h-100">
                <div class="d-flex align-items-center">
                    <span class="d-block p-2">
                        <h1 class="text-white text-center opacity-75" style="font-size: 72px"><b>Matoduwolo</b></h1>
                        <h1 class="text-white text-center opacity-75">Selamat Datang di</h1>
                        <h1 class="text-white text-center opacity-75" style="font-size: 72px"><b>KP2KP Limboto</b></h1>
                    </span>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    @livewireScripts
    @stack('guestscript')
  </body>
</html>
