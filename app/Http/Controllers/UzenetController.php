<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class UzenetController extends Controller
{
    public function index()
    {
        $msgs = Message::orderBy('created_at','desc')->paginate(20);
        return view('uzenetek.index', compact('msgs'));
    }
}
