@extends('layouts.admin')

@section('title', 'Tambah Data Rekam Medis')
@section('heading', 'Tambah Data Rekam Medis')
@section('description', 'Lengkapi seluruh kolom wajib bertanda *.')

@section('content')
    <div class="mr-panel mr-accent-green p-4">
        <form method="POST" action="{{ route('admin.rekam-medis.store') }}" enctype="multipart/form-data" novalidate>
            @csrf
            @include('admin.rekam_medis._form')
        </form>
    </div>
@endsection
