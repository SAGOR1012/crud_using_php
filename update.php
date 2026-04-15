<?php
include("connection.php");

$no = $_GET["no"];

$query = "SELECT * FROM user_info WHERE no = '$no'";
$data = mysqli_query($conn, $query);
$totalRows = mysqli_num_rows($data);
$result = mysqli_fetch_assoc($data);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User From</title>
</head>
<style>
    .main_div {
        border: 1px solid red;
        padding: 20px;
    }
</style>

<body>
    <div class="main_div">
        <h1>Please fill up this form</h1>
        <!-- form  -->
        <form action="#" method="POST">
            <label ' for="">Name:
<input required type="text" name="name" value="<?php echo $result['name']; ?>">
            </label>
            <!-- <label for="">Email:
                <input required type="text" name="email" autocomplete="off">
            </label> -->
            <label for="">Password:
                <input required type="password" name="password" autocomplete="new-password" value = "<?php echo $result['password'] ?> ">
            </label>
            <label for="">Phone: </label>
            <input required type="text" name="number" class="number" value = "<?php echo $result['number'] ?> ">
            <label for="">Area: </label>
            <select name="area" id="">
                <option value="not selected">Select</option>
    <option value="dhaka" <?php if ($result['area'] == "dhaka")
        echo "selected"; ?>>Dhaka</option>
                <option value="khulna" <?php if ($result['area'] == "khulna")
                    echo "selected"; ?>>Khulna</option>
            </select>
            <label for="">Address</label>
<textarea name="address"><?php echo $result['address']; ?></textarea>            <!-- <label for="">Check box</label> -->
            <!-- <input required type="checkbox"> -->
            <span class="checkmark"></span>
       <input type="submit" name="updateDetails" value="Update Details">     <!-- <input  type="submit" name="submit"> -->
        </form>
    </div>
</body>

</html>
<?php

if (isset($_POST['updateDetails'])) {
    $name = $_POST['name'];
    // $email = $_POST['email'];
    $password = $_POST['password'];
    $number = $_POST['number'];
    $area = $_POST['area'];
    $address = $_POST['address'];

    if ($name != '' && $password != '' && $number != '' && $area != '' && $address != '') {

        $query = "UPDATE user_info SET 
                name='$name',
                -- email='$email',
                password='$password',
                number='$number',
                area='$area',
                address='$address'
                WHERE no='$no'
              ";


        if ($data) {
            echo "<script>
        alert('Data updated successfully');
        window.location.href='displayFile.php';
      </script>";
        } else {
            echo "Failed to update";
        }

        // echo "$query";
        $data = mysqli_query($conn, $query);

        if ($data) {
            echo "Data Updated into database";
        }

    } else {
        echo "Please fill the form .";
    }
    ;

}