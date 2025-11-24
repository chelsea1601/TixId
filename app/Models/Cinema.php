<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;



class Cinema extends Model
{
    //mendaftarkan softdelete
    use SoftDeletes;

    //mendaftarkan column yang akan diisi oleh pengguna (column migration selain id dan timestamps)
    protected $fillable = ['name', 'location'];

    // karena cinema pegang posisi pertama (one to many: cinema dan schedule)
    // mendaftarkan jenis relasinya
    // nama relasi tunggal / jamak tergantung jenisnya. schedules (many) jamak
    public function schedules(){
        // one to one : hasOne
        // one to many : hasMany
        return $this->hasMany(Schedule::class);
    }
}
