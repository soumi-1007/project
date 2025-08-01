
<?php
$registered=0;
$userexists=0;
if($_SERVER['REQUEST_METHOD']=='POST'){
    include 'conn.php';
    $role=$_POST['role'];
    $fname=$_POST['fname'];
    $uname=$_POST['uname'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $password=$_POST['password'];
    $sql="SELECT * FROM signup WHERE fname='$fname' ";
    $result=mysqli_query($conn,$sql);
    if($result){
        $num=mysqli_num_rows($result);
        if($num>0){
            $userexists=1;
        }
        else{
            $sql="INSERT INTO signup(role,fname,uname,email,phone,password)VALUES('$role','$fname','$uname','$email','$phone','$password')";
            $result=mysqli_query($conn,$sql);
            if($result){
                $registered=1;
            }
            else{
                die(mysqli_error($conn));
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>
        function formValidation(){
            let x = document.forms["form2"]["email"].value;
            let y = document.forms["form2"]["password"].value;
            if(x==""||y==""){
                alert("Email and password must be filled out");
                return false;
            }
        }
        </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>

    form {

    width: 500px;
    padding: 50px;
    border: 1px solid #ccc;
    border-radius: 25px;
    background-color: #ded7de;
    font-size: 18px;
}

input {
    width: 100%;
    padding: 8px;
    margin-top: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
}
body {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    background-color: #f4f4f4;
}
body{
    background-image: url("img.jpeg");
    background-size: 100%;
    background-position: top;
    background-repeat: no-repeat;
     background-position: 2% 8%;

}
</style>
</head>
<body>
    <centre>
    <form action="signup.php" method="POST" id="form2" name="form1" onsubmit="return formValidation()">
         <h1>Library Signup</h1>
       <label>User Role:</label>
        <select id="role" name="role">
            <option value="Student">Student</option>
            <option value="Teacher">Teacher</option>
            <option value="Librarian">Librarian</option>
        </select><br><br>
        <label>Full Name:</label>
        <input type="text"  placeholder="Enter full name" name="fname" ><br><br>

        <label>Username:</label>
        <input type="text"  placeholder="Enter username" name="uname" ><br><br>

        <label>Email Address:</label>
        <input type="email"  placeholder="Enter email" name="email"><br><br>

        <label>Phone Number:</label>
        <input type="tel"  placeholder="Enter phone number" name="phone"><br><br>

        <label>Password:</label>
        <input type="password"  placeholder="Enter password" name="password"><br><br>

        <input type="submit" value="Sign Up">
        <br><br>
        <?php
        if($userexists){
            echo"User Already Exists...";
        }
        if($registered){
            echo"Registered Successfully...";
        }
        ?>
    </form>
    </centre>
</body>
</html>