<?php
class User_model extends CI_Model {
    
    public function create_user($data) {
        $this->db->insert('users', $data);
        return $this->db->insert_id();
    }
    
    public function update_user($user_id, $data) {
        $this->db->where('id', $user_id);
        $this->db->update('users', $data);
        return $this->db->affected_rows();
    }
    
    public function delete_user($user_id) {
        $this->db->where('id', $user_id);
        $this->db->delete('users');
        return $this->db->affected_rows();
    }
    
    public function get_user_by_email($email) {
        $this->db->where('email', $email);
        return $this->db->get('users')->row_array();
    }
    
    public function get_user_profile($user_id) {
        $this->db->select('
            users.*, 
            user_profiles.phone, 
            user_profiles.address, 
            user_profiles.emergency_contact, 
            user_profiles.medical_info, 
            user_profiles.avatar_path,
            coach_profiles.specialization,
            coach_profiles.experience,
            coach_profiles.education,
            coach_profiles.certificates,
            coach_profiles.work_schedule
        ');
        $this->db->from('users');
        $this->db->join('user_profiles', 'user_profiles.user_id = users.id', 'left');
        $this->db->join('coach_profiles', 'coach_profiles.user_id = users.id', 'left');
        $this->db->where('users.id', $user_id);
        
        $query = $this->db->get();
        return $query->row_array();
    }
    
    public function get_children($parent_id) {
        $this->db->select('*');
        $this->db->from('users');
        $this->db->where('parent_id', $parent_id);
        $this->db->where('is_active', 1);
        $this->db->order_by('age', 'ASC');
        
        $query = $this->db->get();
        return $query->result_array();
    }
    
    public function get_user_enrollments($user_id) {
        $this->db->select('enrollments.*, sections.name as section_name, coaches.full_name as coach_name');
        $this->db->from('enrollments');
        $this->db->join('sections', 'sections.id = enrollments.section_id');
        $this->db->join('coaches', 'coaches.id = sections.coach_id', 'left');
        $this->db->where('enrollments.user_id', $user_id);
        return $this->db->get()->result_array();
    }
}