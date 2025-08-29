<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('user_model');
        $this->load->library('form_validation');
    }
    
    public function register() {
        $data = [];
        
        // Если это второй шаг регистрации (родитель для ребенка)
        if ($this->session->userdata('register_child_data')) {
            $data['child_data'] = $this->session->userdata('register_child_data');
        }
        
        $this->load->view('templates/header', ['title' => 'Регистрация']);
        $this->load->view('auth/register', $data);
        $this->load->view('templates/footer');
    }
    
    public function process_register() {
        // Валидация формы
            $this->form_validation->set_rules('full_name', 'ФИО', 'required'); // Исправлено с username на full_name
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
            $this->form_validation->set_rules('password', 'Пароль', 'required|min_length[6]');
            $this->form_validation->set_rules('age', 'Возраст', 'required|numeric');
            $this->form_validation->set_rules('phone', 'Телефон', 'required');

            if ($this->form_validation->run() === FALSE) {
                $this->session->set_flashdata('errors', validation_errors());
                redirect('auth/register');
            }

            $user_data = [
                'full_name' => $this->input->post('full_name'), // Исправлено с username на full_name
                'email' => $this->input->post('email'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'age' => $this->input->post('age'),
                'phone' => $this->input->post('phone'),
                'role' => 'user',
                'created_at' => date('Y-m-d H:i:s')
            ];

        
        // Если это регистрация родителя для существующего ребенка
        if ($this->session->userdata('register_child_data')) {
            $child_data = $this->session->userdata('register_child_data');
            
            // Регистрируем родителя
            $parent_id = $this->user_model->create_user($user_data);
            
            // Обновляем ребенка, привязывая к родителю
            $this->user_model->update_user($child_data['user_id'], ['parent_id' => $parent_id]);
            
            // Очищаем сессию
            $this->session->unset_userdata('register_child_data');
            
            // Авторизуем родителя
            $this->session->set_userdata([
                'logged_in' => true,
                'user_id' => $parent_id,
                'user_email' => $user_data['email']
            ]);
            
            $this->session->set_flashdata('success', 'Регистрация завершена! Вы привязаны к ребенку.');
            redirect('profile');
        }
        
        // Обычная регистрация
        $user_id = $this->user_model->create_user($user_data);
        
        // Если пользователь младше 18 лет
        if ($user_data['age'] < 18) {
            // Сохраняем данные ребенка в сессии для регистрации родителя
            $this->session->set_userdata('register_child_data', [
                'user_id' => $user_id,
                'child_name' => $user_data['full_name'],
                'child_age' => $user_data['age']
            ]);
            
            redirect('auth/register_parent');
        }
        
        // Если взрослый - сразу авторизуем
        $this->session->set_userdata([
            'logged_in' => true,
            'user_id' => $user_id,
            'user_email' => $user_data['email']
        ]);
        
        $this->session->set_flashdata('success', 'Регистрация завершена!');
        redirect('profile');
    }
    
    public function register_parent() {
        // Проверяем, что есть данные ребенка в сессии
        if (!$this->session->userdata('register_child_data')) {
            redirect('auth/register');
        }
        
        $child_data = $this->session->userdata('register_child_data');
        $data['child_data'] = $child_data;
        
        $this->load->view('templates/header', ['title' => 'Регистрация родителя']);
        $this->load->view('auth/register_parent', $data);
        $this->load->view('templates/footer');
    }
    
    public function cancel_child_registration() {
        // Удаляем временные данные ребенка
        $child_data = $this->session->userdata('register_child_data');
        if ($child_data) {
            $this->user_model->delete_user($child_data['user_id']);
        }
        
        $this->session->unset_userdata('register_child_data');
        redirect('auth/register');
    }
     public function login() {
        $data['auth_message'] = $this->session->flashdata('auth_message');
        $data['redirect_url'] = $this->session->flashdata('redirect_url');
        
        $this->load->view('templates/header', ['title' => 'Вход в систему']);
        $this->load->view('auth/login', $data);
        $this->load->view('templates/footer');
    }
    
    public function logout() {
        $this->session->sess_destroy();
        redirect('/');
    }
    public function process_login() {
        
    // Валидация формы
    $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
    $this->form_validation->set_rules('password', 'Пароль', 'required');
    
    if ($this->form_validation->run() === FALSE) {
        $this->session->set_flashdata('errors', validation_errors());
        redirect('auth/login');
    }
    
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        // Проверяем пользователя в базе
        $user = $this->user_model->get_user_by_email($email);

        if ($user && password_verify($password, $user['password'])) {
            // Успешный вход
            $this->session->set_userdata([
                'logged_in' => true,
                'user_id' => $user['id'],
                'user_email' => $user['email'],
                'user_name' => $user['full_name'],
                'role' => $user['role']
            ]);

            // Редирект на страницу, с которой пришли, или на профиль
            $redirect_url = $this->session->flashdata('redirect_url') ?? '/profile';
            redirect($redirect_url);

        } else {
            // Неверные credentials
            $this->session->set_flashdata('errors', 'Неверный email или пароль');
            redirect('auth/login');
        }
    }
}