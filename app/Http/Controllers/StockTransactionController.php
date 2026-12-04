<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockTransactionController extends Controller
{
    /**
     * READ: menampilkan riwayat transaksi stok beseta relasi produk & user
     */
    public function index()
    {
        $transactions = StockTransaction::with(['product', 'user'])
            ->latest('transaction_date')
            ->latest('id')
            ->get();

        return view('stock_transactions.index', compact('transactions'));
    }

    /**
     * CREATE (Form): menampilkan form untuk catat transaksi baru
     */
    public function create()
    {
        $products = Product::orderBy('name')->get();

        return view('stock_transactions.create', compact('products'));
    }

    /**
     * CREATE (Simpan): validasi input, cek stok, lalu simpan & update stok produk
     */
    public function store(Request $request)
    {   
        // Validasi Input
        $validated = $request->validate([
            'product_id'        => 'required|exists:products,id',
            'type'              => 'required|in:masuk,keluar',
            'quantity'          => 'required|integer|min:1',
            'transaction_date'  => 'required|date',
            'notes'             => 'nullable|string|max:500',
        ], [
            'product_id.required'       => 'Produk wajib dipilih.',
            'product_id.exists'         => 'Produk yang dipilih tidak valid.',
            'type.required'             => 'Jenis transaksi wajib dipilih.',
            'type.in'                   => 'Jenis transaksi harus masuk atau keluar.',
            'quantity.required'         => 'Jumlah barang wajib diisi.',
            'quantity.integer'          => 'Jumlah barang harus berupa angka bulat.',
            'quantity.min'              => 'Jumlah barang minimal 1.',
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
            'transaction_date.date'     => 'Format tanggal tidak valid.',
            'notes.max'                 => 'Catatan maksimal 500 karakter.',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($validated['type'] === 'keluar' && $product->stock < $validated['quantity']) {
            return back()
                ->withInput()
                ->withErrors(['quantity' => 'Stok tidak mencukupi. Stok tersedia saat ini: ' . $product->stock . '.',]);
        }

        DB::transaction(function () use ($validated, $product) {
            StockTransaction::create([
                'product_id'        => $validated['product_id'],
                'user_id'           => auth()->id(),
                'type'              => $validated['type'],
                'quantity'          => $validated['quantity'],
                'transaction_date'  => $validated['transaction_date'],
                'notes'             => $validated['notes'] ?? null,
            ]);

            if ($validated['type'] === 'masuk') {
                $product->increment('stock', $validated['quantity']);
            } else {
                $product->decrement('stock', $validated['quantity']);
            }
        });

        return redirect()
            ->route('stock-transactions.index')
            ->with('success', 'Transaksi berhasil dicatat dan stok produk telah diperbarui.');
    }

    /**
     * SHOW: diahlikan ke halaman daftar transaksi
     */
    public function show(StockTransaction $stockTransaction)
    {
        return redirect()->route('stock-transactions.index');
    }

    /**
     * UPDATE (Form): menampilkan form edit transaksi
     */
    public function edit(StockTransaction $stockTransaction)
    {
        $products = Product::orderBy('name')->get();

        return view('stock_transactions.edit', compact('stockTransaction', 'products'));
    }

    /**
     * UPDATE (Simpan): hitung ulang stok lama & stok baru agar agar tetap akurat
     */
    public function update(Request $request, StockTransaction $stockTransaction)
    {
        $validated = $request->validate([
            'product_id'        => 'required|exists:products,id',
            'type'              => 'required|in:masuk,keluar',
            'quantity'          => 'required|integer|min:1',
            'transaction_date'  => 'required|date',
            'notes'             => 'nullable|string|max:500',
        ], [
            'product_id.required'       => 'Produk wajib dipilih.',
            'product_id.exists'         => 'Produk yang dipilih tidak valid.',
            'type.required'             => 'Jenis transaksi wajib dipilih.',
            'type.in'                   => 'Jenis transaksi harus masuk atau keluar.',
            'quantity.required'         => 'Jumlah barang wajib diisi.',
            'quantity.integer'          => 'Jumlah barang harus berupa angka bulat.',
            'quantity.min'              => 'Jumlah barang minimal 1.',
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
            'transaction_date.date'     => 'Format tanggal tidak valid.',
            'notes.max'                 => 'Catatan maksimal 500 karakter.',
        ]);

        $oldProduct = Product::findOrFail($stockTransaction->product_id);
        $newProduct = ($oldProduct->id == $validated['product_id'])
            ? $oldProduct
            : Product::findOrFail($validated['product_id']);

        // 1. Batalkan  efek transaksi lama pada stok (simulasi di memori)
        if ($stockTransaction->type === 'masuk') {
            $oldProduct->stock -= $stockTransaction->quantity;
        } else {
            $oldProduct->stock += $stockTransaction->quantity;
        }

        // 2. Terapkan efek transaksi baru pada stok (simulasi di memori)
        if ($validated['type'] === 'masuk') {
            $newProduct->stock += $validated['quantity'];
        } else {
            $newProduct->stock -= $validated['quantity'];
        }

        // 3. Cegah stok menjadi minus
        if ($oldProduct->stock < 0 || $newProduct->stock < 0) {
            return back()
                ->withInput()
                ->withErrors(['quantity' => 'Perubahan gagal karena menyebabkan stok produk menjadi minus.',]);
        }

        // 4. Simpan semua perubahan sekaligus
        DB::transaction(function () use ($oldProduct, $newProduct, $stockTransaction, $validated) {
            // Update stok produk lama & baru
            $oldProduct->save();

            if ($newProduct->id !== $oldProduct->id) {
                $newProduct->save();
            }

            $stockTransaction->update($validated);
        });

        return redirect()
            ->route('stock-transactions.index')
            ->with('success', 'Data transaksi berhasil diperbarui dan stok produk disesuaikan.');
    }

    /**
     * DELETE: menghapus transaksi & mengembalikan stok produk ke kondisi semula 
     */
    public function destroy(StockTransaction $stockTransaction)
    {
        $product = Product::findOrFail($stockTransaction->product_id);

        if ($stockTransaction->type === 'masuk' && $product->stock < $stockTransaction->quantity) {
            return redirect()
                ->route('stock-transactions.index')
                ->with('error', 'Transaksi masuk ini tidak dapat dihapus karena stoknya sudah terpakai.');
        }

        DB::transaction(function () use ($stockTransaction, $product) {

            // Kembalikan efek transaksi pada stok produk
            if ($stockTransaction->type === 'masuk') {
                $product->decrement('stock', $stockTransaction->quantity);
            } else {
                $product->increment('stock', $stockTransaction->quantity);
            }

            // Hapus transaksi
            $stockTransaction->delete();
        });

        return redirect()
            ->route('stock-transactions.index')
            ->with('success', 'Transaksi berhasil dihapus dan stok produk telah dikembalikan.');
    }
}
