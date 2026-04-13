<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Lending;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;

class LendingController extends Controller
{
    public function index()
    {
        return view('lendings.lending', [
            'lendings' => Lending::with('item')->latest()->get(),
            'items' => Item::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'item_id' => 'required|array',
            'item_id.*' => 'required|exists:items,id',
            'total' => 'required|array',
            'total.*' => 'required|integer|min:1',
        ]);

        foreach ($request->item_id as $key => $itemId) {
            $item = Item::findOrFail($itemId);
            $qty = $request->total[$key];
            $available = $item->total - $item->lending - $item->repair;

            if ($qty > $available) {
                return back()->with('error', "Stock tidak cukup untuk item: {$item->name} (available: {$available})");
            }
            $item->increment('lending', $qty);
            Lending::create([
                'name' => $request->name,
                'item_id' => $itemId,
                'total' => $qty,
                'keterangan' => $request->keterangan,
                'date' => now(),
                'returned' => false,
                'edited_by' => Auth::user()->name
            ]);
        }

        return back()->with('success', 'Berhasil tambah lending (multi item)');
    }

    public function returned($id)
{
    DB::transaction(function () use ($id) {
        $lending = Lending::findOrFail($id);
        if (!$lending->returned) {
            $item = Item::findOrFail($lending->item_id);
            $item->decrement('lending', $lending->total);
            $lending->update([
                'returned' => true,
                'returned_at' => now(),
            ]);
        }
    });

    return redirect()->back()->with('success', 'Barang sudah dikembalikan');
}

    public function destroy($id)
    {
        $lending = Lending::findOrFail($id);

        if (!$lending->returned) {
            $lending->item->decrement('lending', $lending->total);
        }
        $lending->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }

    public function export()
{
    $lendings = Lending::with('item')->get();
    $filename = "Data-Lending-Inventaris-" . date('Y-m-d') . ".xls";

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Pragma: no-cache");
    header("Expires: 0");

    echo "
    <html>
    <head>
        <meta charset='UTF-8'>
    </head>
    <body>

    <h2 style='text-align:center; margin-bottom:20px;'>
        DATA LENDING INVENTARIS
    </h2>

    <table border='1' cellpadding='5' cellspacing='0'>
        <thead>
            <tr>
                <th>NO</th>
                <th>ITEM</th>
                <th>TOTAL ITEM</th>
                <th>NAME</th>
                <th>TOTAL PINJAM</th>
                <th>KETERANGAN</th>
                <th>DATE</th>
                <th>STATUS</th>
                <th>EDITED BY</th>
            </tr>
        </thead>
        <tbody>";

    foreach ($lendings as $index => $l) {
        $date = $l->date
            ? \Carbon\Carbon::parse($l->date)->format('d-m-Y')
            : '-';

        $status = $l->returned ? 'Returned' : 'Not Returned';

        echo "<tr>
            <td>" . ($index + 1) . "</td>
            <td>" . ($l->item->name ?? '-') . "</td>
            <td>" . (int)($l->item->total ?? 0) . "</td>
            <td>{$l->name}</td>
            <td>" . (int)$l->total . "</td>
            <td>" . ($l->keterangan ?? '-') . "</td>
            <td>{$date}</td>
            <td>{$status}</td>
            <td>" . ($l->edited_by ?? '-') . "</td>
        </tr>";
    }

    echo "
        </tbody>
    </table>

    </body>
    </html>";

    exit;
}
}
