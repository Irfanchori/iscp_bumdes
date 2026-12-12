<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class UnitUsaha extends Authenticatable
{
    use HasFactory;
    protected $table = 'unit_usaha';
    protected $primaryKey = 'id_unit_usaha';
    protected $fillable = ['nama_unit_usaha', 'alamat_unit_usaha', 'username', 'password', 'email', 'no_tlpn'];
    protected $hidden = ['password'];

    public function periode() {
        return $this->hasMany(Periode::class, 'id_unit_usaha', 'id_unit_usaha');
    }
}