<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blogs extends CI_Controller {

	public function index()
	{
		// $this->load->view('myblogs/my_blogs');
    // echo $user_id; die;
    $this->load->database();
    $this->load->model('blog_m');
        // fetch blogs created by this user
        $data['blogs'] = $this->blog_m->get_blogs();

        // load view with $my_blogs
        $this->load->view('blogs/all_blogs', $data);
	}

  public function blog_detail($id) {
    $this->load->database();
    $this->load->model('Blog_m');
    $data['blog'] = $this->Blog_m->get_blog_by_id($id);

    if (empty($data['blog'])) {
        $this->session->set_flashdata('error', 'Blog not found!');
        redirect('blogs'); // redirect to blogs list
    }

    $this->load->view('blogs/blog_detail', $data);
  }




}
