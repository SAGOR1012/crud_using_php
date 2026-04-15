<?php
// include database connection
include("connection.php");
$no = $_GET["no"]; //user id find 

$query = "DELETE FROM user_info WHERE no = '$no'";
$data = mysqli_query($conn, $query); // query exicute korano holo 

if ($data) {
    echo "
    <script> alert('Record Delete Serial no : $no')
    window.location.href='displayFile.php'
    </script>
    ";

} else {
    echo "Failed to delete data ";
}

?>