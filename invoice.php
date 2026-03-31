<?php
//order overzicht;

include "./classes/database.php";
include "./classes/order.php";

$nummer = 0;

$orderss = "";

$orderss = Orders::zoekOrders();

$text;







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
      <th scope="col">order id</th>
      <th scope="col">Customer id</th>
      <th scope="col">Order date</th>
      <th scope="col">Order status</th>
      <th scope="col">View order</th>

    </tr>
  </thead>
  <tbody>




  <?php foreach ($orderss as $orderss) : ?>
    
    <tr>
      <th scope="row"><?= $nummer = $nummer + 1; ?> </th>
      <td><?= $orderss->id ?></td>
      <td><?= $orderss->customerid; ?> </td>
      <td><?= $orderss->orderdate; ?></td>
      
      <?php if($orderss->orderpaid == 1)
      {
        $text = "Payed";

      } 

      else
      {
        $text = "Pending";
      }
      
      ?>
      <td><?= $text ?></td>
      <td><a href="invoicedetail.php?id=<?= $orderss->id ?>"> View order</a></td>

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