<?php


class Product
{


    
    public int $id;
    public string $name;
    public string $category;
    public int $price;
    public int $instock;


    public static function AlleProducten()
    {
        $conn = Database::start(); // start de database



        $query = "SELECT * FROM products";
        $resultaat = $conn->query($query); 

        $productss = [];
        if ($resultaat->num_rows > 0) 
        {
            while ($row = $resultaat->fetch_assoc()) 
            {
                $product = new Product();

                $product->id = $row['product_id'];
                $product->name = $row['product_name'];
                $product->category = $row['product_category'];
                $product->price = $row['product_price'];
                $product->instock = $row['product_instock'];





                $productss[] = $product;
            }
            $conn->close(); // sluit de verbinding

            return $productss;
        }
    }





    public static function nuFfAlleenZoekenVoorDetailPagina($geenIdee) 
    {
        $conn = Database::start(); // start de database

        $query = "SELECT * FROM products WHERE product_id = $geenIdee";

        $resultaat = $conn->query($query);

        $product = null;
        if ($resultaat->num_rows > 0) 
        {
            while ($row = $resultaat->fetch_assoc()) 
            {
                $product = new Product();

                $product->id = $row['product_id'];
                $product->name = $row['product_name'];
                $product->category = $row['product_category'];
                $product->price = $row['product_price'];
                $product->instock = $row['product_instock'];
            }
        }
    

        $conn->close();// sluit de verbinding

        return $product;
    }



    public function insert() 
    {


        $conn = Database::start(); // start de database

        $name = mysqli_real_escape_string($conn, $this->name); // veiligheid
        $category = mysqli_real_escape_string($conn, $this->category);// veiligheid
        $price = mysqli_real_escape_string($conn, $this->price);// veiligheid
        $instock = mysqli_real_escape_string($conn, $this->instock);// veiligheid


        $sql = "INSERT INTO products
            (
                product_name,
                product_category,
                product_price,
                product_instock

    
    
    
    
            ) VALUES 
            (
                '" . $name . "',
                '" . $category . "',
                '" . $price . "',
                '" . $instock . "'
    
            )";


        $conn->query($sql);// sluit de verbinding

        $conn->close();
    }



    public function aanpas() // update de blog of niet licht er aan of de gebruiker dat heeft gedaan
    {
        $conn = Database::start(); // start de database

        $id = mysqli_real_escape_string($conn, $this->id);// veiligheid
        $name = mysqli_real_escape_string($conn, $this->name);// veiligheid
        $category = mysqli_real_escape_string($conn, $this->category);// veiligheid
        $price = mysqli_real_escape_string($conn, $this->price);// veiligheid
        $instock = mysqli_real_escape_string($conn, $this->instock);// veiligheid


        $sql = "
        UPDATE 
            products 
        SET 
            product_name = '" . $name . "', 
            product_category = '" . $category . "', 
            product_price = '" . $price . "',
            product_instock = '" . $instock . "'
        
        WHERE 
            product_id = " . $id . "
        ";


        $conn->query($sql);// sluit de verbinding

        $conn->close();
    }


    public function delete() // deze zorgt dat de blog permanent verwijderd word 👍
    {
        $conn = Database::start(); // start de database

        $sql = "
        DELETE FROM 
        products
        WHERE 
            product_id = " . $this->id . "
        ";


        $conn->query($sql);// sluit de verbinding

        $conn->close();
    
    
    }




    public static function orderdingzoeken($iets) 
    {
        $conn = Database::start(); // start de database

        $query = "SELECT * FROM products WHERE product_id = '$iets'";

        $resultaat = $conn->query($query);

        $product = null;
        if ($resultaat->num_rows > 0) 
        {
            while ($row = $resultaat->fetch_assoc()) 
            {
                $product = new Product();

                $product->id = $row['product_id'];
                $product->name = $row['product_name'];
                $product->category = $row['product_category'];
                $product->price = $row['product_price'];
                $product->instock = $row['product_instock'];
            }
        }
    

        $conn->close();// sluit de verbinding

        return $product;
    }



}







?>