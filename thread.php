<?php
include 'partials/dbconnect.php';
$showAlert = false;

// 1. HANDLE FORM SUBMISSION AT THE VERY TOP
$method = $_SERVER["REQUEST_METHOD"];
if($method == 'POST'){
    $id = $_GET['threadid'];
    $comment = $_POST['comment'];
    $sno = $_POST['sno'];
    
    // Sanitize input to prevent SQL injection
    $comment = str_replace("<", "&lt;", $comment);
    $comment = str_replace(">", "&gt;", $comment);
    
    $sql = " INSERT INTO `comments` (`comment_content`, `thread_id`, `comment_by`, `comment_time`) 
    VALUES ('$comment', '$id', '$sno' , current_timestamp())";
    $result = mysqli_query($conn, $sql);
    
    // Redirect to the same page to prevent re-submission on refresh
    // We add a 'res' parameter to trigger the success alert
    header("Location: " . $_SERVER['REQUEST_URI'] . "&res=success");
    exit(); 
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>#ques{ min-height: 433px; }</style>
</head>
<body>
    <?php include 'partials/header.php'?>

    <?php 
    // Show the alert if we just redirected after a successful post
    if(isset($_GET['res']) && $_GET['res'] == 'success'){
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> Your Comment has been added!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    }

    $id = $_GET['threadid'];
    $sql = "SELECT * FROM `threads` WHERE thread_id=$id"; 
    $result = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_assoc($result)) {
        $title = $row['thread_title'];
        $desc = $row['thread_desc'];
        $thread_user_id = $row['thread_user_id'];

        $sql2 = "SELECT username FROM `users` WHERE sno='$thread_user_id' ";
        $result2 = mysqli_query($conn , $sql2);
        $row2 = mysqli_fetch_assoc($result2);
        $posted_by = $row2['username'];
    }
    ?>

     <div class="container my-3">
        <div class="p-5 mb-4 bg-body-tertiary rounded-3">
          <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold"><?php echo $title; ?></h1>
            <p class="fs-5"><?php echo $desc; ?></p>
            <hr class="my-4">
            <p class="fs-5">This is a peer-to-peer forum for sharing knowledge.</p>
            <p>Posted By: <em><b><?php echo $posted_by ?></b></em></p>
          </div>
        </div>
     </div>

    <?php
    if(isset($_SESSION['loggedin']) && $_SESSION['loggedin']==true) {
    echo '<div class="container">
      <h1 class="py-2">Post a Comment</h1>
      <form action="'. $_SERVER['REQUEST_URI'] .'" method="post">
          <div class="mb-3">
            <label for="comment" class="form-label">Type your Comment</label>
            <textarea class="form-control" id="comment" name="comment" rows="3" required></textarea>
            <input type="hidden" name="sno" value="'. $_SESSION["sno"].' ">
          </div>
          <button type="submit" class="btn btn-success">Post Comment</button>
      </form>
    </div>';
    }
    else{
        echo ' 
        <div class="container">
        <h1 class="py-2">Post a Comment</h1>
            You are not Logged in. Please login to post comments. 
        </div>';
    }
    ?>

    <div class="container mb-5" id="ques">
        <h1 class="py-2">Discussions</h1>
        <?php 
        $sql = "SELECT * FROM `comments` WHERE thread_id=$id"; 
        $result = mysqli_query($conn, $sql);
        $noResult = true;
        while($row = mysqli_fetch_assoc($result)) {
            $noResult = false;
            $content = $row['comment_content'];
            $comment_time = $row['comment_time'];
            $comment_by_id = $row['comment_by'];
            $sql2 = "SELECT username FROM `users` WHERE sno='$comment_by_id' ";
            $result2 = mysqli_query($conn , $sql2);
            $row2 = mysqli_fetch_assoc($result2);
        
            echo '<div class="d-flex align-items-center">
                <div class="flex-shrink-0 my-3">
                    <img src="img/Default-User.png" width="70px" alt="User">
                </div>
                <div class="flex-grow-1 ms-3">
                    <p class="my-0"><b>'.$row2['username'].' at '. $comment_time .'</b></p>
                    '. $content .'
                </div>
            </div>';
        }       
        if($noResult){
            echo '<div class="card my-3 bg-light">
                <div class="card-body">
                  <h3 class="card-title">No Comments Found</h3>
                  <p class="card-text">Be the first to respond to this discussion!</p>
                </div>
              </div>';
        }
        ?>
    </div>

    <?php include 'partials/footer.php' ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>