<?php 
include 'partials/dbconnect.php'
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        #maincontainer{
          min-height: 95vh;
        }
        .search-link {
            text-decoration: none;
            color: #212529; 
        }
        .search-link:hover {
            text-decoration: underline !important;
            color: #0056b3; 
        }
        #bg {
            background-color: #f6f7f9;
        }   
    </style>

</head>

<body>
    <?php include 'partials/header.php'?>

    <div class="container my-3" id="maincontainer">
        <h1>Search Results For <em>"<?php echo $_GET['search']?>"</em></h1>
        <?php
        $noresults= true;
        $query = $_GET['search']; 
        $sql = "SELECT * FROM `threads` where match (thread_title,thread_desc) against ('$query')"; 
        $result = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($result)) {
            $title = $row['thread_title'];
            $desc = $row['thread_desc'];
            $thread_user_id = $row['thread_id'];
            $url = "thread.php?threadid=".$thread_user_id;
            $noresults= false;

            echo'<div class="result">
                    <h3> <a href="'.$url.'" class="search-link text-dark">'.$title.' </a></h3>
                    <p>'.$desc.'</p>
                </div>';
            }
            if ($noresults){
                echo '<div class="card my-3" id="bg">
                <div class="card-body">
                <h1 class="card-title">No Results Found</h1>
                 <p class="card-text"> Suggestons: <ul>                            
                            <li>Make sure that all words are spelled correctly. </li>
                            <li>Try different keywords. </li>
                            <li>Try more general keywords. </li></ul>                                                    
                 </p>
                </div>
            </div>';
            }
        ?>
    </div>


    <?php include 'partials/footer.php'?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script src="main.js"></script>
</body>

</html>