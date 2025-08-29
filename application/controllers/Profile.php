<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('user_model');
    }
    public function index() {
        // Проверяем авторизацию
        if (!$this->session->userdata('logged_in')) {
            // Сохраняем URL для редиректа после входа
            $this->session->set_flashdata('redirect_url', current_url());
            $this->session->set_flashdata('auth_message', 'Для просмотра профиля необходимо авторизоваться');
            redirect('auth/login');
        }
        
        $user_id = $this->session->userdata('user_id');
        $user = $this->user_model->get_user_profile($user_id);
        
        // Определяем тип профиля
        if ($user['role'] == 'coach') {
            $this->coach_profile($user);
        } elseif ($user['parent_id']) {
            $this->student_profile($user);
        } else {
            $this->parent_profile($user);
        }
    }
    
    private function student_profile($user) {
        $data['user'] = $user;
        $data['enrollments'] = $this->user_model->get_user_enrollments($user['id']);
        
        $this->load->view('templates/header', ['title' => 'Профиль ученика']);
        $this->load->view('profile/student', $data);
        $this->load->view('templates/footer');
    }
    
    private function parent_profile($user) {
        $data['user'] = $user;
        $data['children'] = $this->user_model->get_children($user['id']);
        $data['enrollments'] = $this->user_model->get_user_enrollments($user['id']);
        
        $this->load->view('templates/header', ['title' => 'Профиль родителя']);
        $this->load->view('profile/parent', $data);
        $this->load->view('templates/footer');
    }
    
    private function coach_profile($user) {
        $data['user'] = $user;
        // Здесь можно добавить логику для тренера
        
        $this->load->view('templates/header', ['title' => 'Профиль тренера']);
        $this->load->view('profile/coach', $data);
        $this->load->view('templates/footer');
    }
}
?>