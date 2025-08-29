<?php
class Sections extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('section_model');
        $this->load->model('enrollment_model');
    }
    
    // Список всех секций
    public function index() {
        // Загрузка данных из модели
        $this->load->model('section_model');
        $data['sections'] = $this->section_model->get_all_sections();

        // Проверка авторизации
        $data['is_logged_in'] = $this->session->userdata('logged_in');

        $this->load->view('templates/header');
        $this->load->view('sections/list', $data);
        $this->load->view('templates/footer');
    }
    
    // Детали секции + форма записи
    public function view($id) {
            $this->load->model('section_model');
            $section = $this->section_model->get_section_by_id($id);

            if (empty($section)) {
                show_404();
            }

            $data['section'] = $section;

            $this->load->view('templates/header', ['title' => $section['name']]);
            $this->load->view('sections/view', $data);
            $this->load->view('templates/footer');
        }
    
    // Обработка записи
    public function enroll($section_id) {
        // Проверяем авторизацию
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }

        $user_id = $this->session->userdata('user_id');

        // Загружаем модели
        $this->load->model('enrollment_model');

        // Проверяем, не записан ли уже пользователь
        $existing_enrollment = $this->enrollment_model->check_enrollment($user_id, $section_id);

        if ($existing_enrollment) {
            $this->session->set_flashdata('error', 'Вы уже записаны в эту секцию!');
            redirect('sections');
        }

        // Создаем запись
        $enrollment_data = [
            'user_id' => $user_id,
            'section_id' => $section_id,
            'enrollment_date' => date('Y-m-d'),
            'status' => 'pending'
        ];

        if ($this->enrollment_model->add_enrollment($enrollment_data)) {
            $this->session->set_flashdata('success', 'Заявка на запись отправлена!');
        } else {
            $this->session->set_flashdata('error', 'Ошибка при записи. Попробуйте позже.');
        }

        redirect('sections');
    }
}
?>