<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Home</title>
  <link rel="stylesheet" href="<?= ROOT ?>/assets/css/header.css">
  <link rel="stylesheet" href="<?= ROOT ?>/assets/css/pharmacy.css">
</head>
<body>
  <?php include_once 'pharmacy.header.php' ?>
  
  <!-- <div class="pres-btn-container">
    <a href="<?= ROOT ?>/user/addPrescription">
      <button class="add-pres-btn">Add Prescription</button>
    </a>
  </div> -->
  
  <div class="user-title">
    <h1>All Prescriptions</h1>
  </div>
  
  <div class="user-main">
    <!-- sidebar -->
    <!-- <aside class="sidebar">

      <form method="get">
        <div class="filter">
          <label for="sort-select">Sort by</label>
          <select id="sort-select" name="sort">
            <option value="Any">Any</option>
            <option value="Latest">Latest</option>
            <option value="Oldest">Oldest</option>
          </select>
        </div>

        <div class="filter">
          <label for="category-select">Status</label>
          <select id="category-select" name="status">
            <option value="All">All</option>
            <option value="Pending">Pending</option>
            <option value="Quoted">Quoted</option>
            <option value="Accepted">Accepted</option>
            <option value="Rejected">Rejected</option>
          </select>
        </div>

        <button type="submit">Apply Filters</button>
      </form>
    </aside> -->
      
      <div class="user-prescriptions">

        <?php if(!empty($prescriptions)) : ?>
        <?php foreach($prescriptions as $presc) : ?>
            <a class='item' href="<?=ROOT?>/pharmacy/addQuotation/<?= $presc->id ?>">
                <img src="<?= $presc->images[0] ?? 'default.png' ?>" alt="Prescription"/>
                <div class="item-inner">
                    <div class='item-name'>
                      <p>Prescription - #<?= $presc->id ?></p>
                      <small>By User - #<?= $presc->user_id ?></small><br/>
                      <small><?= date('d M Y, H:i', strtotime($presc->created_at)) ?></small>
                    </div>
                    <div class="prescription-status">
                        <?= ucfirst($presc->status) ?>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
        <?php else: ?>
            <h2>There are no Items to Show</h2>
        <?php endif; ?>

      </div>
    </div>
</body>
</html>