<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        return view('index');
    }
    public function ourJourney(){
        return view('whoAreWe.ourJourney');
    }
    public function contact(){
        return view('contact.contact');
    }
    public function mediPro(){
        return view('services.mediPro');
    }
    public function dmr(){
        return view('services.dmr');
    }
    public function orci(){
        return view('services.orci');
    }
    public function choose_team(){
        return view('career.choose_team');
    }
    public function insight_Corner(){
        return view('insight_Corner');
    }
    public function career_page(){
        return view('career.career_page');
    }
    public function career_details(){
        return view('career.career_details');
    }
    public function feedback(){
        return view('contact.feedback');
    }
}
