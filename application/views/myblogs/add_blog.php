<?php $this->load->view('layout/header');?>
<?php $this->load->view('layout/navbar')?>

<style>

  .navbar {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  z-index: 9999;  /* ensures it stays on top */
}

.create-blog-form {
  background: #1f2122;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0px 5px 20px rgba(0,0,0,0.5);
}

.create-blog-form h4 {
  color: #fff;
  margin-bottom: 20px;
  font-weight: 600;
}

.create-blog-form label {
  color: #ccc;
  margin-bottom: 6px;
  display: block;
  font-size: 14px;
}

.create-blog-form input,
.create-blog-form textarea {
  width: 100%;
  padding: 12px;
  background: #2b2d2e;
  border: 1px solid #444;
  border-radius: 8px;
  color: #fff;
  font-size: 14px;
  margin-bottom: 15px;
  transition: 0.3s ease;
}

.create-blog-form input:focus,
.create-blog-form textarea:focus {
  outline: none;
  border-color: #e75e8d;
  box-shadow: 0px 0px 10px rgba(231, 94, 141, 0.4);
}

.create-blog-form textarea {
  resize: vertical;
  min-height: 150px;
}

.submit-btn {
  background: linear-gradient(90deg, #e75e8d, #6c63ff);
  border: none;
  padding: 12px 25px;
  border-radius: 10px;
  color: #fff;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s ease;
}

.submit-btn:hover {
  box-shadow: 0 0 15px rgba(231, 94, 141, 0.7);
  transform: translateY(-2px);
}
</style>


<div class="container">
  <div class="row">
    <div class="col-lg-12">
      <div class="page-content">

        <!-- ***** Create Blog Form Start ***** -->
        <div class="create-blog-form mt-5">
          <h4><em>Create</em> New Blog</h4>

          <form action="<?= base_url('add-blog/') . $this->session->userdata('user_id'); ?>" method="post" enctype="multipart/form-data">
            
            <div class="mb-3">
              <label for="title">Blog Title</label>
              <input type="text" name="title" id="title" placeholder="Enter blog title" >
            </div>

            <div class="mb-3">
              <label for="blog_image">Upload Blog Image</label>
              <input type="file" name="blog_image" id="blog_image" accept="image/*" >
            </div>

            <div class="mb-3">
              <label for="content">Blog Content</label>
              <textarea name="content" id="content" placeholder="Write your blog content..." ></textarea>
            </div>

            <button type="submit" class="submit-btn">Publish Blog</button>
          </form>
        </div>
        <!-- ***** Create Blog Form End ***** -->

      </div>
    </div>
  </div>
</div>


<?php $this->load->view('layout/footer');?>