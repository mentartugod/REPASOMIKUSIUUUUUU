<?php

namespace App\Models;
use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{

    use ApiScopes;

    protected $fillable = [ // ✅ Agregar los campos permitidos para asignación masiva
        'name','email','phone'
    ];

    protected $allowIncluded = ['events'];
    protected $allowFilter   = ['name','email','phone'];
    protected $allowSort     = ['name','email','phone'];

    public function events() {
        return $this->belongsToMany(Event::class,'event_participants','participant_id','event_id');
    }
}
