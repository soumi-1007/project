<?php
$logged=0;
$invalid=0;
if($_SERVER['REQUEST_METHOD']=='POST'){
    include 'conn.php';
    $uname=$_POST['uname'];
    $password=$_POST['password'];
    $sql="SELECT * FROM signup WHERE uname='$uname' AND password='$password'";
    $result=mysqli_query($conn,$sql);
    if($result){
        $num=mysqli_num_rows($result);
    if($num>0){
        $logged=1;
    }
    else{
        $invalid=1;
    }
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>
        function formValidation(){
            let x = document.forms["form3"]["uname"].value;
            let y = document.forms["form3"]["password"].value;
            if(x==""||y==""){
                alert("username and password must be filled out");
                return false;
            }
        }
        </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">S
    <title>Document</title>
    <style>
    form {
    width: 300px;
    padding: 50px;
    border: 1px solid #ccc;
    border-radius: 25px;
    background-color: #f1ecec;
    text-align: center;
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
    background-color: #f4eded;
}
body{
    background-image: url("book.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}
input[type="submit"]:hover {
            background-color: rgb(132, 132, 130);
        }
</style>
</head>
<body>
    <div>
    <centre>
    <form action="login.php" method="POST" id="form3" name="form4" onsubmit="return formValidation()">
        <h1>Login</h1>
    
        <label>Username:</label><br>
        <input type = "text" name="uname" placeholder="Enter the name">
        <br><br>
        <label>Password:</label><br>
        <input type = "password" name="password" placeholder = "Enter password" >
        <br><br>
        <input type="submit" value="Login">
        <br><br>
        <h3>Create Account</h3>
        <a href="https://http://127.0.0.1:5500/signup.html/~24csee16/signup.php">
  <button type="button" class="btn btn-link">Sign Up</button>
</a>
<br><br>
<?php
if($invalid)
{
    echo"Error : Invalid Credentials.";
}
else{
    echo"Logged in successfully.";
}
?>
    </form>
    </centre>
    </div>
    </centre>
</body>
</html>