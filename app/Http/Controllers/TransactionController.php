<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Donat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    // Tampilkan semua transaksi (untuk admin)
    public function index()
    {
        $transactions = Transaction::with([
            'items:id,transaction_id,donat_id,qty,price,subtotal',
            'items.donat:id,nama,harga,stok'
        ])
        ->latest()
        ->get([
            'id',
            'kode_transaksi',
            'total_harga',
            'status',
            'nama_penerima',
            'no_hp',
            'alamat',
            'created_at'
        ]);

        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        return view('transactions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_transaksi' => 'required|string|max:255',
            'total_harga' => 'required|numeric',
            'status' => 'required|in:sedang_diproses,pesanan_diterima,failed,dalam_pengiriman',  // Validasi status baru
        ]);

        $transaction = Transaction::create([
            'kode_transaksi' => $data['kode_transaksi'],
            'total_harga' => $data['total_harga'],
            'status' => $data['status'],
            'nama_penerima' => $request->input('nama_penerima'),
            'no_hp' => $request->input('no_hp'),
            'alamat' => $request->input('alamat'),
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dibuat');
    }

    public function edit($id)
    {
        $transaction = Transaction::findOrFail($id);
        return view('transactions.edit', compact('transaction'));
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        $data = $request->validate([
            'kode_transaksi' => 'required|string|max:255',
            'total_harga' => 'required|numeric',
            'status' => 'required|in:sedang diproses,pesanan diterima,failed,dalam pengiriman,pesanan dibatalkan',
        ]);

        $transaction->update([
            'kode_transaksi' => $data['kode_transaksi'],
            'total_harga' => $data['total_harga'],
            'status' => $data['status'],
            'nama_penerima' => $request->input('nama_penerima'),
            'no_hp' => $request->input('no_hp'),
            'alamat' => $request->input('alamat'),
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui');
    }

    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus');
    }

    public function markAsReceived($id)
{
    $transaction = Transaction::findOrFail($id);
    
    $transaction->update(['status' => 'pesanan diterima']);
    
    return response()->json(['success' => true, 'message' => 'Pesanan diterima']);
}

public function markAsCancelled($id)
{
    $transaction = Transaction::findOrFail($id);
    
    $transaction->update(['status' => 'pesanan dibatalkan']);
    
    return response()->json(['success' => true, 'message' => 'Pesanan dibatalkan']);
}

}
