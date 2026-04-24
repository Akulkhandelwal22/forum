<?php
$showError = "false";
if($_SERVER['REQUEST_METHOD'] == "POST"){
    include 'dbconnect.php' ;
    $email = $_POST['loginEmail'];
    $pass = $_POST['loginPassword'];

    $sql = " select * from users where user_email = '$email' ";
    $result = mysqli_query($conn,$sql);
    $numRows = mysqli_num_rows($result);
    if($numRows ==1) {
        $row = mysqli_fetch_assoc($result); 
            if (password_verify ($pass, $row['user_password'])) {
                session_start();
                $_SESSION['loggedin'] = true ;
                $_SESSION['sno'] = $row['sno'];
                $_SESSION['username'] = $user;
                $_SESSION['useremail'] = $email;
                echo "logged in ". $email;
            }
            header("Location: /forum/index.php"); 
    }
    header("Location: /forum/index.php"); 
}

?>

<!-- header("Location: /forum/index.php?signupsuccess=true"); -->
<!-- header("Location: /forum/index.php?signupsuccess=false&error=$showError"); -->