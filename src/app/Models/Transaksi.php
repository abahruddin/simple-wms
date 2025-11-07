<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = ['barang_id', 'tipe', 'jumlah', 'user_id'];

    public function barang() {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
}
