<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * Appointment - citas/reservas entre usuario, servicio y negocio
 */
class Appointment extends Model
{
    protected $table = 'appointments';
    protected $fillable = [
        'usuarios_id','negocios_id','nota','fecha','estados_id',
        'servicios_id','fecha_fin','tiempo_estimado','descripcion_cancel','agendas_id'
    ];

    protected $casts = ['fecha' => 'datetime', 'fecha_fin' => 'datetime'];

    // Relaciones
    public function user()    { return $this->belongsTo(User::class, 'usuarios_id'); }
    public function business(){ return $this->belongsTo(Business::class, 'negocios_id'); }
    public function service() { return $this->belongsTo(Service::class, 'servicios_id'); }
    public function status()  { return $this->belongsTo(Status::class, 'estados_id'); }
    public function agenda()  { return $this->belongsTo(Agenda::class, 'agendas_id'); }

    // Scopes: proximas, por usuario, por negocio
    public function scopeUpcoming(Builder $q){ return $q->where('fecha', '>=', now())->orderBy('fecha', 'asc'); }
    public function scopeByUser(Builder $q, $u){ return $u ? $q->where('usuarios_id', $u) : $q; }
    public function scopeByBusiness(Builder $q, $b){ return $b ? $q->where('negocios_id', $b) : $q; }
}
