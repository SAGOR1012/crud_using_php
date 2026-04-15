<?php
include("connection.php");
error_reporting(0);

$query = "SELECT * FROM user_info";
$data = mysqli_query($conn, $query);

$totalRows = mysqli_num_rows($data);

if ($totalRows > 0) {
    echo "<center><table border ='1' cellpadding = '7' width = '70%'>";
    echo "<h1 align ='center' >Display all records</h1>";
    echo "<tr>
            <th width =' 10%'>No</th>
            <th width =' 10%'>Name</th>
            <th width =' 20%'>Email</th>
            <th width =' 20%'>Password</th>
            <th width =' 10%'>Area</th>
            <th width =' 30%'>Address</th>
            <th width =' 10%' colspan ='2'>Operation</th>
          </tr>
         
          ";

    while ($result = mysqli_fetch_assoc($data)) {
        echo "<tr>
                <td>" . $result['no'] . "</td>
                <td>" . $result['name'] . "</td>
                <td>" . $result['email'] . "</td>
                <td>" . $result['password'] . "</td>
                <td>" . $result['area'] . "</td>
                <td>" . $result['address'] . "</td> 
                <td>
                <a href='update.php?no=" . $result['no'] . "'>Update</a>
                </td> 
                <td>
               <?php
<td>
                <a href='delete.php?no=" . $result['no'] . "' onclick='return checkDelete()'>Delete</a>
</td>                </td>

              </tr>";

    }

    echo "</table> </center>";
} else {
    echo "There is no record in this table";
}
?>
<script>

    function checkDelete() {
        return confirm('Are you Sure to you want to delete this record ?')
    }
</script>