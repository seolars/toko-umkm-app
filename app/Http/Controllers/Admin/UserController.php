<?php

/**
 * Tujuan file: Controller manajemen akun pengguna oleh Admin.
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserStatusRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Menampilkan daftar pengguna platform beserta filter peran.
     */
    public function index(Request $request): View
    {
        $users = User::when($request->filled('role'), fn ($q) => $q->where('role', $request->string('role')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Menampilkan detail akun pengguna.
     */
    public function show(User $user): View
    {
        $user->load(['store', 'addresses'])->loadCount('orders');

        return view('admin.users.show', compact('user'));
    }

    /**
     * Mengaktifkan atau menonaktifkan akun pengguna.
     */
    public function update(UpdateUserStatusRequest $request, User $user): RedirectResponse
    {
        $user->update($request->validated());

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Status akun pengguna berhasil diperbarui.');
    }
}
