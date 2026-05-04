<?php
    $db_server = "localhost";
    $db_user = "root";
    $db_pass = "root";
    $db_name = "todo_project";
    $db_name = "todo_project";
    $conn = "";

    try{
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
        echo "You are connect";
    }catch(mysqli_sql_exception){
        echo "Could not connect";
    }
    
?>