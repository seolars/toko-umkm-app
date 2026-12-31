<?php

/**
 * Tujuan file: Controller pengajuan dan pemantauan tiket komplain pesanan oleh Pembeli.
 */

namespace App\Http\Controllers\Buyer;

use App\Enums\ComplaintStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Buyer\StoreComplaintRequest;
use App\Models\Complaint;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    /**
     * Menampilkan daftar komplain yang pernah diajukan pembeli.
     */
    public function index(Request $request): View
    {
        $complaints = $request->user()
            ->complaints()
            ->with(['order', 'store'])
            ->latest()
            ->paginate(15);

        return view('buyer.complaints.index', compact('complaints'));
    }

    /**
     * Menampilkan form pengajuan komplain pesanan baru.
     */
    public function create(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->doesntHave('complaint')
            ->latest()
            ->get();

        return view('buyer.complaints.create', compact('orders'));
    }

    /**
     * Menyimpan tiket komplain baru beserta unggahan bukti foto.
     */
    public function store(StoreComplaintRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $order = Order::where('user_id', $request->user()->id)->findOrFail($data['order_id']);

        $complaint = Complaint::create([
            'order_id' => $order->id,
            'user_id' => $request->user()->id,
            'store_id' => $order->store_id,
            'category' => $data['category'],
            'description' => $data['description'],
            'desired_solution' => $data['desired_solution'],
            'evidence_path' => $request->file('evidence')->store('complaints', 'public'),
            'status' => ComplaintStatus::Open,
        ]);

        return redirect()
            ->route('buyer.complaints.show', $complaint)
            ->with('success', 'Komplain berhasil diajukan dan menunggu tanggapan penjual.');
    }

    /**
     * Menampilkan detail tiket komplain beserta riwayat pesan.
     */
    public function show(Request $request, Complaint $complaint): View
    {
        abort_if($complaint->user_id !== $request->user()->id, 403);
        $complaint->load(['order', 'store', 'messages.sender']);

        return view('buyer.complaints.show', compact('complaint'));
    }
}
