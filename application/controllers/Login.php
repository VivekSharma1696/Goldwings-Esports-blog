<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	public function index()
	{
		$this->load->view('auth/login');
	}
	
	public function check_user()
	{
		$email = $this->input->post('email');
		$password = $this->input->post('password');

		$this->load->database();
    $this->load->model('register_m');

		$user = $this->register_m->check_email_in_db($email);
		// print_r($user); die;

		if($user){
			$this->session->set_flashdata('success', 'login successfully');
			redirect('goldwings');
		}
		else{
			$this->session->set_flashdata('error', 'Invalid Credentials');
			redirect('login');
		}

	}

	public function logout()
	{
		$this->load->database();
    $this->load->model('register_m');
		$this->register_m->logout();
	}
}
