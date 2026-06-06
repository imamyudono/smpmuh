@extends('layouts.dashboard')
@section('title', 'Bobot Penilaian')
@section('content')
<div class="space-y-8 pb-12" x-data x-animate="'animate-fade-up'">
    {{-- Header --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-amber-500 to-orange-600 p-8 text-white shadow-2xl shadow-amber-500/20">
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h1 class="text-3xl font-black tracking-tight">Pengaturan Bobot Nilai</h1>
                <p class="text-amber-50 mt-2 font-medium opacity-90">Tentukan persentase kontribusi setiap komponen terhadap nilai akhir siswa.</p>
            </div>
            <div class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md flex items-center justify-center border border-white/20">
                <svg class="w-10 h-10 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4v2m0-6V4"/></svg>
            </div>
        </div>
        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
    </div>

    @if($errors->any())
    <div class="bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 rounded-2xl p-6 shadow-sm flex gap-4">
        <svg class="w-6 h-6 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div>
            <h4 class="font-black text-red-800 dark:text-red-400">Terjadi Kesalahan</h4>
            <p class="text-sm text-red-700 dark:text-red-300">{{ $errors->first() }}</p>
        </div>
    </div>
    @endif

    <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-3xl p-6 border border-indigo-100 dark:border-indigo-800 flex gap-4">
        <div class="w-10 h-10 rounded-xl bg-indigo-100 dark:bg-indigo-900/40 flex items-center justify-center text-indigo-600 shrink-0">
             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <p class="text-sm text-indigo-800 dark:text-indigo-300 leading-relaxed font-medium">
            <strong>Instruksi:</strong> Pastikan total akumulasi bobot untuk setiap mata pelajaran berjumlah tepat <strong>100%</strong>. Perubahan yang Anda simpan di sini akan langsung mempengaruhi perhitungan Nilai Akhir di halaman penilaian.
        </p>
    </div>

    <form id="weightForm" action="{{ route('dashboard.grades.weights.store') }}" method="POST" class="space-y-8">
        @csrf
        <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 dark:bg-gray-900/50 border-b border-gray-100 dark:border-gray-700">
                            <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Mata Pelajaran</th>
                            <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Kehadiran (%)</th>
                            <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Harian (%)</th>
                            <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Tugas (%)</th>
                            <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">UTS (%)</th>
                            <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">UAS (%)</th>
                            <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach($subjects as $index => $sub)
                        @php $w = $weights->get($sub->id); @endphp
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="p-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-2xl bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 flex items-center justify-center font-black">
                                        {{ substr($sub->name, 0, 1) }}
                                    </div>
                                    <div class="font-black text-gray-900 dark:text-white">{{ $sub->name }}</div>
                                </div>
                                <input type="hidden" name="weights[{{ $index }}][subject_id]" value="{{ $sub->id }}">
                            </td>
                            <td class="p-6 text-center">
                                <input type="number" name="weights[{{ $index }}][attendance]" value="{{ old("weights.$index.attendance", $w->weight_attendance ?? 20) }}" class="w-16 px-2 py-3 rounded-2xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 text-center text-sm font-black focus:ring-4 focus:ring-amber-500/10 outline-none transition-all weight-input" data-group="{{ $index }}">
                            </td>
                            <td class="p-6 text-center">
                                <input type="number" name="weights[{{ $index }}][daily]" value="{{ old("weights.$index.daily", $w->weight_daily ?? 20) }}" class="w-16 px-2 py-3 rounded-2xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 text-center text-sm font-black focus:ring-4 focus:ring-amber-500/10 outline-none transition-all weight-input" data-group="{{ $index }}">
                            </td>
                            <td class="p-6 text-center">
                                <input type="number" name="weights[{{ $index }}][assignment]" value="{{ old("weights.$index.assignment", $w->weight_assignment ?? 20) }}" class="w-16 px-2 py-3 rounded-2xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 text-center text-sm font-black focus:ring-4 focus:ring-amber-500/10 outline-none transition-all weight-input" data-group="{{ $index }}">
                            </td>
                            <td class="p-6 text-center">
                                <input type="number" name="weights[{{ $index }}][uts]" value="{{ old("weights.$index.uts", $w->weight_uts ?? 20) }}" class="w-16 px-2 py-3 rounded-2xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 text-center text-sm font-black focus:ring-4 focus:ring-amber-500/10 outline-none transition-all weight-input" data-group="{{ $index }}">
                            </td>
                            <td class="p-6 text-center">
                                <input type="number" name="weights[{{ $index }}][uas]" value="{{ old("weights.$index.uas", $w->weight_uas ?? 20) }}" class="w-16 px-2 py-3 rounded-2xl border border-gray-100 dark:border-gray-700 dark:bg-gray-900 text-center text-sm font-black focus:ring-4 focus:ring-amber-500/10 outline-none transition-all weight-input" data-group="{{ $index }}">
                            </td>
                            <td class="p-6 text-center">
                                <div class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-gray-50 dark:bg-gray-900">
                                    <span class="text-sm font-black total-display" id="total-{{ $index }}">100</span>
                                    <span class="text-[10px] font-black text-gray-400 ml-1">%</span>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex justify-end p-8 bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-gray-700">
            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white font-black px-12 py-5 rounded-[2rem] transition-all shadow-2xl shadow-primary-500/40">
                Simpan Konfigurasi Bobot
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('.weight-input');
    const form = document.getElementById('weightForm');
    
    function calculateTotal(groupIndex) {
        const groupInputs = document.querySelectorAll(`.weight-input[data-group="${groupIndex}"]`);
        let total = 0;
        groupInputs.forEach(input => {
            total += parseInt(input.value) || 0;
        });
        
        const display = document.getElementById(`total-${groupIndex}`);
        const parent = display.parentElement;
        display.textContent = total;
        
        if (total !== 100) {
            display.classList.remove('text-emerald-500');
            display.classList.add('text-red-500');
            parent.classList.add('ring-2', 'ring-red-500/20');
        } else {
            display.classList.remove('text-red-500');
            display.classList.add('text-emerald-500');
            parent.classList.remove('ring-2', 'ring-red-500/20');
        }
        return total;
    }

    inputs.forEach(input => {
        const groupIndex = input.dataset.group;
        calculateTotal(groupIndex); 
        input.addEventListener('input', () => calculateTotal(groupIndex));
    });

    form.addEventListener('submit', function(e) {
        const totalDisplays = document.querySelectorAll('.total-display');
        let isValid = true;
        totalDisplays.forEach(display => { if (display.textContent !== '100') isValid = false; });
        if (!isValid) {
            e.preventDefault();
            alert('Perhatian: Total bobot untuk setiap mata pelajaran harus tepat 100%. Silakan periksa kembali angka yang berwarna MERAH.');
        }
    });
});
</script>
@endsection
