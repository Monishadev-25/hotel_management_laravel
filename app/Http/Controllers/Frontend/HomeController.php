<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\models\RoomType;

class HomeController extends Controller
{
    public function index(){
        return view('web.home');
    }

    public function rooms(){
        $rooms = RoomType::paginate(9); // 9 per page
        return view('web.rooms', compact('rooms'));
    }
}
