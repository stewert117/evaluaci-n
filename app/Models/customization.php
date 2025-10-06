<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Customization - personalizaciones de negocio (logo, colores, textos)
 */
class Customization extends Model
{
    protected $table = 'customizations';
    protected $fillable = ['negocios_id','nombre','eslogan','descripcion_negocio','color_pri','logo','favicon','otros'];

    public function business() { return $this->belongsTo(Business::class, 'negocios_id'); }
}
