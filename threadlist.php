<?php
include 'partials/dbconnect.php';

$method = $_SERVER["REQUEST_METHOD"];
if($method == 'POST'){
    $id = $_GET['catid'];
    $th_title = $_POST['title'];
    $th_desc = $_POST['desc'];
    $sno = $_POST['sno'];

    // Basic sanitization
    $th_title = str_replace("<", "&lt;", $th_title);
    $th_title = str_replace(">", "&gt;", $th_title);
    $th_desc = str_replace("<", "&lt;", $th_desc);
    $th_desc = str_replace(">", "&gt;", $th_desc);

    $sql = "INSERT INTO `threads` (`thread_title`, `thread_desc`, `thread_cat_id`, `thread_user_id`, `timestamp`) 
    VALUES ('$th_title', '$th_desc', '$id', '$sno', current_timestamp()) ";
    $result = mysqli_query($conn, $sql);
    
    // Redirect back to the same category page with a success flag
    header("Location: " . $_SERVER['PHP_SELF'] . "?catid=$id&status=success");
    exit();
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forum - Thread List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    #ques {
        min-height: 433px;
    }
    #bg {
        background-color: #f6f7f9;
    } 
    .thread-link {
        text-decoration: none;
        color: #212529; 
    }
    .thread-link:hover {
        text-decoration: underline !important;
        color: black; 
    }
    </style>
</head>

<body>
    <?php include 'partials/header.php'?>

    <?php 
    // Show Alert only if we redirected from a successful post
    if(isset($_GET['status']) && $_GET['status'] == 'success'){
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
          <strong>Success!</strong> Your thread has been added! Please wait for the community to respond.
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    }

    $id = $_GET['catid'];
    $sql = "SELECT * FROM `categories` where category_id=$id"; 
    $result = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_assoc($result)) {
        $catname = $row['category_name'];
        $catdesc = $row['category_description'];
    }
    ?>

    <div class="container my-3">
        <div class="p-5 mb-4 bg-body-tertiary rounded-3">
            <div class="container-fluid py-5">
                <h1 class="display-5 fw-bold">Welcome to <?php echo $catname; ?> Forum</h1>
                <p class="fs-5"><?php echo $catdesc; ?></p>
                <hr class="my-4">
                <p class="fs-5">This is a peer-to-peer forum for sharing knowledge.</p>
            </div>
        </div>
    </div>
    <?php
    if(isset($_SESSION['loggedin']) && $_SESSION['loggedin']==true) {
    echo '<div class="container">
    <h1 class="py-2">Start a Discussion</h1>
    <form action="'. $_SERVER["REQUEST_URI"] .'" method="post">
    <div class="mb-3">
        <label for="title" class="form-label">Problem Title</label>
        <input type="text" class="form-control" id="title" name="title" required>
        <div class="form-text">Keep your title as short and crisp as possible.</div>
        <input type="hidden" name="sno" value="'. $_SESSION["sno"].' ">
    </div>
    <div class="mb-3">
        <label for="desc" class="form-label">Elaborate your Concern</label>
        <textarea class="form-control" id="desc" name="desc" rows="3" required></textarea>
    </div>
    <button type="submit" class="btn btn-success">Submit</button>
    </form>
    </div>';
    }
    else{
        echo ' 
        <div class="container">
        <h1 class="py-2">Start a Discussion</h1>
            You are not Logged in. Please login to start a Discussion. 
        </div>';
        
    }
    ?>

    <div class="container mb-5" id="ques">
        <h1 class="py-2">Browse Questions</h1>
        <?php 
        $sql = "SELECT * FROM `threads` WHERE thread_cat_id=$id"; 
        $result = mysqli_query($conn, $sql);
        $noResult = true;
        while($row = mysqli_fetch_assoc($result)) {
            $noResult = false;
            $thread_id = $row['thread_id'];
            $title = $row['thread_title'];
            $tdesc = $row['thread_desc'];
            $thread_time = $row['timestamp'];
            $thread_user_id = $row['thread_user_id'];
            $sql2 = "SELECT username FROM `users` WHERE sno='$thread_user_id' ";
            $result2 = mysqli_query($conn , $sql2);
            $row2 = mysqli_fetch_assoc($result2);



            echo '<div class="d-flex align-items-center">
                <div class="flex-shrink-0 my-3">
                    <img src="img/Default-User.png" width="70px" alt="User">
                </div>
                <div class="flex-grow-1 ms-3">'.
                  '<h5 class="mt-0"> <a class="thread-link text-dark" href="thread.php?threadid='.$thread_id.'">'. $title .'</a></h5>
                    '. $tdesc .' </div>'.'<div class="my-0">Asked by: <b>'.$row2['username']. ' at '. $thread_time.'</b></div>'.
                '</div>';
            
        }
        if($noResult){
          echo '<div class="card my-3" id="bg">
            <div class="card-body">
              <h1 class="card-title">No Threads Found</h1>
              <p class="card-text">Be the first to ask a Question.</p>
            </div>
          </div>';
          }
        ?>
    </div>

    <?php include 'partials/footer.php'?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>