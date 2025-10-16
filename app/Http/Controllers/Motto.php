<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Motto extends Controller
{
    public function neypesMotto(){return view('neypes-motto');}
    public function neypesAbout() { return view('neypes-about'); }
    public function neypesEduc() { return view('neypes-educ'); }
    public function neypesSkill() { return view('neypes-skill'); }
    public function neypes() { return view('neypes'); }
    
    public function casipitMotto(){return view('casipit-motto');}
    public function casipitAbout() { return view('casipit-about'); }
    public function casipitEduc() { return view('casipit-educ'); }
    public function casipitSkill() { return view('casipit-skill'); }
    public function casipit() { return view('casipit'); }

    public function welcome() { return view('welcome'); }
}
