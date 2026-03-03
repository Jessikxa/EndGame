<?php

$servername 	= "mysql";
$username	= "root";
$password	= "password";
$database       ="games"; 
$textDisplay = $_POST["message"];

try{
$conn = new mysqli($servername, $username, $password, $database);
	if($conn->connect_error){
		error_log($conn->connect_error);
		exit("DB Connection Failed");
	}
} catch(Exception $e){
	error_log($e);
	exit("DB Connection Failed");
}



// $query = "select * from GAMES";
$sql = "INSERT INTO GAMES (name) VALUES(?)";

// $stmt = $conn->prepare("insert text(text) value(?)");
$stmt = mysqli_stmt_init($conn);

if(! mysqli_stmt_prepare($stmt, $sql)){
    die(mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "s", $textDisplay);

mysqli_stmt_execute($stmt);

echo "you're message: \n";
echo $_POST["message"]; 

echo "<br> Record saved.\n" ;

// mysqli_close($conn);


// $stmt->bind_param("s",$textDisplay);
// $stmt->execute();

// echo $_POST["text"];
// $stmt->close();
// $conn->close();
?>