<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    /**
     * Tampilkan form pengaturan website
     */
    public function index()
    {
        // Ambil semua setting dan kelompokkan berdasarkan key untuk memudahkan di view
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        // Misi disimpan sebagai JSON array, kita ubah kembali ke list string untuk textarea
        if (isset($settings['mission'])) {
            $missions = json_decode($settings['mission'], true);
            $settings['mission'] = is_array($missions) ? implode("\n", $missions) : $settings['mission'];
        }

        // Ambil info type untuk menentukan field mana yang image
        $settingTypes = Setting::all()->pluck('type', 'key')->toArray();

        return view('dashboard.settings.index', compact('settings', 'settingTypes'));
    }

    /**
     * Simpan pembaruan pengaturan
     */
    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method']);

        // Format misi dari textarea menjadi JSON array
        if (isset($data['mission'])) {
            $missions = array_filter(array_map('trim', explode("\n", $data['mission'])));
            $data['mission'] = json_encode(array_values($missions));
        }

        // Handle file uploads (images)
        $imageFields = ['school_logo', 'school_favicon', 'hero_image', 'cta_image', 'principal_photo'];

        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                $request->validate([
                    $field => 'image|mimes:jpg,jpeg,png,gif,webp,svg|max:5120',
                ]);

                // Delete old file if exists
                $oldValue = Setting::where('key', $field)->value('value');
                if ($oldValue && Storage::disk('public')->exists($oldValue)) {
                    Storage::disk('public')->delete($oldValue);
                }

                $path = $request->file($field)->store('settings', 'public');
                Setting::updateOrCreate(
                    ['key' => $field],
                    ['value' => $path, 'group' => $this->getGroupForKey($field), 'type' => 'image']
                );
            }

            // Remove from $data so we don't try to save the UploadedFile object as text
            unset($data[$field]);
        }

        // Handle remove image flags (only when explicitly set to '1')
        foreach ($imageFields as $field) {
            if ($request->input("remove_{$field}") === '1') {
                $oldValue = Setting::where('key', $field)->value('value');
                if ($oldValue && Storage::disk('public')->exists($oldValue)) {
                    Storage::disk('public')->delete($oldValue);
                }
                Setting::where('key', $field)->update(['value' => null]);
            }
            unset($data["remove_{$field}"]);
        }

        // Update all remaining text/textarea settings
        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => $this->getGroupForKey($key), 'type' => $this->getTypeForKey($key)]
            );
        }

        // Hapus cache agar view publik otomatis terupdate
        Cache::forget('global_settings');

        return redirect()->back()->with('success', 'Pengaturan website berhasil diperbarui!');
    }

    /**
     * Determine the group for a settings key
     */
    private function getGroupForKey(string $key): string
    {
        $map = [
            'hero_' => 'hero',
            'cta_' => 'cta',
            'social_' => 'social',
            'school_' => 'identity',
            'principal_' => 'identity',
            'facility_section' => 'content',
            'news_section' => 'content',
        ];

        foreach ($map as $prefix => $group) {
            if (str_starts_with($key, $prefix)) {
                return $group;
            }
        }

        // Lookup existing
        $existing = Setting::where('key', $key)->value('group');
        return $existing ?? 'general';
    }

    /**
     * Determine the type for a settings key
     */
    private function getTypeForKey(string $key): string
    {
        $existing = Setting::where('key', $key)->value('type');
        return $existing ?? 'text';
    }
}
