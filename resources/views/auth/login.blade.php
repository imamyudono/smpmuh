<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('dark') === 'true', loginMethod: 'email' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — SMP 1 Muhammadiyah Majalaya</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 dark:bg-navy font-sans text-gray-900 dark:text-white" x-cloak>

    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        {{-- Floating Toggle --}}
        <button @click="darkMode = !darkMode; localStorage.setItem('dark', darkMode)" class="absolute top-4 right-4 p-2 rounded-full bg-white dark:bg-gray-800 shadow-md text-gray-500 dark:text-gray-400 hover:text-primary-600 outline-none">
            <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
            <svg x-show="darkMode" class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.25a.75.75 0 01.75.75v2.25a.75.75 0 01-1.5 0V3a.75.75 0 01.75-.75zM7.5 12a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zm11.394-5.834a.75.75 0 00-1.06-1.06l-1.591 1.59a.75.75 0 101.06 1.061l1.591-1.59z"/></svg>
        </button>

        {{-- Logo & Heading --}}
        <div class="mb-8 text-center" x-data x-animate="'animate-fade-up'">
            <a href="/" class="inline-flex justify-center w-16 h-16 rounded-2xl bg-primary-600 shadow-xl shadow-primary-500/30 items-center mb-6">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </a>
            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">Selamat Datang Kembali</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-2 text-sm">Masuk ke Portal Akademik & Manajemen Sekolah</p>
        </div>

        {{-- Form Box --}}
        <div class="w-full sm:max-w-md bg-white dark:bg-gray-800 px-6 py-8 shadow-2xl sm:rounded-2xl border border-gray-100 dark:border-gray-700" x-data="loginHandler()" x-animate="'animate-fade-up'">
            
            {{-- Tabs --}}
            <div class="flex p-1 space-x-1 bg-gray-100 dark:bg-gray-900 rounded-xl mb-6">
                <button type="button" @click="loginMethod = 'email'" :class="loginMethod === 'email' ? 'bg-white dark:bg-gray-800 shadow text-gray-900 dark:text-white font-bold' : 'text-gray-500 hover:text-gray-700 dark:hover:text-gray-300'" class="w-full py-2.5 text-sm font-medium leading-5 rounded-lg transition-all focus:outline-none">Guru / Admin</button>
                <button type="button" @click="loginMethod = 'nisn'" :class="loginMethod === 'nisn' ? 'bg-white dark:bg-gray-800 shadow text-gray-900 dark:text-white font-bold' : 'text-gray-500 hover:text-gray-700 dark:hover:text-gray-300'" class="w-full py-2.5 text-sm font-medium leading-5 rounded-lg transition-all focus:outline-none">Login Siswa</button>
            </div>

            {{-- Global Error Message --}}
            <div x-show="errorMessage" style="display: none;" x-transition class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-600 dark:bg-red-900/20 dark:border-red-900/30 flex items-start gap-3">
                <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span class="text-sm font-medium" x-text="errorMessage"></span>
            </div>

            <form method="POST" action="/login" id="loginForm" @submit.prevent="submitForm">
                @csrf
                
                {{-- Email Login (Admin/Teacher) --}}
                <div x-show="loginMethod === 'email'" x-transition.opacity.duration.300ms>
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email Address</label>
                        <input id="email" type="email" name="email" placeholder="admin@sekolah.id" :class="errors.email ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 dark:border-gray-600 focus:border-primary-500 focus:ring-primary-500'" class="mt-1 block w-full px-4 py-3 rounded-xl border bg-gray-50 dark:bg-gray-900 dark:text-white shadow-sm focus:bg-white dark:focus:bg-gray-900 sm:text-sm transition-colors">
                        <p x-show="errors.email" x-text="errors.email ? errors.email[0] : ''" class="mt-1.5 text-sm text-red-500" style="display: none;"></p>
                    </div>
                </div>

                {{-- NISN Login (Student) --}}
                <div x-show="loginMethod === 'nisn'" style="display:none;" x-transition.opacity.duration.300ms>
                    <div class="mb-4">
                        <label for="nisn" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nomor Induk Siswa Nasional (NISN)</label>
                        <input id="nisn" type="text" name="nisn" placeholder="0012345678" :class="errors.nisn ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 dark:border-gray-600 focus:border-primary-500 focus:ring-primary-500'" class="mt-1 block w-full px-4 py-3 rounded-xl border bg-gray-50 dark:bg-gray-900 dark:text-white shadow-sm focus:bg-white dark:focus:bg-gray-900 sm:text-sm transition-colors">
                        <p x-show="errors.nisn" x-text="errors.nisn ? errors.nisn[0] : ''" class="mt-1.5 text-sm text-red-500" style="display: none;"></p>
                    </div>
                </div>

                {{-- Password Input --}}
                <div class="mb-6">
                    <div class="flex justify-between items-center mb-1">
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                        <a href="#" class="text-xs text-primary-600 hover:text-primary-500 tabindex='-1'">Lupa Password?</a>
                    </div>
                    <div class="relative" x-data="{ show: false }">
                        <input id="password" :type="show ? 'text' : 'password'" name="password" placeholder="••••••••" :class="errors.password ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 dark:border-gray-600 focus:border-primary-500 focus:ring-primary-500'" class="block w-full pl-4 pr-10 py-3 rounded-xl border bg-gray-50 dark:bg-gray-900 dark:text-white shadow-sm focus:bg-white dark:focus:bg-gray-900 sm:text-sm transition-colors">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 cursor-pointer" @click="show = !show">
                            <svg x-show="!show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="show" style="display: none;" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </div>
                    </div>
                    <p x-show="errors.password" x-text="errors.password ? errors.password[0] : ''" class="mt-1.5 text-sm text-red-500" style="display: none;"></p>
                </div>

                <div class="flex items-center mb-6">
                    <input id="remember" type="checkbox" name="remember" class="w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 rounded focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                    <label for="remember" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">Ingat Saya</label>
                </div>

                <button type="submit" :disabled="loading" class="w-full btn btn-primary py-3 rounded-xl justify-center font-bold text-base shadow-lg shadow-primary-500/30 disabled:opacity-70 flex items-center gap-2">
                    <svg x-show="loading" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span x-text="loading ? 'Memproses...' : 'Masuk ke Sistem'"></span>
                </button>
            </form>
            
            <p class="mt-8 text-center text-xs text-gray-500 dark:text-gray-400">
                &copy; {{ date('Y') }} SMP 1 Muhammadiyah Majalaya. All rights reserved.
            </p>
        </div>
    </div>

    {{-- Alpine Handler for Login Error Catching --}}
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('loginHandler', () => ({
                errors: {},
                errorMessage: '',
                loading: false,

                async submitForm(e) {
                    this.loading = true;
                    this.errors = {};
                    this.errorMessage = '';
                    
                    const form = e.target;
                    
                    // Build JSON payload dynamically based on active tab
                    const payload = {
                        password: form.password.value,
                        remember: form.remember.checked
                    };
                    
                    // Use Alpine's native scope inheritance to read loginMethod from the parent HTML x-data
                    if (this.loginMethod === 'email') {
                        payload.email = form.email.value;
                    } else {
                        payload.nisn = form.nisn.value;
                    }

                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify(payload)
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            if (response.status === 422) {
                                this.errors = data.errors || {};
                                this.errorMessage = data.message || 'Silakan periksa kembali input Anda.';
                            } else if (response.status === 401) {
                                this.errorMessage = data.message || 'Email/NISN atau password yang Anda masukkan salah.';
                            } else {
                                this.errorMessage = data.message || 'Terjadi kesalahan sistem yang tidak diketahui.';
                            }
                        } else {
                            if (data.token) localStorage.setItem('token', data.token);
                            window.location.href = data.redirect || '/dashboard';
                        }
                    } catch (error) {
                        this.errorMessage = 'Tidak dapat menghubungi server. Periksa koneksi internet Anda.';
                    } finally {
                        this.loading = false;
                    }
                }
            }));
        });
    </script>
</body>
</html>
