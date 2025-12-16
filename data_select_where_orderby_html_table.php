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

//Lanzamos la consulta
$sql = "SELECT id, firstname, lastname, phone, cod_user FROM MyGuests ORDER BY lastname";
$result = mysqli_query($conn, $sql);

if ($result==false) {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
elseif (mysqli_num_rows($result) > 0) {

  // Convert result to an array so foreach can be used
  $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

  echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Phone</th><th>Cod_user</th></tr>";

  foreach ($rows as $row) {
    echo "<tr>";
    echo "<td>" . $row["id"] . "</td>";
    echo "<td>" . $row["firstname"] . " " . $row["lastname"] . "</td>";
    echo "<td>" . $row["phone"] . "</td>";
    echo "<td>" . $row["cod_user"] . "</td>";
    echo "</tr>";
  }
  echo "</table>";

} else {
  echo "0 results";
}

// Close connection
mysqli_close($conn);
?>