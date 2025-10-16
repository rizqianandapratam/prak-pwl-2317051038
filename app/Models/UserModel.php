<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class UserModel extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'users'; // Pastikan tabel kamu benar (users / user)

    // Primary key menggunakan UUID
    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    // Kolom yang bisa diisi
    protected $fillable = ['uuid', 'nama', 'email', 'kelas_id'];

    // Kolom yang tidak boleh diisi secara mass-assignment
    protected $guarded = ['id'];

    /**
     * Generate UUID otomatis saat membuat data baru
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    /**
     * Relasi ke tabel kelas
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'id');
    }
}
