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
  flex-direction: column; /* allows body to stretch */
  height: 100%; /* makes all cards equal */
}

.blog-card img {
  border-bottom: 3px solid #e75e8d;
  height: 200px; /* fixed image height */
  object-fit: cover; /* crop instead of stretching */
  width: 100%;
}

.blog-card:hover {
  transform: translateY(-5px);
  box-shadow: 0px 5px 15px rgba(231, 94, 141, 0.4);
}

.card-body {
  padding: 15px;
  flex: 1; /* makes all bodies equal height */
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
  flex-grow: 1; /* pushes button down */
}

.card-body .main-button {
  align-self: flex-start; /* keeps button at bottom */
}


</style>  
  
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="page-content">

          <!-- ***** Banner Start ***** -->
          <div class="main-banner">
            <div class="row">
              <div class="col-lg-7">
                <div class="header-text">
                  <h6>Welcome To Goldwings</h6>
                  <h4><em>Check Out</em> Our Popular Blogs Here</h4>
                  <div class="main-button">
                    <a href="browse.html">Click Now</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- ***** Banner End ***** -->

          <!-- ***** Most Popular Start ***** -->
          <!-- <div class="most-popular">
            <div class="row">
              <div class="col-lg-12">
                <div class="heading-section">
                  <h4><em>Most Popular</em> Right Now</h4>
                </div>
                <div class="row">
                  <div class="col-lg-3 col-sm-6">
                    <div class="item">
                      <img src="assets/images/popular-01.jpg" alt="">
                      <h4>Fortnite<br><span>Sandbox</span></h4>
                      <ul>
                        <li><i class="fa fa-star"></i> 4.8</li>
                        <li><i class="fa fa-download"></i> 2.3M</li>
                      </ul>
                    </div>
                  </div>
                  <div class="col-lg-3 col-sm-6">
                    <div class="item">
                      <img src="assets/images/popular-02.jpg" alt="">
                      <h4>PubG<br><span>Battle S</span></h4>
                      <ul>
                        <li><i class="fa fa-star"></i> 4.8</li>
                        <li><i class="fa fa-download"></i> 2.3M</li>
                      </ul>
                    </div>
                  </div>
                  <div class="col-lg-3 col-sm-6">
                    <div class="item">
                      <img src="assets/images/popular-03.jpg" alt="">
                      <h4>Dota2<br><span>Steam-X</span></h4>
                      <ul>
                        <li><i class="fa fa-star"></i> 4.8</li>
                        <li><i class="fa fa-download"></i> 2.3M</li>
                      </ul>
                    </div>
                  </div>
                  <div class="col-lg-3 col-sm-6">
                    <div class="item">
                      <img src="assets/images/popular-04.jpg" alt="">
                      <h4>CS-GO<br><span>Legendary</span></h4>
                      <ul>
                        <li><i class="fa fa-star"></i> 4.8</li>
                        <li><i class="fa fa-download"></i> 2.3M</li>
                      </ul>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="item">
                      <div class="row">
                        <div class="col-lg-6 col-sm-6">
                          <div class="item inner-item">
                            <img src="assets/images/popular-05.jpg" alt="">
                            <h4>Mini Craft<br><span>Legendary</span></h4>
                            <ul>
                              <li><i class="fa fa-star"></i> 4.8</li>
                              <li><i class="fa fa-download"></i> 2.3M</li>
                            </ul>
                          </div>
                        </div>
                        <div class="col-lg-6 col-sm-6">
                          <div class="item">
                            <img src="assets/images/popular-06.jpg" alt="">
                            <h4>Eagles Fly<br><span>Matrix Games</span></h4>
                            <ul>
                              <li><i class="fa fa-star"></i> 4.8</li>
                              <li><i class="fa fa-download"></i> 2.3M</li>
                            </ul>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-3 col-sm-6">
                    <div class="item">
                      <img src="assets/images/popular-07.jpg" alt="">
                      <h4>Warface<br><span>Max 3D</span></h4>
                      <ul>
                        <li><i class="fa fa-star"></i> 4.8</li>
                        <li><i class="fa fa-download"></i> 2.3M</li>
                      </ul>
                    </div>
                  </div>
                  <div class="col-lg-3 col-sm-6">
                    <div class="item">
                      <img src="assets/images/popular-08.jpg" alt="">
                      <h4>Warcraft<br><span>Legend</span></h4>
                      <ul>
                        <li><i class="fa fa-star"></i> 4.8</li>
                        <li><i class="fa fa-download"></i> 2.3M</li>
                      </ul>
                    </div>
                  </div>
                  <div class="col-lg-12">
                    <div class="main-button">
                      <a href="browse.html">Discover Popular</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div> -->

          <!-- ***** Blog Section Start ***** -->
<div class="blog-section mt-5">
  <div class="row">
    <div class="col-lg-12">
      <div class="heading-section">
        <h4><em>Latest</em> Blog Posts</h4>
      </div>
    </div>

    <!-- Blog Card -->
   <div class="col-lg-4 col-md-6 mb-4 d-flex">
  <div class="card blog-card shadow-sm w-100">
    <img src="assets/images/popular-01.jpg" class="card-img-top" alt="Fortnite Blog">
    <div class="card-body">
      <h5 class="card-title">Fortnite Championship 2025</h5>
      <p class="card-meta">
        <i class="fa fa-calendar"></i> Aug 28, 2025 &nbsp; | &nbsp; 
        <i class="fa fa-user"></i> Admin
      </p>
      <p class="card-text">
        Fortnite continues to dominate esports with its high-octane tournaments and massive prize pools. Here’s everything you need to know about the upcoming season...
      </p>
      <a href="blog-details.html" class="main-button">Read More</a>
    </div>
  </div>
</div>

    <!-- End Blog Card -->

    <!-- Duplicate more cards as needed -->
    <div class="col-lg-4 col-md-6 mb-4">
      <div class="card blog-card shadow-sm">
        <img src="assets/images/popular-02.jpg" class="card-img-top" alt="PUBG Blog">
        <div class="card-body">
          <h5 class="card-title">PUBG Esports Rising</h5>
          <p class="card-meta">
            <i class="fa fa-calendar"></i> Aug 25, 2025 &nbsp; | &nbsp; 
            <i class="fa fa-user"></i> John Doe
          </p>
          <p class="card-text">
            The PUBG scene is heating up with new pro teams entering the space and huge international tournaments lined up this year...
          </p>
          <a href="blog-details.html" class="main-button">Read More</a>
        </div>
      </div>
    </div>

    <!-- Blog button -->
    <div class="col-lg-12">
      <div class="main-button text-center mt-4">
        <a href="blogs.html">View All Blog Posts</a>
      </div>
    </div>
  </div>
</div>
<!-- ***** Blog Section End ***** -->

          <!-- ***** Most Popular End ***** -->

          <!-- ***** Gaming Library Start ***** -->
          <div class="gaming-library">
            <div class="col-lg-12">
              <div class="heading-section">
                <h4><em>Your Gaming</em> Library</h4>
              </div>
              <div class="item">
                <ul>
                  <li><img src="assets/images/game-01.jpg" alt="" class="templatemo-item"></li>
                  <li><h4>Dota 2</h4><span>Sandbox</span></li>
                  <li><h4>Date Added</h4><span>24/08/2036</span></li>
                  <li><h4>Hours Played</h4><span>634 H 22 Mins</span></li>
                  <li><h4>Currently</h4><span>Downloaded</span></li>
                  <li><div class="main-border-button border-no-active"><a href="#">Donwloaded</a></div></li>
                </ul>
              </div>
              <div class="item">
                <ul>
                  <li><img src="assets/images/game-02.jpg" alt="" class="templatemo-item"></li>
                  <li><h4>Fortnite</h4><span>Sandbox</span></li>
                  <li><h4>Date Added</h4><span>22/06/2036</span></li>
                  <li><h4>Hours Played</h4><span>740 H 52 Mins</span></li>
                  <li><h4>Currently</h4><span>Downloaded</span></li>
                  <li><div class="main-border-button"><a href="#">Donwload</a></div></li>
                </ul>
              </div>
              <div class="item last-item">
                <ul>
                  <li><img src="assets/images/game-03.jpg" alt="" class="templatemo-item"></li>
                  <li><h4>CS-GO</h4><span>Sandbox</span></li>
                  <li><h4>Date Added</h4><span>21/04/2036</span></li>
                  <li><h4>Hours Played</h4><span>892 H 14 Mins</span></li>
                  <li><h4>Currently</h4><span>Downloaded</span></li>
                  <li><div class="main-border-button border-no-active"><a href="#">Donwloaded</a></div></li>
                </ul>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="main-button">
                <a href="profile.html">View Your Library</a>
              </div>
            </div>
          </div>
          <!-- ***** Gaming Library End ***** -->
        </div>
      </div>
    </div>
  </div>