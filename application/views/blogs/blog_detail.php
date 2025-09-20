<?php $this->load->view('layout/header');?>
<?php $this->load->view('layout/navbar')?>

<style>
.blog-details {
  background: #1f2122;
  border-radius: 16px;
  padding: 30px;
  margin-top: 20px;
  color: #fff;
  box-shadow: 0px 8px 20px rgba(231, 94, 141, 0.3);
}
.blog-details h2 {
  font-size: 28px;
  font-weight: 700;
  margin-bottom: 15px;
  color: #fff;
}
.blog-details .meta {
  font-size: 14px;
  color: #bbb;
  margin-bottom: 20px;
}
.blog-details img {
  width: 100%;
  max-height: 400px;
  object-fit: cover;
  border-radius: 12px;
  margin-bottom: 20px;
  border: 2px solid #e75e8d;
}
.blog-details p {
  font-size: 16px;
  line-height: 1.8;
  color: #ddd;
}
.back-btn {
  display: inline-block;
  margin-top: 20px;
  background: linear-gradient(90deg, #e75e8d, #6c63ff);
  padding: 10px 20px;
  border-radius: 10px;
  font-weight: 600;
  color: #fff;
  text-decoration: none;
}
.back-btn:hover {
  box-shadow: 0px 0px 15px rgba(231, 94, 141, 0.7);
}
</style>

<div class="container">
  <div class="row">
    <div class="col-lg-10 offset-lg-1">
      <div class="blog-details">
        <h2><?= $blog->title; ?></h2>
        <div class="meta">
          <i class="fa fa-calendar"></i> <?= date("M d, Y", strtotime($blog->create_date)); ?> 
          &nbsp; | &nbsp; 
          <i class="fa fa-user"></i> <?= !empty($blog->author_name) ? $blog->author_name : "Anonymous"; ?>
        </div>
        <img src="<?= base_url('storage/blog_image/'.$blog->blog_image); ?>" alt="<?= $blog->title; ?>">
        <p><?= nl2br($blog->content); ?></p>

        <a href="<?= base_url('blogs'); ?>" class="back-btn">← Back to Blogs</a>
      </div>
    </div>
  </div>
</div>

<?php $this->load->view('layout/footer');?>
