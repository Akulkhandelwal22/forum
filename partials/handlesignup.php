<?php
$showError="false";
if($_SERVER['REQUEST_METHOD'] == "POST") {
    include 'dbconnect.php' ;
    $user = $_POST['username'];
    $user_email = $_POST['signupEmail'];
    $pass = $_POST['signupPassword'];
    $cpass = $_POST['signupcPassword'];

    $existsql = "SELECT * FROM `users` WHERE user_email = '$user_email' ";
    $result = mysqli_query($conn,$existsql);
    $numRows = mysqli_num_rows($result);
    if($numRows > 0) {
        $showError = "email already in use" ;
    } 
    else {
        if($pass == $cpass) {
            $hash = password_hash($pass , PASSWORD_DEFAULT);
            $sql = "INSERT INTO `users` (`username`,`user_email`, `user_password`, `timestamp`) 
            VALUES ('$user','$user_email', '$hash', current_timestamp())";
            $result = mysqli_query($conn , $sql);
            if ($result){
                $showAlert= true;
                header("Location: /forum/index.php?signupsuccess=true");
                exit();
            }
        }
        else {
            $showError = "passwords do not match ";
        }
    }
    header("Location: /forum/index.php?signupsuccess=false&error=$showError");


}

?>