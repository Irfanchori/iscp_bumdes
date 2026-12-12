<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Periode extends Model
{
    use HasFactory;
    protected $table = 'periode';
    protected $primaryKey = 'id_periode';
    protected $fillable = ['id_unit_usaha', 'bulan', 'tahun', 'tanggal_pengajuan'];

    public function unitUsaha() {
        return $this->belongsTo(UnitUsaha::class, 'id_unit_usaha', 'id_unit_usaha');
    }
    public function keuangan() {
        return $this->hasMany(Keuangan::class, 'id_periode', 'id_periode');
    }
    public function verifikasi() {
        return $this->hasOne(Verifikasi::class, 'id_periode', 'id_periode');
    }
}