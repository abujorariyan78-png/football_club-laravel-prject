<?php

namespace App\Http\Controllers;

use App\Models\CardPage;
use App\Models\MainPage;
use Illuminate\Http\Request;

use function Ramsey\Uuid\v1;

class PagesConroller extends Controller
{
    public function index(){
        $main=MainPage::first();
        $card=CardPage::all();
        return view('pages.index',compact('main','card'));
    }


    public function dashboard(){
        return view('pages.dashboard');
    }

    public function dashboard_main(){
        return view('pages.main_dashboard');
    }
}



