<?php include "functions.php"; ?>
<?php include "includes/header.php";?>
    

	<section class="content">

		<aside class="col-xs-4">

		<?php Navigation();?>
			
			
		</aside><!--SIDEBAR-->


	<article class="main-content col-xs-8">
	
	
	
	<?php  

	/*  Step 1 - Create a database in PHPmyadmin

		Step 2 - Create a table like the one from the lecture

		Step 3 - Insert some Data

		Step 4 - Connect to Database and read data

*/
// Create connection
$connection = new mysqli('db', 'lionUser', 'lionPass', 'lionDB');
// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}
// Read data
$query = "SELECT * FROM users";
$result = $connection->query($query);
// Display data
if ($result->num_rows > 0) {
	// output data of each row
    while ($row = $result->fetch_assoc()) { 
        echo $row['username'] . "<br>";
    }
} else {
    echo "No users found.";
}

$connection->close();

?>

</article><!--MAIN CONTENT-->

<?php include "includes/footer.php"; ?>
