<?php
class Section_model extends CI_Model {
    
    public function get_all() {
        $this->db->select('sections.*, coaches.full_name as coach_name');
        $this->db->join('coaches', 'coaches.id = sections.coach_id', 'left');
        return $this->db->get('sections')->result_array();
    }
    
    public function get_by_id($id) {
        $this->db->where('sections.id', $id);
        $this->db->join('coaches', 'coaches.id = sections.coach_id', 'left');
        return $this->db->get('sections')->row_array();
    }
    public function get_all_sections() {
        $this->db->select('sections.*, coaches.full_name as coach_name');
        $this->db->join('coaches', 'coaches.id = sections.coach_id', 'left');
        $this->db->order_by('sections.name', 'ASC');
        return $this->db->get('sections')->result_array();
    }
    public function get_section_by_id($id) {
        $this->db->select('sections.*, coaches.full_name as coach_name');
        $this->db->from('sections');
        $this->db->join('coaches', 'coaches.id = sections.coach_id', 'left');
        $this->db->where('sections.id', $id);
        return $this->db->get()->row_array();
    }
}
?>