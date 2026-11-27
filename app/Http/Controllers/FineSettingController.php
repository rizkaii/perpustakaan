<?php

namespace App\Http\Controllers;

use App\Models\FineSetting;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Cache;

class FineSettingController extends Controller
{
    public function index(): View
    {
        $settings = FineSetting::orderBy('id')->get()->keyBy('key');
        return view('fine_settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'denda_per_hari'    => 'required|integer|min:0',
            'max_hari_pinjam'   => 'required|integer|min:1|max:365',
            'max_buku_dipinjam' => 'required|integer|min:1|max:20',
            'denda_maksimal'    => 'required|integer|min:0',
            'grace_period'      => 'required|integer|min:0|max:30',
        ]);

        foreach ($validated as $key => $value) {
            FineSetting::set($key, $value);
        }

        // Clear all fine setting caches
        foreach (array_keys($validated) as $key) {
            Cache::forget("fine_setting_{$key}");
        }

        return back()->with('success', 'Pengaturan denda berhasil disimpan.');
    }
}
