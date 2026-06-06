<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Facility;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Achievement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class WebController extends Controller
{
    /**
     * Tampilkan halaman Beranda (Homepage).
     */
    public function index()
    {
        // Data Statistik
        $stats = [
            'students' => Student::count() ?? 750,
            'teachers' => Teacher::count() ?? 45,
            'achievements' => Achievement::count() ?? 120,
            'facilities' => Facility::count() ?? 25,
        ];

        // 3 Berita/Pengumuman Terbaru
        $latestNews = Post::with(['category', 'author'])
            ->published()
            ->latest('published_at')
            ->take(3)
            ->get();

        // 4 Fasilitas Unggulan untuk Bento Grid
        $facilities = Facility::latest()
            ->take(4)
            ->get();

        return view('public.home', compact('stats', 'latestNews', 'facilities'));
    }

    /**
     * Tampilkan halaman Profil Sekolah.
     */
    public function profile()
    {
        $stats = [
            'students' => Student::count(),
            'teachers' => Teacher::count(),
        ];
        return view('public.profile.index', compact('stats'));
    }

    public function teachers()
    {
        $teachers = Teacher::with('user')->get();
        return view('public.profile.teachers', compact('teachers'));
    }

    public function extracurriculars()
    {
        $extracurriculars = \App\Models\Extracurricular::all();
        return view('public.profile.extracurriculars', compact('extracurriculars'));
    }

    public function newsIndex()
    {
        $news = Post::with(['category', 'author'])->published()->latest('published_at')->paginate(9);
        return view('public.news.index', compact('news'));
    }

    public function newsShow($slug)
    {
        $post = Post::with(['category', 'author'])->where('slug', $slug)->firstOrFail();
        $post->incrementViewCount();
        $relatedPosts = Post::where('category_id', $post->category_id)->where('id', '!=', $post->id)->published()->take(3)->get();
        return view('public.news.show', compact('post', 'relatedPosts'));
    }

    public function achievements()
    {
        $achievements = Achievement::latest()->get();
        return view('public.achievements', compact('achievements'));
    }

    public function facilities()
    {
        $facilities = Facility::all();
        return view('public.facilities', compact('facilities'));
    }

    public function galleryIndex()
    {
        $galleries = \App\Models\Gallery::with('images')->latest()->get();
        return view('public.gallery.index', compact('galleries'));
    }

    public function galleryShow($slug)
    {
        $gallery = \App\Models\Gallery::with('images')->where('slug', $slug)->firstOrFail();
        return view('public.gallery.show', compact('gallery'));
    }

    public function agenda()
    {
        $agendas = \App\Models\Agenda::latest()->get();
        return view('public.agenda', compact('agendas'));
    }

    public function download()
    {
        $downloads = \App\Models\Download::latest()->get();
        return view('public.download', compact('downloads'));
    }

    public function alumni()
    {
        return view('public.alumni');
    }

    public function ppdbIndex()
    {
        return view('public.ppdb.index');
    }

    public function ppdbRegister()
    {
        return view('public.ppdb.register');
    }

    public function ppdbStatus()
    {
        return view('public.ppdb.status');
    }

    /**
     * AJAX Login Handler untuk Web Frontend
     */
    public function ajaxLogin(Request $request)
    {
        // Check if NISN or Email login
        if ($request->has('nisn')) {
            $request->validate([
                'nisn' => 'required|string',
                'password' => 'required|string',
            ]);

            $student = Student::where('nisn', $request->nisn)->first();
            if (!$student) {
                return response()->json(['message' => 'NISN tidak terdaftar.', 'errors' => ['nisn' => ['NISN belum terdaftar di sistem.']]], 422);
            }

            $user = $student->user;
        } else {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|string',
            ]);

            $user = User::where('email', $request->email)->first();
            if (!$user) {
                return response()->json(['message' => 'Email tidak terdaftar.', 'errors' => ['email' => ['Alamat email belum terdaftar di sistem.']]], 422);
            }
        }

        if (!$user || !Hash::check($request->password, $user->password)) {
            $field = $request->has('nisn') ? 'nisn' : 'email';
            return response()->json(['message' => 'Kredensial tidak valid.', 'errors' => [$field => ['Password yang Anda masukkan salah.']]], 422);
        }

        if (!$user->is_active) {
            return response()->json(['message' => 'Akun Anda dinonaktifkan. Hubungi administrator.'], 403);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return response()->json([
            'message' => 'Login berhasil',
            'redirect' => '/dashboard'
        ]);
    }

    /**
     * Web Logout Handler
     */
    public function webLogout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
