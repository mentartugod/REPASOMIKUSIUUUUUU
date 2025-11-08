<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;
use App\Models\Categorie;
use App\Models\Event;
use App\Models\Message;   
use App\Models\Notification;   
use App\Models\Participant;   
use App\Models\User;   
use App\Models\UserSetting;   


class OrmController extends Controller
{
    
    public function consultas(){

        $Event= UserSetting::find(1);
        return $Event->user;

        // $book=Book::find(1);
        // return $book->author;


    }   
}










