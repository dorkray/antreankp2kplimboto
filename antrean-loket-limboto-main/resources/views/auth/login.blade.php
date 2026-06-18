@extends('layouts.guest')

@section('content')
    <div class="auth-logo invisible"></div>
    <a href="{{route('login')}}" class=" d-flex justify-content-center mb-5">
        <img src="{{ asset('mazer/assets/images/logo/djp.png')}}" alt="">
    </a>
    <form  method="POST" action="{{ route('login.custom') }}">
        @csrf
    <div class="form-group position-relative has-icon-left mb-4">
        <input
        type="text" name="username" id="username"
        class="form-control form-control-xl"
        placeholder="Username"
        />
        @if ($errors->has('username'))
            <span class="text-danger">{{ $errors->first('username') }}</span>
        @endif
        <div class="form-control-icon">
        <i class="bi bi-person"></i>
        </div>
    </div>
    <div class="form-group position-relative has-icon-left mb-4">
        <input
        type="password" name="password" id="password"
        class="form-control form-control-xl"
        placeholder="Password"
        />
        @if ($errors->has('password'))
            <span class="text-danger">{{ $errors->first('password') }}</span>
        @endif
        <div class="form-control-icon">
        <i class="bi bi-shield-lock"></i>
        </div>
    </div>
    <div class="form-check form-check-lg d-flex align-items-end">
        <input
        class="form-check-input me-2"
        type="checkbox"
        value=""
        id="flexCheckDefault"
        />
        <label
        class="form-check-label text-gray-600"
        for="flexCheckDefault"
        >
        Keep me logged in
        </label>
    </div>
    <button class="btn btn-primary btn-block btn-lg shadow-lg mt-5">
        Login
    </button>
    </form>
@endsection
