session_start();

<?php include('nav.php'); ?>

<form action="submit.php" method="POST">
	<label for="title">Book Title:</label><br>
	<input type="text" id="title" name="title"<br>
	<label for="description">Description:</label><br>
	<input type="text" id="description" name="description"><br><br>
	$_SESSION['message'] = "Record Saved Successfully!";
	<input type="submit" value="Submit">
</form>
</body>
</html>

header("Location: add.php");
