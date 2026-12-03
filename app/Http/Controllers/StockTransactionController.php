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
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $transactions = StockTransaction::with(['product', 'user'])->latest()->get();
        return view('transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $products = Product::all();
        return view('transactions.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        // Validasi Input
        $validated = $request->validate([
        'product_id' => 'required|exists:products,id',
        'type' => 'required|in:masuk,keluar',
        'quantity' => 'required|integer|min:1',
        'transaction_date' => 'required|date',
        'notes' => 'nullable|string'
        ]);

        // cek tipe transaksi, untuk mencatat barang masuk / keluar
        if ($request->type === 'masuk'):
            $product->increment('stock', $request->quantity);
        elseif ($request->type === 'keluar'):
            if ($product->stock >= $request->quantity):
                $product->decrement('stock', $request->quantity);
            else:
                // gagal karena produk yang diminta lebih banyak daripada yang ada distok
                return redirect()->back()
                ->withInput()
                ->withErrors(['quantity' => 'Stok tidak mencukupi! Sisa stok saat ini: ' . $product->stock]);
            endif;
        endif;

        // Simpan Transaksi
        StockTransaction::create([
            'product_id' => $validated['product_id'],
            'user_id' => auth()->id(),
            'type' => $validated['type'],
            'quantity' => $validated['quantity'],
            'transaction_date' => $validated['transaction_date'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dicatat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $transaction = StockTransaction::findOrFail($id);
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $transaction = StockTransaction::findOrFail($id);
        $product = Product::all();
        return view('transactions.edit', compact('transaction', 'product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validasi Input
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:masuk,keluar',
            'quantity' => 'required|integer|min:1',
            'transaction_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        // ambil model
        $transaction = StockTransaction::findOrFail($id);

        try {
            DB::transaction(function () use ($validated, $transaction) {
                // Kunci baris produk lama untuk mencegah race condition
                $oldProduct = Product::lockForUpdate()->findOrFail($transaction->product_id);

                // 2. Kembalikan (Revert) stok dari transaksi lama
                if ($transaction->type === 'masuk') {
                    // Jika dulu barang masuk, maka saat dibatalkan stok dikurangi
                    // Cek dulu apakah stok cukup untuk dikurangi (antisipasi stok sudah terpakai transaksi lain)
                    if ($oldProduct->stock < $transaction->quantity) {
                        throw ValidationException::withMessages([
                            'quantity' => 'Stok produk saat ini (' . $oldProduct->stock . ') tidak mencukupi untuk membatalkan transaksi masuk sebelumnya.'
                        ]);
                    }
                    $oldProduct->decrement('stock', $transaction->quantity);
                } else {
                    // Jika dulu barang keluar, maka saat dibatalkan stok dikembalikan
                    $oldProduct->increment('stock', $transaction->quantity);
                }

                // 3. Ambil produk baru (bisa produk yang sama atau berbeda)
                $newProduct = ($transaction->product_id == $validated['product_id'])
                    ? $oldProduct
                    : Product::lockForUpdate()->findOrFail($validated['product_id']);

                // 4. Terapkan efek transaksi baru ke stok
                if ($validated['type'] === 'keluar') {
                    // Validasi jika stok tidak mencukupi untuk transaksi keluar
                    if ($newProduct->stock < $validated['quantity']) {
                        throw ValidationException::withMessages([
                            'quantity' => 'Stok produk tidak mencukupi. Sisa stok tersedia: ' . $newProduct->stock
                        ]);
                    }
                    $newProduct->decrement('stock', $validated['quantity']);
                } else {
                    $newProduct->increment('stock', $validated['quantity']);
                }

                // 5. Perbarui data transaksi (Gunakan array syntax $validated['...'])
                $transaction->update([
                    'product_id'       => $validated['product_id'],
                    'user_id'          => auth()->id(),
                    'type'             => $validated['type'],
                    'quantity'         => $validated['quantity'],
                    'transaction_date' => $validated['transaction_date'],
                    'notes'            => $validated['notes'] ?? null,
                ]);
            });
        } catch (ValidationException $e) {
            // Kembalikan ke form edit beserta pesan error validasi stok
            return back()->withErrors($e->errors())->withInput();
        }

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $transaction = StockTransaction::findOrFail($id);

        try {
            DB::transaction(function () use ($transaction) {
                // Kunci baris produk terkait
                $product = Product::lockForUpdate()->findOrFail($transaction->product_id);

                // Kembalikan (Revert) stok produk
                if ($transaction->type === 'masuk') {
                    // Jika menghapus transaksi masuk, stok harus dikurangi kembali
                    if ($product->stock < $transaction->quantity) {
                        throw ValidationException::withMessages([
                            'error' => 'Transaksi tidak dapat dihapus karena sebagian stok dari transaksi ini sudah terpakai (Sisa stok: ' . $product->stock . ').'
                        ]);
                    }
                    $product->decrement('stock', $transaction->quantity);
                } else {
                    // Jika menghapus transaksi keluar, stok dikembalikan
                    $product->increment('stock', $transaction->quantity);
                }

                // Hapus data transaksi
                $transaction->delete();
            });
        } catch (ValidationException $e) {
            // Mengembalikan error ke halaman index (tampilkan via session('error') atau $errors->first('error'))
            return back()->with('error', $e->errors()['error'][0]);
        }

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus dan stok telah disesuaikan.');
    }
}
