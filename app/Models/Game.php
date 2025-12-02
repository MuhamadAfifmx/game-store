<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'price',
        'category_id',
        'zip_path',
        'image_path',      // tambahkan field image_path
        'user_id', // <-- pastikan ini ada!
    ];

    /**
     * Relasi ke kategori
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi ke order/game dalam transaksi
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Accessor untuk URL lengkap gambar
     */
    public function getImageUrlAttribute()
    {
        return $this->image_path
            ? asset('storage/' . $this->image_path)
            : asset('images/default-game.png');
    }

    public function user()
{
    return $this->belongsTo(User::class);
}

}
