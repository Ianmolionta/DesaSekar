@extends('layouts.app')
@section('title','Form Pendaftaran')

@section('content')
<h1 class="text-xl font-bold mb-4">Form Pendaftaran</h1>

<form class="space-y-4">
    <input type="text" class="border p-2 w-full" placeholder="Nama Lengkap">
    <input type="text" class="border p-2 w-full" placeholder="NIK">
    <button class="bg-green-600 text-white px-4 py-2 rounded">Kirim</button>
</form>
@endsection
