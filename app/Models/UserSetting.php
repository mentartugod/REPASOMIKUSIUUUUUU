<?php

namespace App\Models;
use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Model;

class UserSetting extends Model
{

    use ApiScopes;

    protected $fillable = [ // ✅ Agregar los campos permitidos para asignación masiva
        'user_id',
        'theme',
        'languaje'
    ];

    protected $allowIncluded = ['user'];
    protected $allowFilter   = ['user_id','theme','languaje'];
    protected $allowSort     = ['user_id','theme','languaje'];



    public function user() {
        return $this->belongsTo(User::class);
    }
}
