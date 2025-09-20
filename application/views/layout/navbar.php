  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <!-- ***** Logo Start ***** -->
                    <a href="<?= base_url('goldwings'); ?>" class="logo">
                        <img src="assets/images/logo_g.png" alt="">
                    </a>
                    <!-- ***** Logo End ***** -->
                    <!-- ***** Search End ***** -->
                    <div class="search-input">
                      <form id="search" action="#">
                        <input type="text" placeholder="Type Something" id='searchText' name="searchKeyword" onkeypress="handle" />
                        <i class="fa fa-search"></i>
                      </form>
                    </div>
                    <!-- ***** Search End ***** -->
                    <!-- ***** Menu Start ***** -->
                    <ul class="nav">
  <li>
    <a href="<?= base_url('goldwings'); ?>" 
       class="<?= ($this->uri->segment(1) == 'goldwings' || $this->uri->segment(1) == '') ? 'active' : '' ?>">
       Home
    </a>
  </li>

  <li>
    <a href="<?= base_url('blogs'); ?>" 
       class="<?= ($this->uri->segment(1) == 'blogs') ? 'active' : '' ?>">
       Blogs
    </a>
  </li>

  <?php if($this->session->userdata('user_id')){ ?>
    <li>
      <a href="<?= base_url('my-blogs/'.$this->session->userdata('user_id')); ?>" 
         class="<?= ($this->uri->segment(1) == 'my-blogs') ? 'active' : '' ?>">
         My Blogs
      </a>
    </li>
    <li>
      <a href="<?= base_url('logout'); ?>" 
         class="<?= ($this->uri->segment(1) == 'logout') ? 'active' : '' ?>">
         Logout
      </a>
    </li>
  <?php }else{ ?>
    <li>
      <a href="<?= base_url('login'); ?>" 
         class="<?= ($this->uri->segment(1) == 'login') ? 'active' : '' ?>">
         Login
      </a>
    </li>
  <?php }?>

  <li>
    <a href="<?= base_url('profile'); ?>" 
       class="<?= ($this->uri->segment(1) == 'profile') ? 'active' : '' ?>">
       Profile 
       <img src="<?= base_url('assets/images/profile-header.jpg'); ?>" alt="">
    </a>
  </li>
</ul>
 
                    <a class='menu-trigger'>
                        <span>Menu</span>
                    </a>
                    <!-- ***** Menu End ***** -->
                </nav>
            </div>
        </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->