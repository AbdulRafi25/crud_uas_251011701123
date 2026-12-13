@extends('layouts.admin')

@section('title', 'Edit Data Rekam Medis')
@section('heading', 'Edit Data Rekam Medis')
@section('description', 'Perbarui informasi pasien ' . $rekamMedis->id_pasien . ' lalu simpan perubahan.')

@section('content')
    <div class="mr-panel mr-accent-purple p-4">
        <form method="POST" action="{{ route('admin.rekam-medis.update', $rekamMedis) }}" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            @include('admin.rekam_medis._form')
        </form>
    </div>
@endsection
