<?php
 
class klantjes
{


    public int $id;
    public string $firstname;
    public string $lastname;
    public string $address;
    public string $zipcode;
    public string $city;
    public string $email;



    public static function zoekKlanten()
    {
        $conn = Database::start(); // start de database



        $query = "SELECT * FROM customers";
        $resultaat = $conn->query($query); 

        $customerss = [];
        if ($resultaat->num_rows > 0) 
        {
            while ($row = $resultaat->fetch_assoc()) 
            {
                $customer = new klantjes();

                $customer->id = $row['customer_id'];
                $customer->firstname = $row['customer_firstname'];
                $customer->lastname = $row['customer_lastname'];
                $customer->address = $row['customer_address'];
                $customer->zipcode = $row['customer_zipcode'];
                $customer->city = $row['customer_city'];
                $customer->email = $row['customer_email'];




                $customerss[] = $customer;
            }
            $conn->close(); // sluit de verbinding

            return $customerss;
        }
    }

    public static function zoekKlantenMaarDan1($nummer)
    {
        $conn = Database::start(); // start de database



        $query = "SELECT * FROM customers WHERE customer_id = $nummer";
        $resultaat = $conn->query($query); 

        
        if ($resultaat->num_rows > 0) 
        {
            while ($row = $resultaat->fetch_assoc()) 
            {
                $customer = new klantjes();

                $customer->id = $row['customer_id'];
                $customer->firstname = $row['customer_firstname'];
                $customer->lastname = $row['customer_lastname'];
                $customer->address = $row['customer_address'];
                $customer->zipcode = $row['customer_zipcode'];
                $customer->city = $row['customer_city'];
                $customer->email = $row['customer_email'];




                
            }
            $conn->close(); // sluit de verbinding

            return $customer;
        }
    }






}


?>