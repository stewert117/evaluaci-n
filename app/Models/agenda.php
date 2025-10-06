<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * Agenda - horario / calendario para un negocio (puede pertenecer a usuario)
 */
class Agenda extends Model
{
    protected $table = 'agendas';
    protected $fillable = ['nombre','horarios','activo','negocios_id','usuarios_id'];

    // Casts: horarios es JSON/array
    protected $casts = ['horarios' => 'array', 'activo' => 'boolean'];

    public function business() { return $this->belongsTo(Business::class, 'negocios_id'); }
    public function user()     { return $this->belongsTo(User::class, 'usuarios_id'); }

    public function scopeActive(Builder $q){ return $q->where('activo', true); }
    public function scopeByBusiness(Builder $q, $b){ return $b ? $q->where('negocios_id', $b) : $q; }
}
