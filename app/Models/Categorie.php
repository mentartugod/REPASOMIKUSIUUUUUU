<?php

namespace App\Models;
use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{

    use ApiScopes;


    protected $fillable = [ // ✅ Agregar los campos permitidos para asignación masiva
        'name'
    ];

    protected $allowIncluded = ['events'];
    protected $allowFilter   = ['name'];
    protected $allowSort     = ['name'];


    public function events() {
        return $this->belongsToMany(Event::class, 'categorie_events', 'category_id', 'event_id');
    }

}
