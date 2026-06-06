@extends('layouts.public')

@section('title', 'Cek Status PPDB')

@section('content')
<section class="pt-32 pb-32 bg-gray-50 dark:bg-navy min-h-screen flex items-center justify-center">
    <div class="max-w-lg w-full mx-auto px-4 sm:px-6 lg:px-8 text-center" x-data x-animate="'animate-fade-up'">
        <div class="card p-8">
            <span class="badge badge-primary mb-4">Tracking</span>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Cek Status Pendaftaran</h1>
            <p class="text-gray-600 dark:text-gray-400 mb-6">Masukkan Nomor Registrasi (contoh: REG-2026-001) untuk melihat status kelulusan Anda.</p>
            
            <form action="#" method="GET" class="space-y-4">
                <input type="text" name="reg" placeholder="Nomor Registrasi" class="w-full px-4 py-3 rounded-lg bg-gray-50 dark:bg-gray-800 border-gray-200 dark:border-gray-700 text-gray-900 dark:text-white rounded-md shadow-sm outline-none focus:ring-2 focus:ring-primary-500">
                <button type="submit" class="btn btn-primary w-full py-3">Cek Status Sekarang</button>
            </form>
        </div>
    </div>
</section>
@endsection
