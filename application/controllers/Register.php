<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Register extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'form']);
        $this->load->library('session');
    }

    // Show registration form
    public function index() {
        $data['countries'] = $this->db->select('id, name')
                                    ->from('countries')
                                      ->order_by('name')
                                      ->get()
                                      ->result();
        $this->load->view('auth/register', $data);
    }

    // AJAX: get states by country_id
    public function get_states() {
        $country_id = $this->input->get('country_id', true);
        if (!$country_id) {
            echo json_encode([]);
            return;
        }

        $this->db->select('id, name');
        $this->db->from('states');
        $this->db->where('country_id', (int)$country_id);
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get();

        echo json_encode($query->result_array());
    }

    // AJAX: get cities by state_id
    public function get_cities() {
        header('Content-Type: application/json');
        $state_id = $this->input->get('state_id', true);
        if (!$state_id) {
            echo json_encode([]);
            return;
        }

        $this->db->select('id, city');
        $this->db->from('cities');
        $this->db->where('state_id', (int)$state_id);
        $this->db->order_by('city', 'ASC');
        $query = $this->db->get();

        echo json_encode($query->result_array());
    }

    // Register user
    public function register_user() {
        $name     = $this->input->post('name', true);
        $email    = $this->input->post('email', true);
        $password = $this->input->post('password', true);
        $country  = $this->input->post('country', true);
        $state    = $this->input->post('state', true);
        $city     = $this->input->post('city', true);

        $create_date = date('Y-m-d');
        $create_time = date('H:i:s');

        // Basic validation
        if (!$name || !$email || !$password || !$country || !$state || !$city) {
            $this->session->set_flashdata('error', 'Please fill all required fields.');
            redirect('register');
            return;
        }

        $password_hashed = password_hash($password, PASSWORD_DEFAULT);

        $this->load->model('register_m');

        // You can modify your model to accept country & state too
        $inserted = $this->register_m->register_user_in_db(
            $name,
            $email,
            $password_hashed,
            $country,
            $state,
            $city,
            $create_date,
            $create_time
        );

        if ($inserted == 1) {
            $this->session->set_flashdata('success', 'Registered successfully');
            redirect('login');
        } else {
            $this->session->set_flashdata('error', 'Error....');
            redirect('register');
        }
    }
}
