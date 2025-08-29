<?php
class Coach_model extends CI_Model {
    
    public function get_all_coaches() {
        $this->db->select('*');
        $this->db->from('coaches');
        $this->db->order_by('full_name', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }
    
    public function get_coach_gallery($coach_id) {
        $this->db->select('gallery');
        $this->db->where('id', $coach_id);
        $query = $this->db->get('coaches');
        $result = $query->row_array();
        return json_decode($result['gallery'] ?? '[]', true);
    }
}
?>