<!DOCTYPE html>
<html lang="en">
<?php include './config/database.php';

$activePage = basename($_SERVER['PHP_SELF'], ".php");
//Fetch user
if (isset($_SESSION['user-id'])) {
    //Fetch user
    $id = filter_var($_SESSION['user-id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT username, firstname, lastname FROM users WHERE id=$id";
    $result = mysqli_query($connection, $query);
    $user = mysqli_fetch_assoc($result);
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMC</title>
    <link rel="stylesheet" href="./style.css">
    <!-- icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script type="module" src="https://unpkg.com/@splinetool/viewer@1.0.28/build/spline-viewer.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>

<body>

    <!-- header section starts -->

    <header class="header">

        <a href="./home.php" class="logo">
            <i class="fa-solid fa-bullhorn"></i>SMC
        </a>

        <nav class="navbar">
            <a href="home.php">home</a>
            <a href="category.php">category</a>
            <a href="order.php">order</a>
            <a href="rating.php">rating</a>
            <a href="contact.php">contact</a>

            

        </nav>

        <div class="icons">
            <div class="fas fa-search" id="search-btn"></div>
            <a href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a>
           
        </div>

       


    </header>


    <!-- header section ends -->