<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Quotation</title>
  <link rel="stylesheet" href="<?= ROOT ?>/assets/css/header.css">
  <link rel="stylesheet" href="<?= ROOT ?>/assets/css/quotations.css">
</head>
<body>
  <?php include_once 'pharmacy.header.php' ?>

  <div class="presDisplay">

  <div class="presdisplay-left">
    <div class="presdisplay-img-list">
      <?php if(!empty($images)): ?>
        <?php foreach($images as $img): ?>
          <img class="thumb" src="<?= ROOT . '/' . $img ?>" alt="Prescription" />
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
    <div class="presdisplay-img">
      <?php
        $image_src = ROOT."/";
        // if(!empty($images)) {
        //   $image_src .= $images[0];
        // }else {
          $image_src .= "uploads/assets/images/noImage.png";
          show($image_src);
        // }
      ?>
      <img id="mainImage" class="presdisplay-main-img" src="<?= $image_src ?>" alt="No Display" />
    </div>
  </div>

  <div class="presdisplay-right">

    <table id="prescriptionTable">
      <thead>
        <tr>
          <th>Drug</th>
          <th>Quantity</th>
          <th>Total Amount</th>
        </tr>
      </thead>
      <tbody>

        <?php $total = 0.0; if(!empty($quotations)): ?>
        <?php
            foreach($quotations as $q): ?>
            <tr>
            <td><?= $q->drug ?></td>
            <td><?= $q->unit_price. ' x ' .$q->quantity ?></td>
            <?php $temp = (float)$q->quantity * (float)$q->unit_price;
            $total += $temp; ?>
            <td><?= number_format($temp, 2) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
        
      </tbody>
      <tfoot>
        <tr>
          <td> </td>
          <td>Total</td>
          <td><?= number_format($total, 2) ?></td>
        </tr>
      </tfoot>
    </table>
    
    <form action="<?=ROOT?>/pharmacy/addQuotation/<?= $prescription_id ?>/" class="logInSignUp" method="post" >
      <div class="logInSignUp-fields">

          <input type="drug" name="drug" placeholder="Drug" required/>
          <input type="unit_price" name="unit_price" placeholder="Unit Price" autocomplete="off" required/>
          <input type="quantity" name="quantity" placeholder="Quantity" autocomplete="off" required/>
          
          <button type="submit" name="quotation_item_add">ADD</button>
        </div>
    </form>

    <a class="send_quotation_btn_container" href="">
      <button class="send_quotation_btn" type="submit">Send Quotation</button>
    </a>

  
  </div>

  </div>

  

  <script>
    const mainImage = document.getElementById('mainImage');
    const thumbnails = document.querySelectorAll('.thumb');

    thumbnails.forEach(thumb => {
      thumb.addEventListener('click', () => {
        mainImage.src = thumb.src;
        thumbnails.forEach(t => t.classList.remove('active'));
        thumb.classList.add('active');
      });
    });
    
    thumbnails.forEach(thumb => {
      if (thumb.src === mainImage.src) {
        thumb.classList.add('active');
      }
    });
  </script>

</body>
</html>