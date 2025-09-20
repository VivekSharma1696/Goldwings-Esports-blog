<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->model('User_m');
        $this->load->library('session');
        $this->load->helper(array('url', 'form'));
    }

    // Show profile form
    public function index() {
        $user_id = $this->session->userdata('user_id'); // from login
        if (!$user_id) {
            redirect('login'); // force login
        }

        $data['user'] = $this->User_m->get_user_by_id($user_id);
        $data['countries'] = $this->db->select('id, name')->from('countries')->order_by('name')->get()->result();
         $data['states'] = !empty($data['user']->country_id)
            ? $this->db->where('country_id', $data['user']->country_id)->get('states')->result()
            : [];
        $data['cities'] = !empty($data['user']->state_id)
            ? $this->db->where('state_id', $data['user']->state_id)->get('cities')->result()
            : [];
        $this->load->view('profile/profile', $data);
        // print_r($)
    }

    // Update profile
    public function update() {
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            redirect('login');
        }

        $updateData = array(
            // 'name'     => $this->input->post('name'),
            // 'email' => $this->input->post('email'),
            'country_id' => $this->input->post('country_id', TRUE),
            'state_id'   => $this->input->post('state_id', TRUE),
            'city_id'    => $this->input->post('city_id', TRUE)
        );

        $this->User_m->update_user($user_id, $updateData);

        // Return JSON if it's an AJAX request
    if ($this->input->is_ajax_request()) {
        echo json_encode(['status' => 'success', 'message' => 'Profile updated successfully!']);
        return;
    }
        $this->session->set_flashdata('success', 'Profile updated successfully!');
        redirect('profile');
    }
        public function get_states($country_id) {
        $states = $this->db->where('country_id', $country_id)
            ->order_by('name', 'ASC')
            ->get('states')
            ->result();
        echo json_encode($states);
    }

    // Fetch cities by state_id (AJAX)
    public function get_cities($state_id) {
        $cities = $this->db->where('state_id', $state_id)
            ->order_by('city', 'ASC')
            ->get('cities')
            ->result();
        echo json_encode($cities);
    }
}
