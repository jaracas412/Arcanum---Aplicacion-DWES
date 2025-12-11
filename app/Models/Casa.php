<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Casa extends Model
{
    protected $fillable = ['nombre', 'descripcion', 'image'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function getPath(): string
    {
        $path = url('assets/img/default_casa.jpg');
        if (
            $this->image != null &&
            file_exists(storage_path('app/public') . '/' . $this->image)
        ) {
            $path = url('storage/' . $this->image);
        }
        return $path;
    }
}
