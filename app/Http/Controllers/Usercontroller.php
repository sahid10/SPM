<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class Usercontroller extends Controller
{
    public function index()
    {
        $user = User::all();

        return view('user.user_index', ['User' => $User]);
    }
}
