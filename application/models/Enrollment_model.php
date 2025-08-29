<?php
class Enrollment_model extends CI_Model {
    
    public function add_enrollment($data) {
        return $this->db->insert('enrollments', $data);
    }
    
    public function check_enrollment($user_id, $section_id) {
        $this->db->where('user_id', $user_id);
        $this->db->where('section_id', $section_id);
        $query = $this->db->get('enrollments');
        return $query->row_array();
    }
    
    public function get_user_enrollments($user_id) {
        $this->db->select('enrollments.*, sections.name as section_name');
        $this->db->from('enrollments');
        $this->db->join('sections', 'sections.id = enrollments.section_id');
        $this->db->where('enrollments.user_id', $user_id);
        return $this->db->get()->result_array();
    }
}