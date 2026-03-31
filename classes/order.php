<?php



class Orders
{
    public int $id;
    public int $customerid;
    public string $orderdate;
    public int $orderpaid;



    public static function zoekOrders()
    {
        $conn = Database::start(); // start de database



        $query = "SELECT * FROM orders";
        $resultaat = $conn->query($query); 

        $orderss = [];
        if ($resultaat->num_rows > 0) 
        {
            while ($row = $resultaat->fetch_assoc()) 
            {
                $order = new Orders();

                $order->id = $row['order_id'];
                $order->customerid = $row['order_customer_id'];
                $order->orderdate = $row['order_date'];
                $order->orderpaid = $row['order_paid'];





                $orderss[] = $order;
            }
            $conn->close(); // sluit de verbinding

            return $orderss;
        }
    }

    public static function specifiekPersoontje($specifiekding)
    {
        $conn = Database::start(); // start de database



        $query = "SELECT * FROM orders WHERE order_id = $specifiekding";
        $resultaat = $conn->query($query); 

        
        if ($resultaat->num_rows > 0) 
        {
            while ($row = $resultaat->fetch_assoc()) 
            {
                $order = new Orders();

                $order->id = $row['order_id'];
                $order->customerid = $row['order_customer_id'];
                $order->orderdate = $row['order_date'];
                $order->orderpaid = $row['order_paid'];





                
            }
            $conn->close(); // sluit de verbinding

            return $order;
        }
    }












}














?>