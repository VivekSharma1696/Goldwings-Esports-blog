<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Goldwings</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #1f2122;
      font-family: 'Poppins', sans-serif;
      color: #fff;
    }
    .login-card {
      background: #27292a;
      border-radius: 16px;
      padding: 30px;
      width: 400px;
      box-shadow: 0 0 20px rgba(231, 94, 141, 0.3);
    }
    .login-card h3 {
      text-align: center;
      margin-bottom: 20px;
      font-weight: 700;
      background: linear-gradient(90deg, #e75e8d, #6c63ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .form-control {
      background: #1f2122;
      border: 1px solid #444;
      color: #fff;
      border-radius: 8px;
    }
    .form-control:focus {
      border-color: #e75e8d;
      box-shadow: 0 0 10px rgba(231, 94, 141, 0.5);
      background: #1f2122;
      color: #fff;
    }
    .form-text {
      color: #aaa;
    }
    .form-check-label {
      color: #ccc;
    }
    .btn-cyborg {
      background: linear-gradient(90deg, #e75e8d, #6c63ff);
      border: none;
      color: #fff;
      font-weight: 600;
      padding: 10px;
      border-radius: 8px;
      transition: 0.3s ease-in-out;
    }
    .btn-cyborg:hover {
      box-shadow: 0 0 15px rgba(231, 94, 141, 0.7);
      transform: translateY(-2px);
    }
    .alert-danger {
      background: rgba(231, 94, 141, 0.1);
      border: 1px solid #e75e8d;
      color: #e75e8d;
    }
    .text-link {
      display: block;
      text-align: center;
      margin-top: 15px;
      color: #e75e8d;
      text-decoration: none;
      font-size: 14px;
    }
    .text-link:hover {
      text-decoration: underline;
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
</head>
<body>
  
<div class="d-flex justify-content-center align-items-center vh-100">
  

  <div class="login-card">
    <h3>Login</h3>
    <?php if($this->session->flashdata('error')): ?>
      <div class="alert alert-danger" role="alert">
        <?php echo $this->session->flashdata('error') ?>
      </div>
    <?php endif; ?>
    <?php if($this->session->flashdata('success')): ?>
      <div class="alert alert-success" role="alert">
        <?php echo $this->session->flashdata('success') ?>
      </div>
    <?php endif; ?>
    <form method="post" action="<?= base_url('login-user'); ?>">
      <div class="form-group mb-3">
        <label for="exampleInputEmail1" class="form-label">Email address</label>
        <input type="email" class="form-control" id="exampleInputEmail1" name="email">
        <small id="emailHelp" class="form-text">We'll never share your email with anyone else.</small>
      </div>
      <div class="form-group mb-3">
        <label for="exampleInputPassword1" class="form-label">Password</label>
        <input type="password" class="form-control" id="exampleInputPassword1" name="password">
      </div>
      <div class="form-group form-check mb-3">
        <input type="checkbox" class="form-check-input" id="exampleCheck1">
        <label class="form-check-label" for="exampleCheck1">Remember me</label>
      </div>
      <button type="submit" class="btn btn-cyborg w-100">Login</button>
    </form>

    <!-- Register link -->
    <a href="<?= base_url('register'); ?>" class="text-link">Don't have an account? Register</a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
