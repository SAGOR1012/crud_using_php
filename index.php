<?php
include("connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User From</title>
</head>
<style>
    .main_div{
border: 1px solid red;
padding: 20px;
    }
</style>
<body>
    <div class="main_div">
        <h1>Please fill up this form</h1>
        <!-- form  -->
         <form action="#" method="POST" >
            <label for="">Name: 

                <input required type="text" name="name" id="">
            </label>
            <label for="">Email: 

                <input required type="text" name="email" autocomplete="off">
            </label>
            <label for="">Email: 
                <input required type="password" name="password" autocomplete="new-password">
            </label>
            <label for="">Phone: </label>
            <input required type="text" name="number" class="number">
            <label for="">Area: </label>
            <select name="area" id="">
                <option value="not selected">Select</option>
                <option value="dhaka">Dhaka</option>
                <option value="khulna">Khulna</option>
            </select>
            <label for="">Address</label>
            <textarea name="address" id="" placeholder="write your address"> </textarea>
            <label for="">Check box</label>
            <input required type="checkbox">
            <span class="checkmark"></span>
            <input required type="submit" name="register">
         </form>
    </div>
</body>

</html>
<?php
if (isset($_POST['register'])){
    $name =$_POST['name'];
    $email =$_POST['email'];
    $password =$_POST['password'];
    $number =$_POST['number'];
    $area =$_POST['area'];
    $address =$_POST['address'];

    if ($name != '' && $email != '' && $password != '' && $number != '' && $area != '' && $address != '') {



        $query = "INSERT INTO user_info (name, email,password, number, area, address) values ('$name','$email','$password','$number','$area','$address')";
        // echo "$query";
        $data = mysqli_query($conn, $query);

        if ($data) {
            echo "Data inserted into database";
        } else
            echo "failed";
    } else {
        echo "Please fill the form .";
    }
    ;

}

?>