<?php

namespace App\Models;
use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{

    use ApiScopes;


    protected $fillable = [ // ✅ Agregar los campos permitidos para asignación masiva
        'event_id','title','content','priority'
    ];

    protected $allowIncluded = ['event'];
    protected $allowFilter   = ['event_id','title','content','priority'];
    protected $allowSort     = ['event_id','title','content','priority'];


    public function event() {
        return $this->belongsTo(Event::class);
    }
}
