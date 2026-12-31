<?php

/**
 * Tujuan file: Resource Controller pencatatan biaya operasional toko oleh Penjual.
 */

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\StoreExpenseRequest;
use App\Http\Requests\Seller\UpdateExpenseRequest;
use App\Models\StoreExpense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    /**
     * Menampilkan daftar biaya operasional toko.
     */
    public function index(Request $request): View
    {
        $expenses = $request->user()->store
            ? $request->user()->store->expenses()->latest('expense_date')->paginate(20)
            : collect();

        return view('seller.expenses.index', compact('expenses'));
    }

    /**
     * Menampilkan form tambah catatan pengeluaran.
     */
    public function create(): View
    {
        return view('seller.expenses.create');
    }

    /**
     * Menyimpan catatan pengeluaran operasional baru.
     */
    public function store(StoreExpenseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['store_id'] = $request->user()->store->id;

        if ($request->hasFile('receipt')) {
            $data['receipt_path'] = $request->file('receipt')->store('expenses', 'public');
        }
        unset($data['receipt']);

        StoreExpense::create($data);

        return redirect()
            ->route('seller.expenses.index')
            ->with('success', 'Biaya operasional berhasil dicatat.');
    }

    /**
     * Menampilkan detail satu catatan pengeluaran.
     */
    public function show(Request $request, StoreExpense $expense): View
    {
        abort_if($expense->store_id !== $request->user()->store?->id, 403);

        return view('seller.expenses.show', compact('expense'));
    }

    /**
     * Menampilkan form ubah catatan pengeluaran.
     */
    public function edit(Request $request, StoreExpense $expense): View
    {
        abort_if($expense->store_id !== $request->user()->store?->id, 403);

        return view('seller.expenses.edit', compact('expense'));
    }

    /**
     * Memperbarui catatan pengeluaran toko.
     */
    public function update(UpdateExpenseRequest $request, StoreExpense $expense): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('receipt')) {
            if ($expense->receipt_path) {
                Storage::disk('public')->delete($expense->receipt_path);
            }
            $data['receipt_path'] = $request->file('receipt')->store('expenses', 'public');
        }
        unset($data['receipt']);

        $expense->update($data);

        return redirect()
            ->route('seller.expenses.index')
            ->with('success', 'Biaya operasional berhasil diperbarui.');
    }

    /**
     * Menghapus catatan pengeluaran beserta bukti nota jika ada.
     */
    public function destroy(Request $request, StoreExpense $expense): RedirectResponse
    {
        abort_if($expense->store_id !== $request->user()->store?->id, 403);

        if ($expense->receipt_path) {
            Storage::disk('public')->delete($expense->receipt_path);
        }
        $expense->delete();

        return redirect()
            ->route('seller.expenses.index')
            ->with('success', 'Biaya operasional berhasil dihapus.');
    }
}
