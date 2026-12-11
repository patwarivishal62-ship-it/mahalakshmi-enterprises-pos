<?php
    $key=$_GET['key1'];
    $array = array();
    $con=mysql_connect("localhost","root","");
    $db=mysql_select_db("rasamalla",$con);
    $query1=mysql_query("select * from customers where customer_name LIKE '%{$key1}%'");
    while($row=mysql_fetch_assoc($query1))
    {
      $array[] = $row['customer_name'];
    }
    echo json_encode($array);
?>
