<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * Service - servicios ofrecidos por negocios
 */
class Service extends Model
{
    protected $table = 'services';
    protected $fillable = [
        'abreviat','nombre','descripcion','tiempo_estimado',
        'tipos_id','estados_id','negocios_id','precio',
        'orden_visual','recomendaciones','requiere_cita','color_servicio'
    ];

    // Relaciones
    public function category(){ return $this->belongsTo(Category::class, 'tipos_id'); }
    public function status()  { return $this->belongsTo(Status::class, 'estados_id'); }
    public function business(){ return $this->belongsTo(Business::class, 'negocios_id'); }
    public function appointments(){ return $this->hasMany(Appointment::class, 'servicios_id'); }

    // Scopes comunes
    public function scopeActive(Builder $q){ return $q->where('estados_id',1); }
    public function scopeByBusiness(Builder $q, $b){ return $b ? $q->where('negocios_id',$b) : $q; }
    public function scopeSearch(Builder $q, $term){ if (! $term) return $q; return $q->where('nombre','like',"%{$term}%")->orWhere('descripcion','like',"%{$term}%"); }
}
