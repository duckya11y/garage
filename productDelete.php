<?php
    include "./classes/database.php";
    include "./classes/product.php";




    $geenIdee = $_GET["id"];
    $productss = Product::nuFfAlleenZoekenVoorDetailPagina($geenIdee);

    $productss->delete(); // verwijderd
    header("Location: products.php?message=Item is verwijderd :D");
    exit;


?>