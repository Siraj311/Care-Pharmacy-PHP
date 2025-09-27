<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Prescription</title>
  <link rel="stylesheet" href="<?= ROOT ?>/assets/css/header.css">
  <link rel="stylesheet" href="<?= ROOT ?>/assets/css/prescriptions.css">
</head>
<body>

  <?php include_once 'user.header.php' ?>

  <div class='logInSignUp'>
    <div class="logInSignUp-container">
      <h1>Add Your Prescription</h1>

      <form method="post" enctype="multipart/form-data">
        <div class="logInSignUp-fields">
          <textarea class="getText" type="text" name="note" placeholder="Note"></textarea>
          <input class="getText" type="text" name="delivery_address" placeholder="Delivery Address" />
          
          <label class="delivery-label" for="delivery_time">Delivery Time</label>
          <select name="delivery_time" id="delivery_time" required>
            <option value="" disabled selected>-- Select Delivery Time --</option>
            <option value="2">2 Hours</option>
            <option value="4">4 Hours</option>
            <option value="8">8 Hours</option>
            <option value="24">24 Hours (1 Day)</option>
            <option value="48">48 Hours (2 Days)</option>
          </select>

          <div class="prescription-upload">
            <label for="prescription_images">Upload Prescription Images (max 5)</label>
            
            <div class="file-inputs">
              <input class="getFile" type="file" name="prescription_images[]" accept="image/*" />
              <input class="getFile" type="file" name="prescription_images[]" accept="image/*" />
              <input class="getFile" type="file" name="prescription_images[]" accept="image/*" />
              <input class="getFile" type="file" name="prescription_images[]" accept="image/*" />
              <input class="getFile" type="file" name="prescription_images[]" accept="image/*" />
            </div>

            <small>You can upload up to 5 prescription images.</small>
          </div>

          <button type="submit">Submit Prescription</button>
        </div>
      </form>
    </div>
  </div>

</body>
</html>