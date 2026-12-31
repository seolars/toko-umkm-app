<?php

/**
 * Tujuan file: Service Layer untuk pendaftaran dan pembaruan profil toko UMKM beserta berkas logo/banner.
 */

namespace App\Services;

use App\Enums\StoreStatus;
use App\Models\City;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreService
{
    /**
     * Mendaftarkan toko baru atau memperbarui profil toko milik pengguna.
     *
     * @param array<string, mixed> $data
     * @return array{store: Store, message: string}
     */
    public function saveProfile(
        User $user,
        array $data,
        bool $isOpen = true,
        ?UploadedFile $logo = null,
        ?UploadedFile $banner = null,
    ): array {
        $city = City::findOrFail($data['city_id']);
        $data['city_name'] = $city->name;
        $data['is_open'] = $isOpen;

        $store = $user->store;

        if ($logo !== null) {
            if ($store?->logo_path) {
                Storage::disk('public')->delete($store->logo_path);
            }
            $data['logo_path'] = $logo->store('stores/logos', 'public');
        }

        if ($banner !== null) {
            if ($store?->banner_path) {
                Storage::disk('public')->delete($store->banner_path);
            }
            $data['banner_path'] = $banner->store('stores/banners', 'public');
        }

        unset($data['logo'], $data['banner']);

        if ($store === null) {
            $data['user_id'] = $user->id;
            $data['slug'] = Str::slug($data['name']) . '-' . Str::random(5);
            $data['status'] = StoreStatus::Pending;

            return [
                'store' => $user->store()->create($data),
                'message' => 'Toko berhasil didaftarkan dan menunggu verifikasi Admin.',
            ];
        }

        $store->update($data);

        return [
            'store' => $store->refresh(),
            'message' => 'Profil toko berhasil diperbarui.',
        ];
    }
}
