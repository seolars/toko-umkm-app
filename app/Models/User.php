<?php

/**
 * Tujuan file: Model Eloquent untuk tabel users yang menyimpan akun pembeli umum,
 * pemilik toko UMKM, dan admin platform TokoKita.
 */

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'avatar_path',
        'role',
        'is_active',
        'email_verified_at',
    ];

    /**
     * Atribut yang disembunyikan saat serialisasi.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Konversi tipe atribut otomatis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'role' => UserRole::class,
        'is_active' => 'boolean',
        'email_verified_at' => 'datetime',
    ];

    /**
     * Relasi ke daftar alamat pengiriman pembeli.
     */
    public function addresses(): HasMany
    {
        return $this->hasMany(UserAddress::class);
    }

    /**
     * Relasi 1-to-1 ke toko UMKM yang dimiliki pengguna.
     */
    public function store(): HasOne
    {
        return $this->hasOne(Store::class);
    }

    /**
     * Relasi ke item keranjang belanja pengguna.
     */
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Relasi ke daftar produk favorit (wishlist) pengguna.
     */
    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * Relasi ke riwayat transaksi pembayaran pengguna.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Relasi ke pesanan milik pembeli.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Relasi ke ulasan produk yang ditulis pembeli.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    /**
     * Relasi ke pengajuan komplain milik pembeli.
     */
    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }

    /**
     * Mengecek apakah pengguna adalah Admin Platform.
     */
    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    /**
     * Mengecek apakah pengguna adalah Pemilik Toko UMKM.
     */
    public function isSeller(): bool
    {
        return $this->role === UserRole::Seller;
    }

    /**
     * Mengecek apakah pengguna adalah Pembeli Umum.
     */
    public function isBuyer(): bool
    {
        return $this->role === UserRole::Buyer;
    }
}
