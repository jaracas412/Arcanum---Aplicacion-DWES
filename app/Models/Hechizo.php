<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hechizo extends Model
{
    protected $fillable = ['nombre', 'efecto', 'clase_id', 'image'];

    public function clase(): BelongsTo
    {
        return $this->belongsTo(Clase::class);
    }

    public function getPath(): string
    {
        $path = url('assets/img/default_hechizo.jpg');
        if (
            $this->image != null &&
            file_exists(storage_path('app/public') . '/' . $this->image)
        ) {
            $path = url('storage/' . $this->image);
        }
        return $path;
    }
}
