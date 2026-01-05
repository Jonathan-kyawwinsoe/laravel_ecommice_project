<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

class UserController extends Controller
{
    //user dashboard
    public function listPage()
    {
        return view('user.home.list');
    }
}
