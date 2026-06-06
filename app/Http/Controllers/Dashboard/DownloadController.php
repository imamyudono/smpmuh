<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Download;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DownloadController extends Controller
{
    public function index()
    {
        $downloads = Download::orderBy('created_at', 'desc')->paginate(10);
        return view('dashboard.cms.downloads.index', compact('downloads'));
    }

    public function create()
    {
        return view('dashboard.cms.downloads.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file|max:10240', // 10MB max
            'category' => 'nullable|string',
            'is_public' => 'boolean',
        ]);

        $file = $request->file('file');
        $filePath = $file->store('downloads', 'public');
        $fileSize = $file->getSize();
        $fileType = $file->getClientOriginalExtension();

        Download::create([
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $filePath,
            'file_type' => $fileType,
            'file_size' => $fileSize,
            'category' => $request->category ?? 'document',
            'is_public' => $request->has('is_public'),
            'uploaded_by' => Auth::id(),
        ]);

        return redirect()->route('dashboard.cms.downloads.index')->with('success', 'Berkas berhasil diunggah.');
    }

    public function edit(Download $download)
    {
        return view('dashboard.cms.downloads.form', compact('download'));
    }

    public function update(Request $request, Download $download)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|max:10240',
            'category' => 'nullable|string',
            'is_public' => 'boolean',
        ]);

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($download->file_path);
            $file = $request->file('file');
            $download->file_path = $file->store('downloads', 'public');
            $download->file_size = $file->getSize();
            $download->file_type = $file->getClientOriginalExtension();
        }

        $download->update([
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category ?? 'document',
            'is_public' => $request->has('is_public'),
        ]);

        return redirect()->route('dashboard.cms.downloads.index')->with('success', 'Berkas berhasil diperbarui.');
    }

    public function destroy(Download $download)
    {
        Storage::disk('public')->delete($download->file_path);
        $download->delete();

        return redirect()->route('dashboard.cms.downloads.index')->with('success', 'Berkas berhasil dihapus.');
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
