@extends('layouts.admin')
@section('title','Data Pendaftar')

@section('content')
<h1 class="text-xl font-bold mb-4">Data Pendaftar</h1>

<table class="w-full bg-white shadow rounded">
<tr>
    <th class="p-2">Nama</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
<tr>
    <td class="p-2">Ahmad</td>
    <td>Pending</td>
    <td><a href="/admin/pendaftar/detail" class="text-blue-600">Detail</a></td>
</tr>
</table>
@endsection
