<?php

namespace App\Controllers;

class About extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'О школе',
            'description' => 'Наша спортивная школа предлагает профессиональные тренировки для детей и взрослых.'
        ];
        
        return view('about', $data);
    }
}
?>