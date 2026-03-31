<?php

include "./classes/database.php";
include "./classes/orderline.php";
include "./classes/product.php";
include "./classes/order.php";
include "./classes/klantjes.php";



$geenIdee = $_GET["id"];

$specifiekding = $geenIdee;

$iets;



$persoon = Orders::specifiekPersoontje($specifiekding);

$nummer = $persoon->customerid;

$nuweerpesoon = klantjes::zoekKlantenMaarDan1($nummer);

$orders = Orderline::orderPakken($geenIdee);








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

            </div>
            <div class="col">

            <h3 class="letterswantzwartopzwartisnietechttelezenmaareenzwarteachergrondzieterwelmooiuitvindik">Datum: <?= $persoon->orderdate ?> Facatuur nummer: <?= $persoon->id ?></h3>
            <h3 class="letterswantzwartopzwartisnietechttelezenmaareenzwarteachergrondzieterwelmooiuitvindik">  Factuurtje aan: </h3>
            <h3 class="letterswantzwartopzwartisnietechttelezenmaareenzwarteachergrondzieterwelmooiuitvindik"><?= $nuweerpesoon->address ?></h3>
            <h3 class="letterswantzwartopzwartisnietechttelezenmaareenzwarteachergrondzieterwelmooiuitvindik"><?= $nuweerpesoon->zipcode ." " .  $nuweerpesoon->city ?></h3>

            <table class="table table-dark table-striped table-bordered">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Aantal</th>
      <th scope="col">Omschrijving</th>
      <th scope="col">Prijs per eenheid</th>
      <th scope="col">Regeltotaal</th>
  

    </tr>
  </thead>
  <tbody>
                <?php foreach ($orders as $order) : ?>

                    <tr>
                        <th scope="row"> </th>
                        <th><?= $order->quantity ?></th>
                        <?php $iets = $order->productid ?>
                        <?php $product = Product::orderdingzoeken($iets); ?>
                        <th><?=$product->name ?></th>
                        <th> <?= $product->price ?> </th>
                        <?php $totaal = $product->price * $order->quantity ?>
                        <th><?= $totaal ?></th>
                        
                        
                        



                    </tr>

                <?php endforeach; ?>
                    






            </div>

        </div>
    </div>






    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>

</html>