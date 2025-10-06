<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Role - roles de usuario (admin, empleado, cliente, etc.)
 */
class Role extends Model
{
    protected $table = 'roles';
    protected $fillable = ['nombre', 'descripcion', 'estados_id'];

    // Un role puede tener muchos usuarios
    public function users() { return $this->hasMany(User::class, 'roles_id'); }

    // Un role pertenece a un status (opcional)
    public function status() { return $this->belongsTo(Status::class, 'estados_id'); }
}
