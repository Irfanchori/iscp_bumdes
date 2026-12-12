<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Verifikasi extends Model
{
    use HasFactory;
    protected $table = 'verifikasi';
    protected $primaryKey = 'id_verifikasi';
    protected $fillable = ['id_periode', 'id_admin', 'tanggal_verifikasi', 'status_verifikasi', 'catatan_verifikasi'];

    public function periode() {
        return $this->belongsTo(Periode::class, 'id_periode', 'id_periode');
    }
    public function admin() {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }
}