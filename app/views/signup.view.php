<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>
  <link rel="stylesheet" href="<?= ROOT ?>/assets/css/header.css">
  <link rel="stylesheet" href="<?= ROOT ?>/assets/css/login_signup.css">
</head>
<body>
  <?php include_once 'header.php' ?>

  <div class='logInSignUp'>
    <div class="logInSignUp-container">
      <h1>Sign Up</h1>

      <form method="post">
        <div class="logInSignUp-fields">
          <input type="text" name="name" placeholder='Username' />
          <input type="text" name="contact" placeholder='Contact' />
          <input type="text" name="address" placeholder='Home Address' />
          <input type="email" name="email" placeholder='Email Address' />
          <input type="password" name="password" placeholder='Password' autocomplete="off"/>
          <button type="submit">Continue</button>
        </div>
      </form>

      <p class='logInSignUp-login'>
        Already have an account? <span><a href="<?= ROOT ?>/login">LogIn Here</a></span>
      </p>
    </div>
  </div>

</body>
</html>


<!-- <form method="post">
  <?php if(!empty($errors)): ?>
    <div>
      <?= implode("<br>", $errors); ?>
    </div>
  <?php endif; ?>
</form> -->