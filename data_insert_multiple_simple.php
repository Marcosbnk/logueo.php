 <?php
require_once 'check_auth.php';

include ("config.php");

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully<br>";

// Prepare the multiple query
$sql = "INSERT INTO MyGuests (firstname, lastname, email, phone, cod_user)
VALUES ('John', 'Doe', 'john@example.com', '666666666', 'u12345');";
$sql .= "INSERT INTO MyGuests (firstname, lastname, email, phone, cod_user)
VALUES ('Mary', 'Moe', 'mary@example.com', '777777777', 'u54321');";
$sql .= "INSERT INTO MyGuests (firstname, lastname, email, phone, cod_user)
VALUES ('Julie', 'Dooley', 'julie@example.com', '888888888', 'u51324')";

if (mysqli_multi_query($conn, $sql)) {
  echo "New records created successfully";
} else {
  echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?> 
