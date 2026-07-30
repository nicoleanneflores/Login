<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if(!isset($_SESSION['username']))
{
    header("Location: signin.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Dashboard</title>

<link rel="stylesheet" href="css/theme.css">

</head>

<body>


<script>

let timeLeft = 20;
let timer;

function startTimer(){

    clearInterval(timer);

    timer = setInterval(function(){

        timeLeft--;

        document.getElementById("timer").innerHTML =
        "Session expires in " + timeLeft + " seconds";

        if(timeLeft <= 0){

            clearInterval(timer);

            window.location.href="includes/signout.php";

        }

    },1000);

}

function resetTimer(){

    timeLeft = 20;

    document.getElementById("timer").innerHTML =
    "Session expires in " + timeLeft + " seconds";

}

startTimer();

document.addEventListener("click", resetTimer);

</script>

<div class="dashboard">

    <div class="card">

        <h1>🌸 Welcome Back</h1>

        <h2>
            <?php echo $_SESSION['username']; ?>
        </h2>

        <p class="subtitle">
            You have successfully logged into your account.
        </p>

        <div class="session-box">

            <h3 id="timer">
                Session expires in 20 seconds
            </h3>

        </div>

        <div class="buttons">

            <a href="includes/signout.php" class="logout-btn">
                Logout
            </a>

        </div>

    </div>

</div>

<script>

let timeLeft = 20;
let timer;

function startTimer(){

    clearInterval(timer);

    timer = setInterval(function(){

        timeLeft--;

        document.getElementById("timer").innerHTML =
        "Session expires in " + timeLeft + " seconds";

        if(timeLeft <= 0){

            clearInterval(timer);

            window.location.href="includes/signout.php";

        }

    },1000);

}

function resetTimer(){

    timeLeft = 20;

    document.getElementById("timer").innerHTML =
    "Session expires in " + timeLeft + " seconds";

}

startTimer();

document.addEventListener("click", resetTimer);

</script>

</body>
</html>