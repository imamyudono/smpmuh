@extends('layouts.public')

@section('title', 'Alumni Tracer Study')

@section('content')
<section class="pt-32 pb-32 bg-gray-50 dark:bg-navy min-h-screen flex items-center justify-center">
    <div class="max-w-3xl w-full mx-auto px-4 sm:px-6 lg:px-8 text-center" x-data x-animate="'animate-fade-up'">
        <div class="card p-8">
            <span class="badge badge-primary mb-4">Tracer Study</span>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Formulir Data Alumni</h1>
            <p class="text-gray-600 dark:text-gray-400 mb-8">Mari pererat silaturahmi. Daftarkan diri Anda ke dalam database alumni SMP 1 Muhammadiyah Majalaya.</p>
            
            <form action="#" method="POST" class="space-y-6 text-left">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Lengkap</label>
                        <input type="text" class="w-full px-4 py-2 bg-gray-50 dark:bg-gray-800 border-gray-200 dark:border-gray-700 rounded-md outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tahun Lulus</label>
                        <select class="w-full px-4 py-2 bg-gray-50 dark:bg-gray-800 border-gray-200 dark:border-gray-700 rounded-md outline-none focus:ring-2 focus:ring-primary-500">
                            <option value="">Pilih Tahun</option>
                            <option value="2025">2025</option>
                            <option value="2024">2024</option>
                            <option value="2023">2023</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pekerjaan Saat Ini / Instansi Lanjutan</label>
                        <input type="text" class="w-full px-4 py-2 bg-gray-50 dark:bg-gray-800 border-gray-200 dark:border-gray-700 rounded-md outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-full py-3">Simpan Data Alumni</button>
            </form>
        </div>
    </div>
</section>
@endsection
