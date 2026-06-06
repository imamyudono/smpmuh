<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\{Post, PostCategory, Page, Gallery, GalleryImage, Agenda, Announcement, MediaFile, Download, Notification as NotificationModel};
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmsController extends Controller
{
    use ApiResponse;

    // ─── Posts ───
    public function posts(Request $request)
    {
        $posts = Post::with(['category:id,name,slug', 'author:id,name'])
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->when($request->search, fn($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->latest()
            ->paginate($request->per_page ?? 15);

        return $this->paginatedResponse($posts);
    }

    public function storePost(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255', 'content' => 'required|string',
            'excerpt' => 'nullable|string', 'category_id' => 'nullable|exists:post_categories,id',
            'status' => 'in:draft,published', 'is_pinned' => 'boolean',
            'featured_image' => 'nullable|image|max:2048',
        ]);

        $data['author_id'] = $request->user()->id;
        $data['slug'] = Str::slug($data['title']);
        if ($data['status'] ?? null === 'published') $data['published_at'] = now();

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('posts', 'public');
        }

        return $this->created(Post::create($data));
    }

    public function updatePost(Request $request, Post $post)
    {
        $data = $request->validate([
            'title' => 'string|max:255', 'content' => 'string', 'excerpt' => 'nullable|string',
            'category_id' => 'nullable|exists:post_categories,id', 'status' => 'in:draft,published,archived',
            'is_pinned' => 'boolean', 'featured_image' => 'nullable|image|max:2048',
        ]);

        if (isset($data['status']) && $data['status'] === 'published' && !$post->published_at) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('posts', 'public');
        }

        $post->update($data);
        return $this->success($post);
    }

    public function destroyPost(Post $post)
    {
        $post->delete();
        return $this->success(null, 'Post dihapus');
    }

    // ─── Post Categories ───
    public function postCategories() { return $this->success(PostCategory::withCount('posts')->orderBy('sort_order')->get()); }

    public function storePostCategory(Request $request)
    {
        $data = $request->validate(['name' => 'required|string', 'description' => 'nullable|string', 'sort_order' => 'integer']);
        $data['slug'] = Str::slug($data['name']);
        return $this->created(PostCategory::create($data));
    }

    public function updatePostCategory(Request $request, PostCategory $postCategory)
    {
        $data = $request->validate(['name' => 'string', 'description' => 'nullable|string', 'sort_order' => 'integer']);
        if (isset($data['name'])) $data['slug'] = Str::slug($data['name']);
        $postCategory->update($data);
        return $this->success($postCategory);
    }

    public function destroyPostCategory(PostCategory $postCategory)
    {
        $postCategory->delete();
        return $this->success(null, 'Kategori dihapus');
    }

    // ─── Pages ───
    public function pages() { return $this->success(Page::with('author:id,name')->orderBy('sort_order')->get()); }

    public function storePage(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255', 'content' => 'required|string', 'excerpt' => 'nullable|string',
            'template' => 'in:default,full-width,sidebar', 'is_published' => 'boolean',
            'meta_title' => 'nullable|string', 'meta_description' => 'nullable|string',
        ]);
        $data['author_id'] = $request->user()->id;
        $data['slug'] = Str::slug($data['title']);
        if ($data['is_published'] ?? false) $data['published_at'] = now();

        return $this->created(Page::create($data));
    }

    public function updatePage(Request $request, Page $page)
    {
        $data = $request->validate([
            'title' => 'string', 'content' => 'string', 'excerpt' => 'nullable|string',
            'template' => 'in:default,full-width,sidebar', 'is_published' => 'boolean',
            'meta_title' => 'nullable|string', 'meta_description' => 'nullable|string', 'sort_order' => 'integer',
        ]);
        $page->update($data);
        return $this->success($page);
    }

    public function destroyPage(Page $page) { $page->delete(); return $this->success(null, 'Halaman dihapus'); }

    // ─── Galleries ───
    public function galleries() { return $this->success(Gallery::withCount('images')->latest()->get()); }

    public function storeGallery(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string', 'description' => 'nullable|string',
            'category' => 'nullable|string', 'event_date' => 'nullable|date', 'is_published' => 'boolean',
        ]);
        $data['slug'] = Str::slug($data['title']);
        $data['created_by'] = $request->user()->id;
        return $this->created(Gallery::create($data));
    }

    public function updateGallery(Request $request, Gallery $gallery)
    {
        $data = $request->validate([
            'title' => 'string', 'description' => 'nullable|string',
            'category' => 'nullable|string', 'event_date' => 'nullable|date', 'is_published' => 'boolean',
        ]);
        $gallery->update($data);
        return $this->success($gallery);
    }

    public function destroyGallery(Gallery $gallery) { $gallery->delete(); return $this->success(null, 'Galeri dihapus'); }

    public function uploadGalleryImage(Request $request, Gallery $gallery)
    {
        $request->validate(['image' => 'required|image|max:5120', 'caption' => 'nullable|string']);
        $path = $request->file('image')->store('galleries', 'public');
        $image = $gallery->images()->create(['image_path' => $path, 'caption' => $request->caption]);
        return $this->created($image);
    }

    public function destroyGalleryImage(Gallery $gallery, GalleryImage $image)
    {
        $image->delete();
        return $this->success(null, 'Foto dihapus');
    }

    // ─── Agendas ───
    public function agendas() { return $this->success(Agenda::latest('start_date')->get()); }

    public function storeAgenda(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string', 'description' => 'nullable|string',
            'location' => 'nullable|string', 'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'type' => 'in:event,meeting,holiday,exam', 'is_public' => 'boolean',
        ]);
        $data['created_by'] = $request->user()->id;
        return $this->created(Agenda::create($data));
    }

    public function updateAgenda(Request $request, Agenda $agenda)
    {
        $data = $request->validate([
            'title' => 'string', 'description' => 'nullable|string', 'location' => 'nullable|string',
            'start_date' => 'date', 'end_date' => 'nullable|date', 'type' => 'in:event,meeting,holiday,exam', 'is_public' => 'boolean',
        ]);
        $agenda->update($data);
        return $this->success($agenda);
    }

    public function destroyAgenda(Agenda $agenda) { $agenda->delete(); return $this->success(null, 'Agenda dihapus'); }

    // ─── Announcements ───
    public function announcements() { return $this->success(Announcement::latest()->get()); }

    public function storeAnnouncement(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string', 'content' => 'required|string',
            'type' => 'in:banner,popup,ticker', 'target_roles' => 'nullable|array',
            'start_date' => 'required|date', 'end_date' => 'required|date|after:start_date',
            'priority' => 'in:low,medium,high,urgent',
        ]);
        $data['created_by'] = $request->user()->id;
        return $this->created(Announcement::create($data));
    }

    public function updateAnnouncement(Request $request, Announcement $announcement)
    {
        $data = $request->validate([
            'title' => 'string', 'content' => 'string', 'type' => 'in:banner,popup,ticker',
            'target_roles' => 'nullable|array', 'start_date' => 'date', 'end_date' => 'date',
            'is_active' => 'boolean', 'priority' => 'in:low,medium,high,urgent',
        ]);
        $announcement->update($data);
        return $this->success($announcement);
    }

    public function destroyAnnouncement(Announcement $announcement) { $announcement->delete(); return $this->success(null, 'Pengumuman dihapus'); }

    // ─── Media Library ───
    public function media(Request $request)
    {
        $media = MediaFile::when($request->folder, fn($q, $f) => $q->where('folder', $f))
            ->latest()->paginate($request->per_page ?? 20);
        return $this->paginatedResponse($media);
    }

    public function uploadMedia(Request $request)
    {
        $request->validate(['file' => 'required|file|max:10240', 'folder' => 'nullable|string', 'alt_text' => 'nullable|string']);
        $file = $request->file('file');
        $path = $file->store('media/' . ($request->folder ?? 'general'), 'public');

        $media = MediaFile::create([
            'file_name' => $file->getClientOriginalName(), 'file_path' => $path,
            'file_type' => $file->getMimeType(), 'file_size' => $file->getSize(),
            'alt_text' => $request->alt_text, 'folder' => $request->folder ?? 'general',
            'uploaded_by' => $request->user()->id,
        ]);

        return $this->created($media);
    }

    public function destroyMedia(MediaFile $media) { $media->delete(); return $this->success(null, 'File dihapus'); }

    // ─── Notifications ───
    public function notifications(Request $request)
    {
        $notifs = NotificationModel::where('user_id', $request->user()->id)
            ->latest()->paginate($request->per_page ?? 20);
        return $this->paginatedResponse($notifs);
    }

    public function markRead(NotificationModel $notification) { $notification->markAsRead(); return $this->success(null, 'Dibaca'); }

    public function markAllRead(Request $request)
    {
        NotificationModel::where('user_id', $request->user()->id)->unread()->update(['is_read' => true, 'read_at' => now()]);
        return $this->success(null, 'Semua notifikasi ditandai dibaca');
    }
}
