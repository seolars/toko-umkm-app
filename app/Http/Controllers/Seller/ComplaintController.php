<?php

/**
 * Tujuan file: Controller penanganan tiket komplain pembeli oleh Penjual.
 */

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\RespondComplaintRequest;
use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    /**
     * Menampilkan daftar komplain yang diajukan pembeli terhadap toko.
     */
    public function index(Request $request): View
    {
        $store = $request->user()->store;
        $complaints = $store
            ? $store->complaints()->with(['order', 'user'])->latest()->paginate(20)
            : collect();

        return view('seller.complaints.index', compact('complaints'));
    }

    /**
     * Menampilkan detail tiket komplain beserta riwayat diskusi.
     */
    public function show(Request $request, Complaint $complaint): View
    {
        abort_if($complaint->store_id !== $request->user()->store?->id, 403);
        $complaint->load(['order', 'user', 'messages.sender']);

        return view('seller.complaints.show', compact('complaint'));
    }

    /**
     * Mengirim tanggapan penjual terhadap komplain pembeli.
     */
    public function update(RespondComplaintRequest $request, Complaint $complaint): RedirectResponse
    {
        $validated = $request->validated();

        $complaint->update($validated);
        $complaint->messages()->create([
            'sender_id' => $request->user()->id,
            'message' => $validated['seller_response'],
        ]);

        return redirect()
            ->route('seller.complaints.show', $complaint)
            ->with('success', 'Tanggapan komplain berhasil dikirim.');
    }
}
