<?php

namespace App\Controllers;

class Contacts extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Контакты',
            'address' => 'г. Москва, ул. Спортивная, 123',
            'phone' => '+7 (123) 456-78-90',
            'email' => 'info@sportschool.ru'
        ];
        
        return view('contacts', $data);
    }
    
    public function send()
    {
        // Здесь будет обработка формы обратной связи
    }
}
?>