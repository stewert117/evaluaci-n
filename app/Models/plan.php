<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Plan - modelos de planes (subscriptions, features)
 */
class Plan extends Model
{
    protected $table = 'plans';
    protected $fillable = ['nombre', 'caracteristicas', 'descuentos', 'estados_id'];

    // Cast: si guardas JSON en caracteristicas
    protected $casts = ['caracteristicas' => 'array', 'descuentos' => 'integer'];

    // Relaciones
    public function businesses() { return $this->hasMany(Business::class, 'planes_id'); }
    public function status()     { return $this->belongsTo(Status::class, 'estados_id'); }
}
