<?php

namespace App\Models;
use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{


    use ApiScopes;

    protected $fillable = [ // ✅ Agregar los campos permitidos para asignación masiva
        'user_id','event_id','message'
    ];

    protected $allowIncluded = ['user','event'];
    protected $allowFilter   = ['user_id','event_id','message'];
    protected $allowSort     = ['user_id','event_id','message'];


    public function user() {
        return $this->belongsTo(User::class);
    }

    public function event() {
        return $this->belongsTo(Event::class);
    }


}
