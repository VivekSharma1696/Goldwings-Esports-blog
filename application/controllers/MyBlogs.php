<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MyBlogs extends CI_Controller {

	public function index($user_id = NULL)
	{
		// $this->load->view('myblogs/my_blogs');
    // echo $user_id; die;
    $this->load->database();
    $this->load->model('blog_m');
        // fetch blogs created by this user
        $data['my_blogs'] = $this->blog_m->get_user_blogs($user_id);

        // load view with $my_blogs
        $this->load->view('myblogs/my_blogs', $data);
	}

  public function add_view()
  {
    $this->load->view('myblogs/add_blog');
  }

  public function add_blog($user_id = null)
  {
    // print_r($_POST); die;
      // Collect text fields
      $title   = $this->input->post('title');
      $content = $this->input->post('content');

      $file_name = null; // Default in case no file is uploaded

      // Check if image uploaded
      if (!empty($_FILES['blog_image']['name'])) {

          $config['upload_path']   = './storage/blog_image';
          $config['allowed_types'] = 'jpg|jpeg|png';
          $config['max_size']      = 2048; // 2MB
          $config['file_name']     = time() . '_' . $_FILES['blog_image']['name'];

          $this->load->library('upload', $config);

          if ($this->upload->do_upload('blog_image')) {
              $uploadData = $this->upload->data();
              $file_name = $uploadData['file_name']; // final stored file
          } else {
              // Upload failed → show error
              $error = $this->upload->display_errors();
              $this->session->set_flashdata('error', $error);
              redirect('add-blog/' . $user_id);
              return;
          }
      }
      $this->load->database();
      // Save blog into DB (example with model)
      $data = [
          'user_id'    => $user_id,
          'title'      => $title,
          'content'    => $content,
          'blog_image'      => $file_name,
          'create_date'=> date('Y-m-d'),
          'create_time'=> date('H:i:s')
      ];

        $result = $this->db->insert('blogs', $data);

      // Success message
      $this->session->set_flashdata('success', 'Blog created successfully!');
      redirect('my-blogs/' . $this->session->userdata('user_id'));
  }


}
