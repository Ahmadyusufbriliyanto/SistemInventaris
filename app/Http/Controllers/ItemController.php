<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function adminDashboard()
    {
        $totalBarang    = Item::count();
        $stokAman       = Item::where('stok', '>', 10)->count();
        $stokRendah     = Item::whereBetween('stok', [1, 10])->count();
        $stokHabis      = Item::where('stok', 0)->count();
        $totalMasuk     = Transaction::where('tipe', 'masuk')->sum('jumlah');
        $totalKeluar    = Transaction::where('tipe', 'keluar')->sum('jumlah');
        $totalTrx       = Transaction::count();
        $recentTrx      = Transaction::with(['item', 'user'])
                            ->orderBy('created_at', 'desc')
                            ->limit(5)
                            ->get();
        $stokRendahItems = Item::where('stok', '>', 0)->where('stok', '<=', 10)
                            ->orderBy('stok')->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalBarang', 'stokAman', 'stokRendah', 'stokHabis',
            'totalMasuk', 'totalKeluar', 'totalTrx', 'recentTrx', 'stokRendahItems'
        ));
    }

    public function dataBarang(Request $request)
    {
        $search = $request->get('search', '');
        $items  = Item::when($search, function ($query, $search) {
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
        })->orderBy('created_at', 'desc')->get();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'data' => $items]);
        }

        return view('admin.barang', compact('items'));
    }

    public function userIndex(Request $request)
    {
        $search = $request->get('search', '');
        $items  = Item::when($search, function ($query, $search) {
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
        })->orderBy('created_at', 'desc')->get();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'data' => $items]);
        }

        return view('user.index', compact('items'));
    }

    public function store(Request $request)
    {
        // Generate kode automatically if empty
        if (!$request->filled('kode')) {
            $latestItem = Item::where('kode', 'like', 'ITM-%')
                              ->orWhere('kode', 'like', 'itm-%')
                              ->get()
                              ->sortByDesc(function ($item) {
                                  return (int) substr($item->kode, 4);
                              })
                              ->first();

            if ($latestItem) {
                $lastNumber = (int) substr($latestItem->kode, 4);
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1;
            }

            $request->merge(['kode' => 'ITM-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT)]);
        }

        $validated = $request->validate([
            'kode'       => 'required|string|max:50|unique:items,kode',
            'nama'       => 'required|string|max:150',
            'kategori'   => 'nullable|string|max:100',
            'stok'       => 'required|integer|min:0',
            'satuan'     => 'required|string|max:50',
            'keterangan' => 'nullable|string',
        ]);

        $item = Item::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil ditambahkan.',
            'data'    => $item,
        ], 201);
    }

    public function getNextCode()
    {
        $latestItem = Item::where('kode', 'like', 'ITM-%')
                          ->orWhere('kode', 'like', 'itm-%')
                          ->get()
                          ->sortByDesc(function ($item) {
                              return (int) substr($item->kode, 4);
                          })
                          ->first();

        if ($latestItem) {
            $lastNumber = (int) substr($latestItem->kode, 4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $nextCode = 'ITM-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return response()->json([
            'success' => true,
            'next_code' => $nextCode,
        ]);
    }

    public function show(Item $item)
    {
        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'kode'       => 'required|string|max:50|unique:items,kode,' . $item->id,
            'nama'       => 'required|string|max:150',
            'kategori'   => 'nullable|string|max:100',
            'stok'       => 'required|integer|min:0',
            'satuan'     => 'required|string|max:50',
            'keterangan' => 'nullable|string',
        ]);

        $item->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil diperbarui.',
            'data'    => $item,
        ]);
    }

    public function destroy(Item $item)
    {
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil dihapus.',
        ]);
    }

    public function getCategories()
    {
        $categories = \App\Models\Category::orderBy('nama', 'asc')->get();
        return response()->json([
            'success' => true,
            'data'    => $categories,
        ]);
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100|unique:categories,nama',
        ]);

        $category = \App\Models\Category::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil ditambahkan.',
            'data'    => $category,
        ], 201);
    }
}
