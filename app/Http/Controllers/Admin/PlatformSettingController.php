<?php

/**
 * Tujuan file: Controller manajemen pengaturan global platform oleh Admin.
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePlatformSettingRequest;
use App\Models\PlatformSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PlatformSettingController extends Controller
{
    /**
     * Menampilkan seluruh pengaturan global platform.
     */
    public function index(): View
    {
        $settings = PlatformSetting::orderBy('key')->get();

        return view('admin.platform-settings.index', compact('settings'));
    }

    /**
     * Menampilkan form ubah satu pengaturan platform.
     */
    public function edit(PlatformSetting $platformSetting): View
    {
        return view('admin.platform-settings.edit', compact('platformSetting'));
    }

    /**
     * Memperbarui nilai pengaturan platform.
     */
    public function update(UpdatePlatformSettingRequest $request, PlatformSetting $platformSetting): RedirectResponse
    {
        $platformSetting->update($request->validated());

        return redirect()
            ->route('admin.platform-settings.index')
            ->with('success', 'Pengaturan platform berhasil diperbarui.');
    }
}
