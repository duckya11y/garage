<?php

// klant over zicht
include "./classes/database.php";
include "./classes/klantjes.php";


$customerss = klantjes::zoekKlanten();

$nummer = 0;




?>







<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col">

            </div>

            <div class="col-12  ">
            <nav id="navbar" class="navbar">
                    <div class="container-fluid">


                        <a class="link" href="index.php">Klanten <i class="bi bi-person"></i></a>
                        <a class="link" href="invoice.php">Factuuren <i class="bi bi-receipt"></i></a>
                        <a class="link" href="orders.php">Orders <i class="bi bi-box-seam"></i></a>
                        <a class="link" href="products.php">producten <i class="bi bi-archive"></i></a>
                    </div>
                </nav>


<br>
  







<table class="table table-dark table-striped table-bordered">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Customer id</th>
      <th scope="col">Customer Name</th>
      <th scope="col">Customer Lastname</th>
      <th scope="col">Customer adress</th>
      <th scope="col">Customer zipcode</th>
      <th scope="col">Customer city</th>
      <th scope="col">Customer email</th>
    </tr>
  </thead>
  <tbody>




  <?php foreach ($customerss as $customerss) : ?>
    





         

    <tr>
      <th scope="row"><?= $nummer = $nummer + 1; ?> </th>
      <td><?= $customerss->id ?></td>
      <td><?= $customerss->firstname ?> </td>
      <td><?= $customerss->lastname ?></td>
      <td><?= $customerss->address ?></td>
      <td><?= $customerss->zipcode ?></td>
      <td><?= $customerss->city ?></td>
      <td><?= $customerss->email ?></td>
    </tr>

    <?php endforeach; ?>
  </tbody>
</table>


























            </div>
            <div class="col">

            </div>

        </div>
    </div>






    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>

</html>