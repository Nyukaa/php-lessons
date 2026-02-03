<?php
// 1. Start session and set cookie — must be before any HTML
session_start();
setcookie("user", "Alex", time() + 7*24*60*60);
$_SESSION['username'] = "Alex"; // example session value
/* Create a link saying Click Here, and set the link href to pass some parameters and use the GET super global to see it Step 
2 - Set a cookie that expires in one week Step 
3 - Start a session and set it to value, any value you want. */
// Include functions and header
include "functions.php";
include "includes/header.php";
?>

<section class="content">

  <aside class="col-xs-4">
    <?php Navigation(); ?>
  </aside>
  <!--SIDEBAR-->

  <article class="main-content col-xs-8">

    <!-- GET parameters -->
    <a href="9.php?name=Alex&age=25">Click Here</a>

    <?php
    // GET values
    if (isset($_GET['name']) && isset($_GET['age'])) {
        echo "Name: " . $_GET['name'] . "<br>";
        echo "Age: " . $_GET['age'] . "<br>";
    }

    // Cookie
    if (isset($_COOKIE['user'])) {
        echo "Cookie value: " . $_COOKIE['user'] . "<br>";
    } else {
        echo "Cookie is not set yet.<br>";
    }

    // Session
    echo "Session username: " . ($_SESSION['username'] ?? "not set");
    ?>

  </article>
  <!--MAIN CONTENT-->

</section>

<?php include "includes/footer.php"; ?>
