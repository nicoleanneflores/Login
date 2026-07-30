<?php

include "includes/database.php";

$message = "";

if(isset($_POST['register'])){

    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if($password != $confirm){

        $message = "Passwords do not match.";

    }
    elseif(!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)){

        $message = "Password must contain at least one CAPITAL letter and one NUMBER.";

    }
    else{

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users
        (fullname, username, email, password)
        VALUES
        ('$fullname','$username','$email','$hashed_password')";

        if(mysqli_query($conn,$sql)){

            $message = "Account created successfully!";

        }else{

            $message = "Username or Email already exists.";

        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Create Account</title>

<link rel="stylesheet" href="css/theme.css">

<style>

.password-container{
    position:relative;
    width:100%;
    margin-bottom:15px;
}

.password-container input{
    width:100%;
    padding-right:45px;
    box-sizing:border-box;
}

.toggle-password{
    position:absolute;
    right:15px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    user-select:none;
    font-size:18px;
    color:#666;
}

.toggle-password:hover{
    color:#000;
}

</style>

</head>


<body>

<div class="container">

<h2>Create Account</h2>


<p>
<?php echo $message; ?>
</p>


<form method="POST">


<input 
type="text"
name="fullname"
placeholder="Full Name"
required>


<input 
type="text"
name="username"
placeholder="Username"
required>


<input 
type="email"
name="email"
placeholder="Email Address"
required>



<div class="password-container">

<input 
type="password"
name="password"
id="password"
placeholder="Password (Example: Password1)"
required>

<span 
class="toggle-password"
onclick="togglePassword('password', this)">
👁
</span>

</div>




<div class="password-container">

<input 
type="password"
name="confirm"
id="confirm"
placeholder="Confirm Password"
required>

<span 
class="toggle-password"
onclick="togglePassword('confirm', this)">
👁
</span>

</div>



<button type="submit" name="register">

Create Account

</button>


</form>


<p>

Already have an account?

<a href="signin.php">
Login
</a>

</p>


</div>



<script>

function togglePassword(id, icon){

    var password = document.getElementById(id);

    if(password.type === "password"){

        password.type = "text";
        icon.innerHTML = "⌣";

    }else{

        password.type = "password";
        icon.innerHTML = "👁";

    }

}

</script>


</body>

</html>