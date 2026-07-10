<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $tipe   = $request->get('tipe', '');

        $query = Transaction::with(['item', 'user'])
            ->when($search, function ($q) use ($search) {
                $q->whereHas('item', function ($qi) use ($search) {
                    $qi->where('nama', 'like', "%{$search}%")
                       ->orWhere('kode', 'like', "%{$search}%");
                })->orWhere('keterangan', 'like', "%{$search}%");
            })
            ->when($tipe, function ($q) use ($tipe) {
                $q->where('tipe', $tipe);
            })
            ->orderBy('created_at', 'desc');

        $transactions = $query->get();

        $totalMasuk  = Transaction::where('tipe', 'masuk')->sum('jumlah');
        $totalKeluar = Transaction::where('tipe', 'keluar')->sum('jumlah');
        $totalTrx    = Transaction::count();

        $items = Item::orderBy('nama')->get();

        $trxJson = $transactions->map(function ($t) {
            return [
                'id'          => $t->id,
                'created_at'  => $t->created_at->format('d/m/Y H:i'),
                'item_kode'   => optional($t->item)->kode ?? '-',
                'item_nama'   => optional($t->item)->nama ?? '-',
                'item_satuan' => optional($t->item)->satuan ?? '',
                'tipe'        => $t->tipe,
                'jumlah'      => $t->jumlah,
                'keterangan'  => $t->keterangan,
                'user_name'   => optional($t->user)->name ?? '-',
            ];
        })->values();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'data'    => $trxJson,
                'stats'   => [
                    'total_masuk'  => $totalMasuk,
                    'total_keluar' => $totalKeluar,
                    'total_trx'   => $totalTrx,
                ],
            ]);
        }

        return view('admin.transaksi', compact('transactions', 'items', 'totalMasuk', 'totalKeluar', 'totalTrx', 'trxJson'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id'    => 'required|exists:items,id',
            'tipe'       => 'required|in:masuk,keluar',
            'jumlah'     => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $item = Item::findOrFail($validated['item_id']);

        if ($validated['tipe'] === 'keluar') {
            if ($item->stok < $validated['jumlah']) {
                return response()->json([
                    'success' => false,
                    'message' => "Stok tidak mencukupi. Stok tersedia: {$item->stok} {$item->satuan}.",
                ], 422);
            }
        }

        DB::transaction(function () use ($validated, $item) {
            Transaction::create([
                'item_id'    => $validated['item_id'],
                'user_id'    => Auth::id(),
                'tipe'       => $validated['tipe'],
                'jumlah'     => $validated['jumlah'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            if ($validated['tipe'] === 'masuk') {
                $item->increment('stok', $validated['jumlah']);
            } else {
                $item->decrement('stok', $validated['jumlah']);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil dicatat.',
        ], 201);
    }

    public function destroy(Transaction $transaction)
    {
        $item = $transaction->item;

        DB::transaction(function () use ($transaction, $item) {
            if ($transaction->tipe === 'masuk') {
                if ($item->stok < $transaction->jumlah) {
                    throw new \Exception("Tidak bisa hapus: stok saat ini ({$item->stok}) lebih kecil dari jumlah transaksi masuk ({$transaction->jumlah}).");
                }
                $item->decrement('stok', $transaction->jumlah);
            } else {
                $item->increment('stok', $transaction->jumlah);
            }
            $transaction->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil dihapus dan stok telah diperbarui.',
        ]);
    }
}
