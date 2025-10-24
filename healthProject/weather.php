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
        <div id="content" style="display: grid;grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr;font-size: 14px;align-content: center;">
            <?php
                session_start();
                ini_set('display_errors', 1);
                ini_set('display_startup_errors', 1);
                error_reporting(E_ALL);

                function splitTime($time) {
                    $time = str_split($time, 4);
                    return $time[3];
                    };

                if (isset($_SESSION['postcode'])) {
                
                    $url = "https://api.postcodes.io/postcodes/".$_SESSION['postCode'];

                    $response = file_get_contents($url);
                    $data = json_decode($response, true);

                    $long = $data['result']['longitude'];
                    $lat = $data['result']['latitude'];


                    $url = "https://api.open-meteo.com/v1/forecast?latitude=".$lat."&longitude=".$long."&daily=precipitation_sum,precipitation_probability_max,sunrise,sunset,temperature_2m_max,temperature_2m_min&timezone=GMT";

                } else {
                    $url = "https://api.open-meteo.com/v1/forecast?latitude=0&longitude=0&daily=precipitation_sum,precipitation_probability_max,sunrise,sunset,temperature_2m_max,temperature_2m_min&timezone=GMT";
                };
                $response = file_get_contents($url);
                $data = json_decode($response, true);


                for ($x = 0; $x <= 6; $x++) {
                    echo "<div id='weather'>" .
                        "Day:"."<br>".$data['daily']['time'][$x] . "<br>" .
                        "Precipitation:"."<br>".$data['daily']['precipitation_sum'][$x] . "<br>" .
                        "Precip Probability"."<br>".$data['daily']['precipitation_probability_max'][$x] . "<br>" .
                        "Sunrise Time:"."<br>".splitTime($data['daily']['sunrise'][$x]) ."am". "<br>" .
                        "Sunset Time:".splitTime($data['daily']['sunset'][$x]) . "pm"."<br>" .
                        "Temperature Max:"."<br>".$data['daily']['temperature_2m_max'][$x] . "°C"."<br>" .
                        "Temperature Min:"."<br>".$data['daily']['temperature_2m_min'][$x] . "°C"."<br>" .
                        "</div>";
                    }

                ?>
        </div>
        <div id="footer">Footer</div>
    </div>
</body>
</html>

