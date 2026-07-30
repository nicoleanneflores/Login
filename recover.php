<?php

include "includes/database.php";

$message="";

if(isset($_POST['submit'])){

$email=$_POST['email'];

$sql="SELECT * FROM users WHERE email='$email'";

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){

    header("Location: new_password.php?email=$email");

}else{

    $message="Email address not found.";

}

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Forgot Password</title>

<link rel="stylesheet" href="css/theme.css">

</head>

<body>

<div class="container">

<h2>
Forgot Password
</h2>

<p>
<?php echo $message; ?>
</p>

<form method="POST">

<input
type="email"
name="email"
placeholder="Enter your email"
required>

<button name="submit">

Continue

</button>

</form>

<p>

<a href="signin.php">
Back to Login
</a>

</p>

</div>

</body>

</html>