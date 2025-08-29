<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
    public function index()
    {
        // Данные для блока достижений
        $data['achievements'] = [
            [
                'image' => 'achievement1.jpg',
                'title' => 'Губернаторская эстафета 2025',
                'description' => '1 место в общем зачете'
            ],
            [
                'image' => 'achievement2.jpg',
                'title' => 'Кросс по пересечённой местности с преодолением препятствий «Рубежи»',
                'description' => '1 место в командном зачете'
            ],
            [
                'image' => 'achievement3.jpg',
                'title' => 'Областной чемпионат "Молодежка"',
                'description' => '1 золотая медаль и 2 бронзовых медалей'
            ]
        ];

        // Данные о лучшем тренере
        $data['best_coach'] = [
            'name' => 'Каманов Кирилл Валерьевич',
            'image' => 'coach2.jpg',
            'specialization' => 'Чемпион Европпы, тренер самбо',
            'bio' => 'Мастер спорта международного класса. Подготовил 1 чемпиона Европпы, 15 чемпионов России и более 100 чемпиона области.
            активный участник областных и всероссийских соревнований. На счету 13 прыжков с парашютом и погружение на глубину до 20 метров.',
            'experience' => '17 лет'
        ];

        $this->load->view('templates/header', ['title' => 'Главная']);
        $this->load->view('home', $data);
        $this->load->view('templates/footer');
    }
}
?>