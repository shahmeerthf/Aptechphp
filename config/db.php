<?php

$host = "localhost";
$user = "root" ;
$pass = "";
$db = "php_crud_app";

$conn = mysqli_connect($host,$user,$pass,$db);


//agr connection nhi bana fouran fucntion ko band kr dega (die) msg show  hoga
if (!$conn){
    die("Database connection failed");
}

?>