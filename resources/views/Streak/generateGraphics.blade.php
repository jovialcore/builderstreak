<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Streak Society</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .streak-card {
            background-color: #3498db;
            /* New primary color */
            border-radius: 20px;
            padding: 25px;
            width: 320px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .header {
            background-color: #2ecc71;
            /* New accent color */
            color: white;
            padding: 8px 15px;
            border-radius: 15px;
            display: inline-block;
            font-weight: bold;
            margin-bottom: 15px;
            font-size: 16px;
            text-transform: uppercase;
        }

        .streak-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .streak-count {
            font-size: 64px;
            font-weight: bold;
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .day-streak {
            color: #ecf0f1;
            /* Light text color */
            font-size: 24px;
            margin-top: -10px;
        }

        .fire-icon {
            font-size: 64px;
            margin-left: 20px;
        }

        .achievement {
            background-color: #ecf0f1;
            /* Light background for achievements */
            border-radius: 15px;
            padding: 15px;
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .achievement-icon {
            background-color: #e74c3c;
            /* New color for achievement icons */
            color: white;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-right: 15px;
            font-size: 24px;
        }

        .achievement-text {
            color: #34495e;
            /* Dark text for readability */
            font-size: 14px;
            flex-grow: 1;
        }

        .progress-bar {
            background-color: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            height: 10px;
            margin-top: 15px;
            overflow: hidden;
        }

        .progress {
            background-color: #f39c12;
            /* New progress bar color */
            height: 100%;
            width: 75%;
            /* Adjust based on actual progress */
        }

        .motivation {
            color: #ecf0f1;
            /* Light text color */
            font-style: italic;
            text-align: center;
            margin-top: 15px;
            margin-bottom: 30px;
        }
    </style>
</head>

<body>
    <div class="streak-card">
        <div class="header">#BuildInPublic Streak</div>
        <div class="streak-info">
            <div>
                <div class="streak-count">7</div>
                <div class="day-streak">day streak!</div>
            </div>
            <div class="fire-icon">🔥</div>
        </div>
        <div class="achievement">
            <div class="achievement-icon">🌟</div>
            <div class="achievement-text">You've set a new personal best! Keep the momentum going!</div>
        </div>
        <div class="achievement">
            <div class="achievement-icon">📈</div>
            <div class="achievement-text">Average engagement up by 15% this week!</div>
        </div>
        <div class="progress-bar">
            <div class="progress"></div>
        </div>
        <div class="motivation">"You have been consistent in your own way"</div>

        <div class="" style="color: white; font-weight:bold; font-size:12px; text-align:end">...create your streak today <span style="background: rgb(255, 0, 0); color:white; padding:3px; border-radius: 5px; margin-top:40px">builderstreak.com</span></div>

    </div>
</body>

</html>
