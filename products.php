<?php

include "./classes/database.php";
include "./classes/product.php";


$productss = Product::AlleProducten();


    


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
<?php if(isset($_GET["message"]))
{ ?>

    <div class="alert alert-success" role="alert">
        <?= $_GET["message"]; ?>
    </div>
    <?php
}?>

    <div class="container">
        <div class="row-g4">
            <div class="col"></div>


            <div class="col-md-12">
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

        </div>
        <div class="text-center">
  <a href="productAdd.php" class="btn btn-outline-info">Product toevoegen</a>
</div>
<br>


        <div class="row g-4">

            <?php foreach ($productss as $product) : ?>
                <div class="col-sm-6 col-md-4 col-lg-3"> 
                    <div class="card kaartje h-100">
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="productdetail.php?id=<?= $product->id ?>" class="text-decoration-none">
                                    <?= $product->name ?>
                                </a>
                            </h5>
                            <a href="productEdit.php?id=<?= $product->id ?>" class="card-link">Bewerken</a>
                            <a href="productDelete.php?id=<?= $product->id ?>" class="card-link text-danger">Verwijder</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        </div> 
















    </div>


  

    </div>







    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>

</html>