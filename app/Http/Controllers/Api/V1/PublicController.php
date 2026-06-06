<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\{Post, Page, Agenda, Gallery, Achievement, Facility, Extracurricular, Setting, Download, Announcement, Teacher};
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    use ApiResponse;

    /** School settings/profile info */
    public function settings()
    {
        $settings = Setting::all()->groupBy('group')->map(fn($group) => $group->pluck('value', 'key'));
        return $this->success($settings);
    }

    /** Published posts with filtering */
    public function posts(Request $request)
    {
        $posts = Post::published()
            ->with(['category:id,name,slug', 'author:id,name'])
            ->when($request->category, fn($q, $cat) => $q->whereHas('category', fn($c) => $c->where('slug', $cat)))
            ->when($request->search, fn($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->paginate($request->per_page ?? 10);

        return $this->paginatedResponse($posts);
    }

    /** Single post by slug */
    public function postDetail(string $slug)
    {
        $post = Post::published()->where('slug', $slug)->with(['category', 'author:id,name'])->first();
        if (!$post) return $this->notFound('Berita tidak ditemukan');

        $post->incrementViewCount();
        return $this->success($post);
    }

    /** Published pages */
    public function pages()
    {
        return $this->success(Page::published()->select('id', 'title', 'slug', 'excerpt', 'sort_order')->orderBy('sort_order')->get());
    }

    /** Single page by slug */
    public function pageDetail(string $slug)
    {
        $page = Page::published()->where('slug', $slug)->first();
        if (!$page) return $this->notFound('Halaman tidak ditemukan');
        return $this->success($page);
    }

    /** Public agendas */
    public function agendas(Request $request)
    {
        $agendas = Agenda::public()
            ->when($request->type, fn($q, $type) => $q->where('type', $type))
            ->orderBy('start_date')
            ->paginate($request->per_page ?? 10);

        return $this->paginatedResponse($agendas);
    }

    /** Published galleries */
    public function galleries(Request $request)
    {
        $galleries = Gallery::published()
            ->withCount('images')
            ->when($request->category, fn($q, $cat) => $q->where('category', $cat))
            ->latest()
            ->paginate($request->per_page ?? 12);

        return $this->paginatedResponse($galleries);
    }

    /** Gallery detail with images */
    public function galleryDetail(string $slug)
    {
        $gallery = Gallery::published()->where('slug', $slug)->with('images')->first();
        if (!$gallery) return $this->notFound('Galeri tidak ditemukan');
        return $this->success($gallery);
    }

    /** Achievements */
    public function achievements(Request $request)
    {
        $data = Achievement::when($request->level, fn($q, $l) => $q->where('level', $l))
            ->when($request->category, fn($q, $c) => $q->where('category', $c))
            ->latest('date')
            ->paginate($request->per_page ?? 10);

        return $this->paginatedResponse($data);
    }

    /** Facilities */
    public function facilities()
    {
        return $this->success(Facility::all());
    }

    /** Extracurriculars */
    public function extracurriculars()
    {
        return $this->success(Extracurricular::where('is_active', true)->with('advisor:id,name')->get());
    }

    /** Teachers (public list) */
    public function teachers()
    {
        return $this->success(
            Teacher::with('user:id,name,avatar')->get()->map(fn($t) => [
                'id' => $t->id, 'name' => $t->user->name, 'avatar' => $t->user->avatar,
                'subject' => $t->subject_specialty, 'education' => $t->education_level,
            ])
        );
    }

    /** Public downloads */
    public function downloads()
    {
        return $this->success(Download::public()->latest()->get());
    }

    /** Active announcements */
    public function announcements()
    {
        return $this->success(Announcement::active()->orderByDesc('priority')->get());
    }

    /** Global search */
    public function search(Request $request)
    {
        $request->validate(['q' => 'required|string|min:2']);
        $q = $request->q;

        return $this->success([
            'posts' => Post::published()->where('title', 'like', "%{$q}%")->limit(5)->get(['id', 'title', 'slug']),
            'pages' => Page::published()->where('title', 'like', "%{$q}%")->limit(5)->get(['id', 'title', 'slug']),
            'teachers' => Teacher::whereHas('user', fn($query) => $query->where('name', 'like', "%{$q}%"))
                ->with('user:id,name')->limit(5)->get(),
            'downloads' => Download::public()->where('title', 'like', "%{$q}%")->limit(5)->get(['id', 'title', 'file_type']),
        ]);
    }
}
