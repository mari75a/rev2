<?php
    include("connection.php");
    session_start();
    $error ="";
    if(isset($_POST["subbtn"])){

        $name=$_POST["uname"];
        $password=$_POST["password"];

        if($name == "" ){
            $error ="please enter name";
            exit();
        }
        if($password==""){
            $error ="please enter password";
            exit();
        }

        $sql="select * from user where Uname ='".$name."'";

        $result=mysqli_query($conn,$sql);

        if(mysqli_num_rows($result)>0){
            $row=mysqli_fetch_assoc($result);

            if($row["Pwd"] == $password){
                $error ="Login Successful";
                $_SESSION["uname"]=$name;
                $_SESSION["uid"]=$row["Uid"];
                $_SESSION["Role"]=$row["Role"];

                header("Location: view.php");
            }else{
                $error ="Wrong Password";
            }

        }else{
            $error="Wrong Useername";
        }

    }

?>
<html>
    <head>

    </head>
    <body>
        <form action="" method="POST">
            <h1>Login Form</h1>
            <span><?php echo($error); ?></span><br>
            Username<input type="text" name="uname"/><br>
            Password<input type="text" name="password"/><br>
            <input type="submit" value="login" name="subbtn">
            <input type="reset" value="clear" >
        </form>

    </body>
</html>