<?php
    $key=$_GET['key'];
    $array = array();
    $con=mysql_connect("localhost","root","");
    $db=mysql_select_db("cardio",$con);
    $query=mysql_query("select * from stock where products LIKE '%{$key}%'");
    while($row=mysql_fetch_assoc($query))
    {
      $array[] = $row['products'];
    }
    echo json_encode($array);
?>