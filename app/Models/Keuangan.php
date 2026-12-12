<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keuangan extends Model
{
    use HasFactory;
    protected $table = 'keuangan';
    protected $primaryKey = 'id_keuangan';
    protected $fillable = ['id_periode', 'tanggal', 'no_bukti', 'uraian', 'pemasukan', 'pengeluaran', 'saldo'];

    public function periode() {
        return $this->belongsTo(Periode::class, 'id_periode', 'id_periode');
    }
}