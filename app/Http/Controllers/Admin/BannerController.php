<?php

/**
 * Tujuan file: Resource Controller manajemen banner promosi beranda oleh Admin.
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBannerRequest;
use App\Http\Requests\Admin\UpdateBannerRequest;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BannerController extends Controller
{
    /**
     * Menampilkan daftar banner promosi beranda.
     */
    public function index(): View
    {
        $banners = Banner::orderBy('sort_order')->paginate(15);

        return view('admin.banners.index', compact('banners'));
    }

    /**
     * Menampilkan form tambah banner baru.
     */
    public function create(): View
    {
        return view('admin.banners.create');
    }

    /**
     * Menyimpan banner promosi baru beserta unggahan gambarnya.
     */
    public function store(StoreBannerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image_path'] = $request->file('image')->store('banners', 'public');
        $data['is_active'] = $request->boolean('is_active', true);
        unset($data['image']);

        Banner::create($data);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail satu banner.
     */
    public function show(Banner $banner): View
    {
        return view('admin.banners.show', compact('banner'));
    }

    /**
     * Menampilkan form ubah banner.
     */
    public function edit(Banner $banner): View
    {
        return view('admin.banners.edit', compact('banner'));
    }

    /**
     * Memperbarui data banner dan mengganti gambar jika diunggah ulang.
     */
    public function update(UpdateBannerRequest $request, Banner $banner): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            if ($banner->image_path) {
                Storage::disk('public')->delete($banner->image_path);
            }
            $data['image_path'] = $request->file('image')->store('banners', 'public');
        }
        unset($data['image']);

        $banner->update($data);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner berhasil diperbarui.');
    }

    /**
     * Menghapus banner beserta file gambar terkait.
     */
    public function destroy(Banner $banner): RedirectResponse
    {
        if ($banner->image_path) {
            Storage::disk('public')->delete($banner->image_path);
        }
        $banner->delete();

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner berhasil dihapus.');
    }
}
