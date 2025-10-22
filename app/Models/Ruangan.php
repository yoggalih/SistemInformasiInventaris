<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Barang;
class Ruangan extends Model
{
    /** @use HasFactory<\Database\Factories\RuanganFactory> */
    use HasFactory;
    protected $fillable = [
        'nama_ruangan',
    ];
    protected $table = 'ruangan';

    public function barangs()
    {
        return $this->hasMany(Barang::class, 'ruangan_id');
    }
}
