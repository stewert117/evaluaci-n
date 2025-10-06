<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Category - categorías que agrupan servicios
 */
class Category extends Model
{
    protected $table = 'categories';
    protected $fillable = ['nombre','abreviat','descripcion','grupo','estados_id'];

    // Relaciones
    public function status() { return $this->belongsTo(Status::class, 'estados_id'); }
    public function services(){ return $this->hasMany(Service::class, 'tipos_id'); }

    // Scope para búsqueda por nombre
    public function scopeSearch($q, $term)
    {
        if (! $term) return $q;
        return $q->where('nombre', 'like', "%{$term}%");
    }
}
