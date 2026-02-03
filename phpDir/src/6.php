<?php include "functions.php"; ?>
<?php include "includes/header.php"; ?>

<section class="content">

  <aside class="col-xs-4">

    <?php Navigation(); ?>

  </aside>
  <!--SIDEBAR Step1: Make a form that submits one value to POST super global-->


  <article class="main-content col-xs-8">

<form method="POST">
    <input type="text" name="username" placeholder="Write your name">
    <input type="submit" value="Send">
</form>
    <?php
    if (isset($_POST['username'])) {
    echo $_POST['username'];
}

		?>


  </article>
  <!--MAIN CONTENT-->
  <?php include "includes/footer.php"; ?>