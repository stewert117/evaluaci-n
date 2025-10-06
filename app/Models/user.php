<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Builder;

/**
 * User - modelo de usuarios (extiende Authenticatable para auth)
 */
class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    // Campos rellenables (ajusta según tu migración)
    protected $fillable = [
        'nombres','apellidos','email','nacimiento','genero',
        'clave','tipo_identificacion','identificacion','celular',
        'telefono','direccion','terminos_co','estados_id','roles_id','negocios_id'
    ];

    // Oculta campos sensibles al serializar (ej. password)
    protected $hidden = ['clave'];

    // Casts
    protected $casts = [
        'nacimiento' => 'date',
        'terminos_co' => 'boolean'
    ];

    // Relaciones
    public function role() { return $this->belongsTo(Role::class, 'roles_id'); }
    public function status(){ return $this->belongsTo(Status::class, 'estados_id'); }
    public function business(){ return $this->belongsTo(Business::class, 'negocios_id'); }
    public function appointments(){ return $this->hasMany(Appointment::class, 'usuarios_id'); }
    public function agendas(){ return $this->hasMany(Agenda::class, 'usuarios_id'); }

    // Scopes para filtrar por rol, activos o búsqueda
    public function scopeByRole(Builder $q, $roleId){ return $roleId ? $q->where('roles_id', $roleId) : $q; }
    public function scopeActive(Builder $q){ return $q->where('estados_id', 1); }
    public function scopeSearch(Builder $q, $term){ if (! $term) return $q; return $q->where('nombres','like',"%{$term}%")->orWhere('apellidos','like',"%{$term}%"); }
}
