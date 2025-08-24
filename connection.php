<?php
    $servername="localhost";
    $user="root";
    $password="200301403251A";

   $conn= mysqli_connect($servername,$user,$password);

   if(!$conn){
        echo("Connection failed");

   }

  

   mysqli_select_db($conn,'ldfashion');

?>