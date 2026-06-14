<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }

    /*public function belajar_segment($p1, $p2, $p3)
{
echo $p1 . "<br>";
echo $p2 . "<br>";
echo $p3;
}*/

public function belajar_segment($p1, $p2, $p3)
{
$data['p1'] = $p1;
$data['p2'] = $p2;
$data['p3'] = $p3;
return view('segment_view', $data);
}

}

