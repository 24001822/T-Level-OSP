<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="container">
        <div id="logo"></div>
        <div id="header"></div>
        <div id="navigationBar">
            <a class="link" style="grid-column: 1;text-align: center" href="index.php">Home</a>
            <a class="link" style="grid-column: 2;text-align: center" href="weather.php">Weather</a>
            <a class="link" style="grid-column: 3;text-align: center" href="dashboard.php">Air Dashboard</a>
            <a class="link" style="grid-column: 4;text-align: center;" href="advice.php">Advice</a>
            <?php
            session_start();
            if (isset ($_SESSION['user'])){
                echo "<a class='link' style='grid-column: 5;text-align: center; border-right:0px' href='loggedIn.php'>Account</a>";
            } else {
                echo "<a class='link' style='grid-column: 5;text-align: center; border-right:0px' href='login.php'>Login</a>";
            };
            ?>
        </div>
        <div id="welcome">Welcome</div>
        <div id="content">
            <div id="loginBox">
                <form method="POST" action="process-signup.php">
                    Email   :<input type="email" name="email"><br>
                    Password:<input type="password" name="password"><br>
                    Repeat Password:<input type="password" name="repeatPassword"><br>
                    <input type="submit" name="submit"><br>
                </form>
                <a style="color: var(--dark);" href="login.php">Already have an account? Click here to login.</a>
            </div>
        </div>

        <div id="footer">Footer</div>
    </div>
</body>
</html>