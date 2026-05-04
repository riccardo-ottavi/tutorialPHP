<?php
    $db_server = "localhost";
    $db_user = "root";
    $db_pass = "root";
    $db_name = "todo_project";
    $db_name = "todo_project";
    $conn = "";

    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    if($conn){
        echo "You are connected";
    }else{
        echo "could not connect";
    }
?>