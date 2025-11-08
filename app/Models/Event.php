<?php

namespace App\Models;
use App\Traits\ApiScopes;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{


    use ApiScopes;

    protected $fillable = [ // ✅ Agregar los campos permitidos para asignación masiva
        'title','description','location','date','user_id'
    ];

    protected $allowIncluded = ['user','participants','announcements','categories','notifications'];
    protected $allowFilter   = ['title','description','location','date','user_id'];
    protected $allowSort     = ['title','description','location','date','user_id'];
    

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function participants() {
        return $this->belongsToMany(Participant::class,'event_participants','event_id','participant_id');
    }

    public function announcements() {
        return $this->hasMany(Announcement::class);
    }

    public function categories() {
        return $this->belongsToMany(Categorie::class,'categorie_events','event_id','category_id');
    }

    public function notifications() {
        return $this->hasMany(Notification::class);
    }
    

}
