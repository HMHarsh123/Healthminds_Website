<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function login()
    {
        echo Hash::make('$#HealthmindsAdmin@123#$');
        exit();
        //  echo Hash::make('$#Healthminds-training#$');
        //  exit();
        return view('admin.login');
    }
}
