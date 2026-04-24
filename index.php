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
        #ques{
          min-height: 433px;
        }
        .view-link {
            text-decoration: none;
            color: #212529; 
        }
        .view-link:hover {
            text-decoration: underline !important;
            color: #0056b3; 
        }
    </style>

</head>

<body>
    <?php include 'partials/header.php'?>

    <!-- slider -->

    <div id="carouselExampleIndicators" class="carousel slide">
        <!--w-75 mx-auto-->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner ">
            <div class="carousel-item active">
                <img src="https://images.unsplash.com/photo-1607799279861-4dd421887fb3?q=80&w=1170&auto=format&fit="
                    class="d-block w-100 mx-auto" height="550" alt="...">
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1607799279861-4dd421887fb3?q=80&w=1170&auto=format&fit="
                    class="d-block w-100 mx-auto" height="550" alt="...">
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1607799279861-4dd421887fb3?q=80&w=1170&auto=format&fit="
                    class="d-block w-100 mx-auto" height="550" alt="...">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
     <!-- category container -->
    <div class="container my-3" id="ques">
        <h1 class="text-center my-3">Forum Categories</h1>
        <div class="row">
        <!-- fetch all categories and use loop to iterate category -->
        <?php 
        $sql = " SELECT * FROM `categories`" ; 
        $result = mysqli_query($conn , $sql);
        while($row = mysqli_fetch_assoc($result)) {
            // echo $row['category_id'];
            // echo $row['category_name'];
            $id= $row['category_id'];
            $cat = $row['category_name'];
            $desc = $row['category_description'];

            // if use static image use this in src < "img/card-'.$id.' .jpg" >
            echo '<div class="col-md-4 my-2">
                <div class="card" style="width: 18rem;">
                    <img src="https://images.unsplash.com/photo-1774017092224-54c07e928a39?w=600&auto=format&fit='. $cat .'" 
                        class="card-img-top" alt="image for this Category">
                    <div class="card-body">
                        <h5 class="card-title"><a class="view-link text-dark" href="threadlist.php?catid='. $id .'">'. $cat .'</a></h5>
                        <p class="card-text">'. substr($desc,0,50) .'...  </p>
                        <a href="threadlist.php?catid= '. $id .'" class="btn btn-primary">View Threads</a>
                    </div>
                </div>
            </div>';
            }
        ?>

        </div>
    </div>

    <?php include 'partials/footer.php'?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script src="main.js"></script>
</body>

</html>