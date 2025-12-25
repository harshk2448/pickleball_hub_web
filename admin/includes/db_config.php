<?php

    $hname = 'localhost';
    $uname = 'root';
    $pass = '';
    $db = 'pickleball_hub';

    $conn = mysqli_connect($hname,$uname,$pass,$db);

    if (!$conn){
        die("Cannot Connect to Database".mysqli_connect_error());
    }

    function filteration($data){
        foreach($data as $key => $value){
            $data[$key] = trim($value);
            $data[$key] = stripcslashes($value);
            $data[$key] = htmlspecialchars($value);
            $data[$key] = strip_tags($value);

        }
        return $data;
    }
    function select($sql,$values,$datatypes){
        $conn = $GLOBALS['conn'];
        if ($stmt = mysqli_prepare($conn,$sql)){
            mysqli_stmt_bind_param($stmt,$datatypes,...$values);
            if(mysqli_stmt_execute($stmt)){
                $res = mysqli_stmt_get_result($stmt);
                mysqli_stmt_close($stmt);
                return $res;
            }else{
                mysqli_stmt_close($stmt);
                die("Query Cannot be executed - Select");
            } 
        }else{
            die("Query Cannot be prepared - Select");
        }


    }
?>