<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;

class ItemController extends Controller
{
    public function index()
    {
        return view('items.item', [
            'items' => Item::with('category')->withCount('lendings')->get(),
            'categories' => Category::all()
        ]);
    }

    public function store(Request $request)
    {
        Item::create($request->validate([
            'name' => 'required',
            'category_id' => 'required|exists:categories,id',
            'total' => 'required|numeric',
        ]));

        return back()->with('success', 'Item berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required',
            'category_id' => 'required|exists:categories,id',
            'total' => 'required|numeric|min:0',
            'new_broke' => 'nullable|numeric|min:0'
        ]);

        $item->update([
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'total' => $validated['total'],
            'repair' => $item->repair + ($validated['new_broke'] ?? 0)
        ]);

        return back()->with('success', 'Item berhasil diupdate + repair ditambahkan');
    }

    public function export()
    {
        $items = Item::with('category')->get();
        $filename = "Data-Item-Inventaris" . date('Y-m-d') . ".xls";
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        echo "<table border='1'>
            <tr>
            <th>Category</th>
            <th>Name Item</th>
            <th>Total</th>
            <th>Repair Total</th>
            <th>Last Updated</th>
            </tr>";

        foreach ($items as $item) {
            $repair = $item->repair > 0 ? $item->repair : '-';
            echo "<tr>
                <td>" . ($item->category->name ?? '-') . "</td>
                <td>{$item->name}</td><td>{$item->total}</td>
                <td>{$repair}</td>
                <td>" . $item->updated_at->format('d/m/Y') . "</td>
              </tr>";
        }
        echo "</table>";
        exit;
    }

    public function lendingDetail($id)
    {
        $item = Item::with('lendings')->findOrFail($id);
        return view('items.lending_detail', compact('item'));
    }
}
