<?php

namespace App\Models;
use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{

    use ApiScopes;

    protected $fillable = [ // ✅ Agregar los campos permitidos para asignación masiva
        'sender_id','receiver_id','content'
    ];

    protected $allowIncluded = ['sender','receiver'];
    protected $allowFilter   = ['sender_id','receiver_id','content'];
    protected $allowSort     = ['sender_id','receiver_id','content'];

        public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

}
