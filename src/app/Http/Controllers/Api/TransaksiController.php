<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Barang;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    public function index() {
        return response()->json(
            Transaksi::with('barang','user')->latest()->get()
        );
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'barang_id'=>'required|exists:barang,id',
            'tipe'=>'required|in:masuk,keluar',
            'jumlah'=>'required|integer|min:1',
        ]);

        DB::transaction(function() use ($validated, $request) {
            $barang = Barang::find($validated['barang_id']);
            if ($validated['tipe'] === 'keluar' && $barang->stok < $validated['jumlah']) {
                abort(response()->json(['message'=>'Stok tidak cukup'],400));
            }

            $validated['user_id'] = $request->user()->id;
            Transaksi::create($validated);

            $barang->stok += $validated['tipe'] === 'masuk'
                ? $validated['jumlah']
                : -$validated['jumlah'];
            $barang->save();
        });

        return response()->json(['message'=>'Transaksi berhasil']);
    }

    public function summary(Request $request) {
        $start = $request->query('start');
        $end = $request->query('end');

        // konversi ke datetime yang mencakup seluruh hari jika format YYYY-MM-DD diberikan
        if ($start) {
            $start = Carbon::parse($start)->startOfDay()->toDateTimeString();
        }
        if ($end) {
            $end = Carbon::parse($end)->endOfDay()->toDateTimeString();
        }

        $query = DB::table('transaksi as t')
            ->leftJoin('barang as b', 't.barang_id', '=', 'b.id')
            ->select(
                'b.nama_barang',
                't.tipe',
                DB::raw('SUM(t.jumlah) as total_stok'),
                DB::raw('MAX(t.created_at) as last_created')
            )
            ->groupBy('t.barang_id', 'b.nama_barang', 't.tipe');

        if ($start && $end) {
            $query->whereBetween('t.created_at', [$start, $end]);
        } elseif ($start) {
            $query->where('t.created_at', '>=', $start);
        } elseif ($end) {
            $query->where('t.created_at', '<=', $end);
        }

        $summary = $query
            ->orderBy('total_stok', 'desc')
            ->orderBy('last_created', 'asc')
            ->get();

        $nama_barang = $summary->pluck('nama_barang')->toArray();
        $tipe = $summary->pluck('tipe')->toArray();
        $stockCounts = $summary->pluck('total_stok')->map(function ($item) {
            return (int) $item;
        })->toArray();

        return response()->json([
            'nama_barang' => $nama_barang,
            'tipe' => $tipe,
            'counts' => $stockCounts,
        ]);
    }
}
