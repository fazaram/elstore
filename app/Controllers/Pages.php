<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function help()
    {
        return view('pages/bantuan', ['title' => "Bantuan - EL's Store"]);
    }
}