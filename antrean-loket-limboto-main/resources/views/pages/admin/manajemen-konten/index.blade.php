@extends('layouts.admin')
@section('header-title', 'Manajemen Konten')
@section('header-subtitle', 'Dashboard untuk manajemen konten')
@section('menu-manajemen-konten-active','active')
@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item active" aria-current="page">
        Manajemen Konten
        </li>
    </ol>
@endsection
@section('content')
  @livewire('admin.manajemen-konten.index', [], key(time()))
@endsection
