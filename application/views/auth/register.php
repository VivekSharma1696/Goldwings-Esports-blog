<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | Goldwings</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <style>
    body { background: #1f2122; font-family: 'Poppins', sans-serif; color: #fff; }
    .register-card { background: #27292a; border-radius: 16px; padding: 30px; width: 450px; box-shadow: 0 0 20px rgba(231, 94, 141, 0.3); }
    .register-card h3 { text-align: center; margin-bottom: 20px; font-weight: 700; background: linear-gradient(90deg, #e75e8d, #6c63ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .form-control { background: #1f2122; border: 1px solid #444; color: #fff; border-radius: 8px; }
    .form-control:focus { border-color: #e75e8d; box-shadow: 0 0 10px rgba(231, 94, 141, 0.5); background: #1f2122; color: #fff; }
    .form-label { font-weight: 500; color: #ddd; }
    .btn-cyborg { background: linear-gradient(90deg, #e75e8d, #6c63ff); border: none; color: #fff; font-weight: 600; padding: 10px; border-radius: 8px; transition: 0.3s ease-in-out; }
    .btn-cyborg:hover { box-shadow: 0 0 15px rgba(231, 94, 141, 0.7); transform: translateY(-2px); }
    .text-link { display: block; text-align: center; margin-top: 15px; color: #e75e8d; text-decoration: none; font-size: 14px; }
    .text-link:hover { text-decoration: underline; }
  </style>
</head>
<body>

<div class="d-flex justify-content-center align-items-center vh-100">
  <div class="register-card">
    <h3>Register</h3>
    <form method="post" action="<?= base_url('register-user'); ?>">

      <!-- Name -->
      <div class="form-group mb-3">
        <label for="name" class="form-label">Full Name</label>
        <input type="text" class="form-control" id="name" name="name" placeholder="Enter your full name" required>
      </div>

      <!-- Email -->
      <div class="form-group mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
      </div>

      <!-- Password -->
      <div class="form-group mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
      </div>

      <!-- Country -->
      <div class="form-group mb-3">
        <label for="country" class="form-label">Country</label>
        <select class="form-control" id="country" name="country" required>
          <option value="">-- Select Country --</option>
          <?php foreach ($countries as $country): ?>
            <option value="<?= htmlspecialchars($country->id, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($country->name, ENT_QUOTES, 'UTF-8') ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- State (Dynamic) -->
      <div class="form-group mb-3">
        <label for="state" class="form-label">State</label>
        <select class="form-control" id="state" name="state" disabled required>
          <option value="">-- Select State --</option>
        </select>
      </div>

      <!-- City (Dynamic based on State) -->
      <div class="form-group mb-3">
        <label for="city" class="form-label">City</label>
        <select class="form-control" id="city" name="city" disabled required>
          <option value="">-- Select City --</option>
        </select>
      </div>
      
      <!-- Submit -->
      <button type="submit" class="btn btn-cyborg w-100">Register</button>
    </form>

    <!-- Already have an account -->
    <a href="<?= base_url('login'); ?>" class="text-link">Already have an account? Login</a>
  </div>
</div>

<script>
$(document).ready(function() {
  // helper reset
  function resetSelect($el, placeholder) {
    $el.html('<option value="">' + placeholder + '</option>').attr('disabled', 'disabled');
  }

  // when country changes -> load states, reset city
  $('#country').on('change', function() {
    var countryId = $(this).val();
    resetSelect($('#state'), '-- Select State --');
    resetSelect($('#city'), '-- Select City --');
    if (!countryId) return;

    $.ajax({
      url: '<?= base_url("register/get_states") ?>',
      type: 'GET',
      data: { country_id: countryId },
      dataType: 'json',
      success: function(data) {
        if (Array.isArray(data) && data.length) {
          $('#state').removeAttr('disabled').html('<option value="">-- Select State --</option>');
          $.each(data, function(i, s) {
            $('#state').append('<option value="'+ s.id +'">'+ s.name +'</option>');
          });
        } else {
          $('#state').html('<option value="">No states available</option>').attr('disabled', 'disabled');
        }
      },
      error: function() {
        $('#state').html('<option value="">Error loading states</option>').attr('disabled', 'disabled');
      }
    });
  });

  // when state changes -> load cities
  $('#state').on('change', function() {
    var stateId = $(this).val();
    resetSelect($('#city'), '-- Select City --');
    if (!stateId) return;

    $.ajax({
      url: '<?= base_url("register/get_cities") ?>',
      type: 'GET',
      data: { state_id: stateId },
      dataType: 'json',
      success: function(data) {
        if (Array.isArray(data) && data.length) {
          $('#city').removeAttr('disabled').html('<option value="">-- Select City --</option>');
          $.each(data, function(i, c) {
            $('#city').append('<option value="'+ c.id +'">'+ c.city +'</option>');
          });
        } else {
          $('#city').html('<option value="">No cities available</option>').attr('disabled', 'disabled');
        }
      },
      error: function() {
        $('#city').html('<option value="">Error loading cities</option>').attr('disabled', 'disabled');
      }
    });
  });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
