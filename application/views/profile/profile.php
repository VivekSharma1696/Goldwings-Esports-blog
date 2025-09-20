<?php $this->load->view('layout/header'); ?>
<?php $this->load->view('layout/navbar'); ?>

<style>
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
    from { opacity: 0; transform: translateY(-15px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .profile-form {
    background: #1f2122;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 0 15px rgba(231, 94, 141, 0.2);
  }
  .profile-form label {
    color: #fff;
    font-weight: 500;
  }
  .profile-form .form-control {
    background: #2a2c2e;
    border: 1px solid #444;
    color: #fff;
    border-radius: 10px;
    padding: 10px;
  }
  .profile-form .form-control:focus {
    border-color: #e75e8d;
    outline: none;
  }
  .profile-form .form-control[readonly] {
    background: #3a3c3e;
    color: #bbb;
    cursor: not-allowed;
  }
  .main-button {
    background: linear-gradient(90deg, #e75e8d, #6c63ff);
    padding: 10px 20px;
    border-radius: 10px;
    color: #fff;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
    border: none;
  }
  .main-button:hover {
    box-shadow: 0 0 12px rgba(231, 94, 141, 0.5);
    transform: translateY(-2px);
  }
</style>

<div class="container">
  <div class="page-content">

    <div class="heading-section mb-4">
      <h4>My Profile</h4>
    </div>

    <?php if($this->session->flashdata('error')): ?>
      <div class="alert alert-danger mb-2"><?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>

    <?php if($this->session->flashdata('success')): ?>
      <div class="alert alert-success mb-2"><?= $this->session->flashdata('success') ?></div>
    <?php endif; ?>

    <!-- Ajax response messages -->
    <div id="response"></div>

    <?php if (!isset($user) || empty($user)): ?>
      <div class="alert alert-danger">User data not available. Please log in again.</div>
    <?php else: ?>

    <form method="post" action="<?= base_url('profile-update'); ?>" id="profileForm" class="profile-form">

      <div class="form-group mb-3">
        <label>Name</label>
        <input type="text" class="form-control"
               value="<?= html_escape($user->name ?? '') ?>" readonly>
      </div>

      <div class="form-group mb-3">
        <label>Email</label>
        <input type="email" class="form-control"
               value="<?= html_escape($user->email ?? '') ?>" readonly>
      </div>

      <!-- Country Dropdown -->
      <div class="form-group mb-3">
        <label for="country">Country</label>
        <select class="form-control" id="country" name="country_id">
          <option value="">-- Select Country --</option>
          <?php if (!empty($countries)) : ?>
            <?php foreach ($countries as $country) : ?>
              <option value="<?= $country->id ?>"
                <?= ($country->id == ($user->country_id ?? set_value('country_id'))) ? 'selected' : '' ?>>
                <?= $country->name ?>
              </option>
            <?php endforeach; ?>
          <?php else : ?>
            <option value="">No countries found</option>
          <?php endif; ?>
        </select>
      </div>

      <!-- State Dropdown -->
      <div class="form-group mb-3">
        <label for="state">State</label>
        <select class="form-control" id="state" name="state_id">
          <option value="">-- Select State --</option>
          <?php if (!empty($states)) : ?>
            <?php foreach ($states as $st) : ?>
              <option value="<?= $st->id ?>"
                <?= ($st->id == ($user->state_id ?? set_value('state_id'))) ? 'selected' : '' ?>>
                <?= $st->name ?>
              </option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
      </div>

      <!-- City Dropdown -->
      <div class="form-group mb-3">
        <label for="city">City</label>
        <select class="form-control" id="city" name="city_id">
          <option value="">-- Select City --</option>
          <?php if (!empty($cities)) : ?>
            <?php foreach ($cities as $ct) : ?>
             <option value="<?= $user->city_id == $ct->id ? $user->city_id : '' ?>" <?= $user->city_id == $ct->id ? 'selected' : '' ?> ><?= $ct->city ?></option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
      </div>

      <button type="submit" class="main-button">Update Profile</button>
    </form>

    <?php endif; ?>
  </div>
</div>

<!-- jQuery for AJAX -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
$(document).ready(function(){

  // Profile form submit (already had)
  $("#profileForm").on("submit", function(e){
    e.preventDefault();
    $.ajax({
      url: "<?= base_url('profile-update'); ?>",
      type: "POST",
      data: $(this).serialize(),
      dataType: "json",
      success: function(response){
        $("#response").html("");
        if(response.status === "success"){
          $("#response").html('<div class="alert alert-success">'+response.message+'</div>');
        } else {
          $("#response").html('<div class="alert alert-danger">'+response.message+'</div>');
        }
      },
      error: function(){
        $("#response").html('<div class="alert alert-danger">Server error, please try again.</div>');
      }
    });
  });

  // Load states when country changes
  $("#country").on("change", function(){
    let country_id = $(this).val();
    $("#state").html('<option value="">-- Select State --</option>');
    $("#city").html('<option value="">-- Select City --</option>');

    if(country_id){
      $.ajax({
        url: "<?= base_url('profile/get_states/'); ?>" + country_id,
        type: "GET",
        dataType: "json",
        success: function(states){
          $.each(states, function(index, state){
            $("#state").append('<option value="'+state.id+'">'+state.name+'</option>');
          });
        }
      });
    }
  });

  // Load cities when state changes
  $("#state").on("change", function(){
    let state_id = $(this).val();
    $("#city").html('<option value="">-- Select City --</option>');

    if(state_id){
      $.ajax({
        url: "<?= base_url('profile/get_cities/'); ?>" + state_id,
        type: "GET",
        dataType: "json",
        success: function(cities){
          $.each(cities, function(index, city){
            let cityName = city.city_name ?? city.name;
            $("#city").append('<option value="'+city.id+'">'+city.city+'</option>');
          });
        }
      });
    }
  });

});
</script>

<?php $this->load->view('layout/footer'); ?>
