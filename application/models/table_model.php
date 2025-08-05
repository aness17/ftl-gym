<?php
defined('BASEPATH') or exit('No direct script access allowed');

class table_model extends CI_Model
{
    public function getListRoomMeeting()
    {
        $this->db->select('*');
        $this->db->join('meeting_room B', 'A.id_room = B.id_room');
        $this->db->join('t_unit C', 'C.id_unit = A.unit');
        return $this->db->get('book_room as A')->result_array();
    }
    public function getListRoom()
    {
        return $this->db->get('meeting_room')->result_array();
    }
    public function getListUnit()
    {
        return $this->db->get('t_unit')->result_array();
    }
}
