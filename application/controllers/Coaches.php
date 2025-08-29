<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Coaches extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('coach_model');
    }
    
    public function index() {
        $data['coaches'] = $this->coach_model->get_all_coaches();
        $this->load->view('templates/header', ['title' => 'Наши тренеры']);
        $this->load->view('coaches/list', $data);
        $this->load->view('templates/footer');
    }
}
?>