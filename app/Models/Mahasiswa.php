<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = ['nim', 'nama', 'kelas'];
    
    // Jika ada field timestamps
    public $timestamps = true;

    public function matakuliah() { 
    return $this->belongsTo(Matakuliah::class); } 

}