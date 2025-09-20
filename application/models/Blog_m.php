<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog_m extends CI_Model {

  public function get_user_blogs($user_id) {
        $result = $this->db->where('user_id', $user_id)
                        ->order_by('create_date', 'DESC')
                        ->get('blogs')
                        ->result();

                        // print_r($result); die;
                        return $result;
    }


  public function get_blogs() {
                       $this->db->select('blogs.*, users.name');
                        $this->db->from('blogs');
                        $this->db->join('users', 'users.id = blogs.user_id', 'left');
              $result = $this->db->get()->result();
              // echo $this->db->last_query(); die;

                                          // print_r($result); die;
                                          return $result;
                      }


    public function get_blog_by_id($id) {
        $this->db->select('blogs.*, users.name as author_name');
        $this->db->from('blogs');
        $this->db->join('users', 'users.id = blogs.user_id', 'left');
        $this->db->where('blogs.id', $id);
        return $this->db->get()->row(); // return single row
    }

	
}
