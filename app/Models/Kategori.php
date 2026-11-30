<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
   protected $fillable = ['name', 'email', 'password'];
   protected $hidden = ['password', 'remember_token'];

    public function bukus(): HasMany
    {
        return $this->hasMany(Buku::class);
    }
}