<?php
$searchQuery=$_GET['q'] ?? "";
    $connection=new mysqli("localhost","root","Nepal@123","ecommerce",3306);

    if($connection->connect_error){
        die("Connection Failed: ");
    }

    $fetchProductSql="SELECT * FROM products WHERE name LIKE ? LIMIT 10";
    $stmt=$connection->prepare($fetchProductSql);

    $searchConditionValue=$searchQuery . "%";

    $stmt->bind_param("s",$searchConditionValue);
    $stmt->execute();

    $result=$stmt->get_result();
    $products=$result->fetch_all(MYSQLI_ASSOC);
    $jsonResponse=json_encode($products);
    echo $jsonResponse; //can echo cause this is a string
