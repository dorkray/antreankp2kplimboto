@extends('layouts.admin')
@section('header-title', 'Manajemen Loket')
@section('header-subtitle', 'Dashboard untuk manajemen loket')
@section('menu-manajemen-loket-active','active')
@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item active" aria-current="page">
        Manajemen Loket
        </li>
    </ol>
@endsection
@section('content')
  @livewire('admin.manajemen-loket.index', [], key(time()))
@endsection