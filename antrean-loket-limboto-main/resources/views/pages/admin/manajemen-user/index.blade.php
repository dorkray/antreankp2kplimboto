@extends('layouts.admin')
@section('header-title', 'Manajemen User')
@section('header-subtitle', 'Dashboard untuk manajemen user sekaligus permission')
@section('menu-manajemen-user-active','active')
@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item active" aria-current="page">
        Manajemen User
        </li>
    </ol>
@endsection
@section('content')
  @livewire('admin.manajemen-user.index', [], key(time()))
@endsection