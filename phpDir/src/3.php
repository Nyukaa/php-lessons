<?php include "functions.php"; ?>
<?php include "includes/header.php";?>

<section class="content">

<aside class="col-xs-4">
    <?php Navigation();?>
</aside><!--SIDEBAR-->

<article class="main-content col-xs-8">

<?php  

/* Step 1: if, elseif, else */
$language = "PHP";

if ($language == "JavaScript") {
    echo "I love JavaScript<br>";
} elseif ($language == "Python") {
    echo "I love Python<br>";
} else {
    echo "I love PHP<br>";
}

/* Step 2: for loop — 10 numbers */
for ($i = 1; $i <= 10; $i++) {
    echo $i . " ";
}

echo "<br>";

/* Step 3: switch statement */
$day = 3;

switch ($day) {
    case 1:
        echo "Today is Monday";
        break;
    case 2:
        echo "Today is Tuesday";
        break;
    case 3:
        echo "Today is Wednesday";
        break;
    case 4:
        echo "Today is Thursday";
        break;
    case 5:
        echo "Today is Friday";
        break;
    default:
        echo "It's weekend!";
}

?>

</article>
</section>