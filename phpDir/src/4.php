<?php include "functions.php"; ?>
<?php include "includes/header.php";?>

	<section class="content">

	<aside class="col-xs-4">

		<?php Navigation();?>
			
		
	</aside><!--SIDEBAR-->


<article class="main-content col-xs-8">

	
	<?php  
/* Step1: Define a function and make it return a calculation of 2 numbers 
Step 2: Make a function that passes parameters and call it using parameter values */

function calculateSum() {
    $a = 10;
    $b = 20;
    return $a + $b;
}

echo calculateSum(); 

echo "<br>";

function addNumbers($num1, $num2) {
    return $num1 + $num2;
}

echo addNumbers(5, 7); 
?>
	






</article><!--MAIN CONTENT-->


<?php include "includes/footer.php"; ?>