<?php $this->load->view('layout/header');?>
<?php $this->load->view('layout/navbar')?>

<style>
.blog-list-item {
  background: #1f2122;
  border-radius: 16px;
  overflow: hidden;
  display: flex;
  align-items: flex-start;
  margin-bottom: 30px; /* more gap between items */
  transition: all 0.3s ease-in-out;
  border: 1px solid rgba(255,255,255,0.05);
  padding: 15px; /* inner breathing space */
}

.blog-list-item:hover {
  transform: translateY(-4px);
  box-shadow: 0px 8px 20px rgba(231, 94, 141, 0.3);
}

.blog-list-item img {
  width: 260px;
  height: 180px;
  object-fit: cover;
  border-radius: 10px;
  margin-right: 20px; /* gap from text */
  flex-shrink: 0;
}

.blog-list-content {
  padding: 10px 5px; /* smaller inner padding */
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.blog-list-content h5 {
  font-size: 22px;
  font-weight: 700;
  color: #fff;
  margin-bottom: 12px; /* more breathing space under title */
  transition: color 0.3s;
}
.blog-list-content h5:hover {
  color: #e75e8d;
}

.blog-list-content .card-meta {
  font-size: 14px;
  color: #bbb;
  margin-bottom: 12px; /* clear spacing */
}

.blog-list-content p {
  font-size: 15px;
  color: #ccc;
  margin-bottom: 20px; /* space before button */
  line-height: 1.7; /* better readability */
}

.blog-list-content .main-button {
  align-self: flex-start;
  background: linear-gradient(90deg, #e75e8d, #6c63ff);
  padding: 10px 20px; /* more padding for button */
  border-radius: 10px;
  font-size: 15px;
  font-weight: 600;
  color: #fff;
  text-decoration: none;
  transition: all 0.3s ease;
}
.blog-list-content .main-button:hover {
  box-shadow: 0 0 15px rgba(231, 94, 141, 0.6);
  transform: translateY(-2px);
}

/* Responsive Fix */
@media (max-width: 768px) {
  .blog-list-item {
    flex-direction: column;
    padding: 12px;
  }
  .blog-list-item img {
    width: 100%;
    height: 220px;
    margin: 0 0 15px 0;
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
                <h4>Blogs</h4>
              </div>
            </div>
           
          </div>

          <div class="row">
            <!-- Blog Card -->
            <?php foreach($blogs as $blog): ?>
  <div class="col-lg-12">
    <div class="blog-list-item">
      <img src="<?= base_url('storage/blog_image/'.$blog->blog_image); ?>" 
           alt="<?= $blog->title; ?>">
      <div class="blog-list-content">
        <div>
          <h5><?= $blog->title; ?></h5>
          <p class="card-meta">
            <i class="fa fa-calendar"></i> 
            <?= date("M d, Y", strtotime($blog->create_date)); ?> &nbsp; | &nbsp; 
            <i class="fa fa-user"></i> <?= !empty($blog->name) ? $blog->name : "Anonymous..." ?>
          </p>
          <p><?= substr(strip_tags($blog->content), 0, 150); ?>...</p>
        </div>
        <a href="<?= base_url('blog-detail/'.$blog->id); ?>" class="main-button">Read More</a>
      </div>
    </div>
  </div>
<?php endforeach; ?>




            <!-- If no blogs -->
            <?php if(empty($blogs)): ?>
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