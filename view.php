<?php
    include("connection.php");
    session_start();


    
?>

<html>
    <head>
        <style>
            th,td,table{
                border: 1px solid black;
            }
        </style>
    </head>
    <body>
        <table>
            <tr>
                <th>Item Name</th>
                <th>Price</th>
                <th>Discount Amount</th>
                <th>Discount Available/Not</th>
            </tr>
            <?php
    $sql="select * from lditems";
    $result=mysqli_query($conn,$sql);
    if(mysqli_num_rows($result)>0){
        while($row = mysqli_fetch_assoc($result)){

            ?>

            <tr>
                
                <td><?php echo($row["Iname"]); ?></td>
                <td><?php echo($row["Price"]); ?></td>
                <td><?php echo($row["discount"]); ?></td>
                <td><?php if($row["discountClose"] < date("Y-m-d")){
                    echo("Not available");
                }else{
                    echo("Available");
                }?></td>
            </tr>

            <?php

        }
    }

            ?>
            
        </table>
    </body>
</html>