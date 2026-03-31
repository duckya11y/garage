<?php



class Orderline
{
    public int $id;
    public int $orderlineid;
    public int $productid;
    public int $quantity;



    public static function zoekOrdersline()
    {
        $conn = Database::start(); // start de database



        $query = "SELECT * FROM order_lines";
        $resultaat = $conn->query($query);

        $orderliness = [];
        if ($resultaat->num_rows > 0) {
            while ($row = $resultaat->fetch_assoc()) {
                $orderlines = new Orderline();

                $orderlines->id = $row['order_line_id'];
                $orderlines->orderlineid = $row['order_line_order_id'];
                $orderlines->productid = $row['order_line_product_id'];
                $orderlines->quantity = $row['order_line_quantity'];





                $orderliness[] = $orderlines;
            }
            $conn->close(); // sluit de verbinding

            return $orderliness;
        }
    }

    public static function orderPakken($geenIdee) 
    {
        $conn = Database::start(); // start de database

        $query = "SELECT * FROM order_lines WHERE order_line_order_id = $geenIdee";

        $resultaat = $conn->query($query);

        $orders = [];
        if ($resultaat->num_rows > 0) 
        {
            while ($row = $resultaat->fetch_assoc()) 
            {
                $order = new Orderline();

                $order->id = $row['order_line_id'];
                $order->orderlineid = $row['order_line_order_id'];
                $order->productid = $row['order_line_product_id'];
                $order->quantity = $row['order_line_quantity'];
                
                $orders[] = $order;
            }
        }
    

        $conn->close();// sluit de verbinding

        return $orders;
    }
}
