<?php

    $sql = "SELECT 
            orders.id AS order_id,
            orders.fullname AS cus_name, 
            orders.email AS cus_email, 
            orders.phone AS cus_phone, 
            orders.address AS cus_address,
            orders.city AS cus_city, 
            orders.postal_code AS cus_postcode, 
            orders.payment_method AS pay_method, 
            orders.total_amount AS total_amount, 
            orders.order_date AS o_date,
            users.username AS user_name, 
            products.name AS product_name, 
            products.price AS product_price, 
            products.image AS product_image, 
            order_items.quantity AS o_quantity
            FROM orders
            JOIN users ON orders.user_id = users.id
            JOIN order_items ON orders.id = order_items.order_id
            JOIN products ON order_items.product_id = products.id
            WHERE orders.status = 'Confirmed'
            ORDER BY orders.id DESC";

    $result = $conn->query($sql);
    $orders = [];

    if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    }
?>