<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Register_m extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
    }

    /**
     * Register a new user with country, state, city
     */
    public function register_user_in_db($name, $email, $password_hashed, $country_id, $state_id, $city_id, $create_date, $create_time)
    {
        $data = array(
            'name'       => $name,
            'email'      => $email,
            'password'   => $password_hashed,
            'country_id' => $country_id,
            'state_id'   => $state_id,
            'city_id'    => $city_id,
            'create_date'=> $create_date,
            'create_time'=> $create_time
        );

        return $this->db->insert('users', $data) ? 1 : 0;
    }

    /**
     * Check email and login
     */
    public function check_email_in_db($email)
    {
        $user = $this->db->where('email', $email)->get('users')->row();
        $password = $this->input->post('password');
        // var_dump($user); die;
        if (!empty($user)) {
            if (password_verify($password, $user->password)) {
                $this->session->set_userdata([
                    'user_id'    => $user->id,
                    'name'       => $user->name,
                    'email'      => $user->email,
                    'country_id' => $user->country_id,
                    'state_id'   => $user->state_id,
                    'city_id'    => $user->city_id
                ]);
                return true;
            }
        }
        return false;
    }

    /**
     * Logout user
     */
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('goldwings');
    }
}
