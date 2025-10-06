<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * Business - negocios / empresas
 */
class Business extends Model
{
    protected $table = 'businesses';
    protected $fillable = ['nit','nombre','direccion','telefono','estados_id','tipo_servicio_id','planes_id'];

    // Relaciones
    public function status() { return $this->belongsTo(Status::class, 'estados_id'); }
    public function plan()   { return $this->belongsTo(Plan::class, 'planes_id'); }
    public function services(){ return $this->hasMany(Service::class, 'negocios_id'); }
    public function agendas() { return $this->hasMany(Agenda::class, 'negocios_id'); }
    public function appointments(){ return $this->hasMany(Appointment::class, 'negocios_id'); }
    public function customization(){ return $this->hasOne(Customization::class, 'negocios_id'); }

    // Scopes útiles
    public function scopeActive(Builder $q) { return $q->where('estados_id', 1); }
    public function scopeSearch(Builder $q, $term) { if (! $term) return $q; return $q->where('nombre', 'like', "%{$term}%"); }
}
