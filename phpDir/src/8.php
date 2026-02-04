<?php include "functions.php"; ?>
<?php include "includes/header.php";?>

	<section class="content">

		<aside class="col-xs-4">

		<?php Navigation();?>
			
			
		</aside><!--SIDEBAR-->


		
	<article class="main-content col-xs-8">
	
	
	<?php  

	/*  Step 1 -Make a variable with some text as value

		Step 2 - Use crypt() function to encrypt it

		Step 3 - Assign the crypt result to a variable

		Step 4 - echo the variable

	*/
	
// Step 1: Создаём переменную с текстом
$plainText = "mySecretPassword";

// Step 2: Используем функцию crypt() для шифрования
// Можно добавить "salt" для безопасности
$salt = "xy"; // простая соль (обычно лучше длиннее)
//$encrypted = crypt($plainText, $salt); // bad old version 
$encrypted = password_hash($plainText, PASSWORD_BCRYPT);
// Step 3: Присваиваем результат другой переменной (уже сделано в $encrypted)

// Step 4: Выводим результат
echo $encrypted;

	?>





</article><!--MAIN CONTENT-->
<?php include "includes/footer.php"; ?>