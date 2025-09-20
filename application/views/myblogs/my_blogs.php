<?php $this->load->view('layout/header');?>
<?php $this->load->view('layout/navbar')?>

<style>
.blog-section .row {
  display: flex;
  flex-wrap: wrap;
}

.blog-card {
  background: #1f2122;
  border-radius: 12px;
  overflow: hidden;
  transition: all 0.3s ease-in-out;
  display: flex;
  flex-direction: column;
  height: 100%;
}

.blog-card img {
  border-bottom: 3px solid #e75e8d;
  height: 200px;
  object-fit: cover;
  width: 100%;
}

.blog-card:hover {
  transform: translateY(-5px);
  box-shadow: 0px 5px 15px rgba(231, 94, 141, 0.4);
}

.card-body {
  padding: 15px;
  flex: 1;
  display: flex;
  flex-direction: column;
}

.card-title {
  font-size: 18px;
  font-weight: 600;
  color: #fff;
}

.card-meta {
  font-size: 13px;
  color: #aaa;
  margin-bottom: 10px;
}

.card-text {
  font-size: 14px;
  color: #ccc;
  margin-bottom: 15px;
  flex-grow: 1;
}

.card-body .main-button {
  align-self: flex-start;
}

.create-blog-btn {
  background: linear-gradient(90deg, #e75e8d, #6c63ff);
  color: #fff;
  padding: 10px 20px;
  border-radius: 10px;
  font-weight: 600;
  text-decoration: none;
  transition: 0.3s ease;
}
.create-blog-btn:hover {
  box-shadow: 0 0 15px rgba(231, 94, 141, 0.7);
  transform: translateY(-2px);
}

.alert-danger {
      background: rgba(231, 94, 141, 0.08);
      border: 1px solid #e75e8d;
      color: #ff4d88;
      font-weight: 500;
      border-radius: 10px;
      padding: 12px 15px;
      box-shadow: 0 0 12px rgba(231, 94, 141, 0.4);
      animation: fadeInDown 0.5s ease;
    }

    .alert-success {
      background: rgba(0, 255, 170, 0.08);
      border: 1px solid #00ffaa;
      color: #00ffaa;
      font-weight: 500;
      border-radius: 10px;
      padding: 12px 15px;
      box-shadow: 0 0 12px rgba(0, 255, 170, 0.4);
      animation: fadeInDown 0.5s ease;
    }


  @keyframes fadeInDown {
    from {
      opacity: 0;
      transform: translateY(-15px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

</style>

<div class="container">
  <div class="row">
    <div class="col-lg-12">
      <div class="page-content">

        <!-- ***** My Blogs Section Start ***** -->
        <div class="blog-section mt-2">
          <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger mb-2" role="alert">
              <?php echo $this->session->flashdata('error') ?>
            </div>
          <?php endif; ?>
          <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success mb-2" role="alert">
              <?php echo $this->session->flashdata('success') ?>
            </div>
          <?php endif; ?>
          <div class="row mb-4">
            <div class="col-lg-6">
              <div class="heading-section">
                <h4><em>My</em> Blogs</h4>
              </div>
            </div>
            <div class="col-lg-6 text-end">
              <a href="<?= base_url('add-view') ; ?>" class="create-blog-btn">+ Add Blog</a>
            </div>
          </div>

          <div class="row">
            <!-- Blog Card -->
            <?php foreach($my_blogs as $blog): ?>
  <div class="col-lg-4 col-md-6 mb-4 d-flex">
    <div class="card blog-card shadow-sm w-100">
      <img src="<?= base_url('storage/blog_image/'.$blog->blog_image); ?>" 
           class="card-img-top" 
           alt="<?= $blog->title; ?>">
      <div class="card-body">
        <h5 class="card-title"><?= $blog->title; ?></h5>
        <p class="card-meta">
          <i class="fa fa-calendar"></i> 
          <?= date("M d, Y", strtotime($blog->create_date)); ?> &nbsp; | &nbsp; 
          <i class="fa fa-user"></i> <?= $this->session->userdata('name'); ?>
        </p>
        <p class="card-text">
          <?= substr($blog->content, 0, 100); ?>...
        </p>
        <a href="<?= base_url('blog-details/'.$blog->id); ?>" class="main-button">Read More</a>
      </div>
    </div>
  </div>
<?php endforeach; ?>


            <!-- If no blogs -->
            <?php if(empty($my_blogs)): ?>
              <div class="col-lg-12 text-center mt-4">
                <p style="color:#aaa;">You haven't created any blogs yet.</p>
              </div>
            <?php endif; ?>
          </div>
        </div>
        <!-- ***** My Blogs Section End ***** -->

      </div>
    </div>
  </div>
</div>


<?php $this->load->view('layout/footer');?>