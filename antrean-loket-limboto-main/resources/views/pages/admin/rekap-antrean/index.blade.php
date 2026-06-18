@extends('layouts.admin')
@section('header-title', 'Rekap Antrean')
@section('header-subtitle', 'Dashboard untuk rekap data antrean')
@section('menu-rekap-antrean-active','active')
@section('submenu-rekap-antrean-active','active')
@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item active" aria-current="page">
        Rekap Antrean
        </li>
    </ol>
@endsection
@section('content')
  @livewire('admin.rekap-antrean.index', [], key(time()))
@endsection
