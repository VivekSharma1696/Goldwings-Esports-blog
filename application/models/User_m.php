<?php
class User_m extends CI_Model {

    // public function get_user_by_id($id) {
    //     return $this->db->where('id', $id)->get('users')->row();
    // }

    public function get_user_by_id($user_id)
    {
        return $this->db
            ->select(
                'u.id, u.name, u.email, u.password, ' .
                'u.country_id, u.state_id, u.city_id, ' .
                'c.name as country_name, s.name as state_name, ci.city as city_name'
            )
            ->from('users u')
            ->join('countries c', 'c.id = u.country_id', 'left')
            ->join('states s',    's.id = u.state_id',    'left')
            ->join('cities ci',   'ci.id = u.city_id',    'left')
            ->where('u.id', $user_id)
            ->get()
            ->row();
            // print_r($vs); die;
    }

    public function update_user($id, $data) {
        return $this->db->where('id', $id)->update('users', $data);
    }
}
