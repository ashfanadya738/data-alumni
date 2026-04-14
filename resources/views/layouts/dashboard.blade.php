@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h2 class="text-xl font-bold mb-4">Dashboard</h2>

    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded shadow">Sekolah</div>
        <div class="bg-white p-4 rounded shadow">Pengguna</div>
        <div class="bg-white p-4 rounded shadow">Alumni</div>
    </div>
@endsection
