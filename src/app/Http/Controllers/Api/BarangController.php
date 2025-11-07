<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Barang;

class BarangController extends Controller
{
    public function index() {
        return response()->json(Barang::all());
    }

    public function show($id) {
        return response()->json(Barang::findOrFail($id));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'nama_barang'=>'required',
            'sku'=>'required|unique:barang,sku',
            'stok'=>'required|integer|min:0',
            'lokasi_rak'=>'required'
        ]);
        $barang = Barang::create($data);
        return response()->json($barang,201);
    }

    public function update(Request $request, $id) {
        $barang = Barang::findOrFail($id);
        $data = $request->validate([
            'nama_barang'=>'sometimes|required',
            'sku'=>'sometimes|required|unique:barang,sku,'.$barang->id,
            'stok'=>'sometimes|required|integer|min:0',
            'lokasi_rak'=>'sometimes|required'
        ]);
        $barang->update($data);
        return response()->json($barang);
    }

    public function destroy($id) {
        Barang::destroy($id);
        return response()->json(['message'=>'Barang berhasil dihapus']);
    }

   
}
