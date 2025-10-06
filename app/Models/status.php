<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Status - Modelo que representa la tabla 'statuses'
 * Usado como tabla base para estados (activo, inactivo, pendiente, ...)
 */
class Status extends Model
{
    // nombre de la tabla (opcional si sigue convención)
    protected $table = 'statuses';

    // campos asignables en mass-assignment (create/update)
    protected $fillable = ['nombre', 'descripcion', 'grupo'];

    // Relaciones (un status puede tener muchas categorías, servicios, etc.)
    public function categories() { return $this->hasMany(Category::class, 'estados_id'); }
    public function plans()      { return $this->hasMany(Plan::class, 'estados_id'); }
    public function services()   { return $this->hasMany(Service::class, 'estados_id'); }
    public function businesses(){ return $this->hasMany(Business::class, 'estados_id'); }
    public function users()     { return $this->hasMany(User::class, 'estados_id'); }
    public function appointments(){ return $this->hasMany(Appointment::class, 'estados_id'); }
}
