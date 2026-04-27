<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescript Network | Weather</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* Exact color palette pulled from your screenshot */
        :root {
            --bg-deep: #050914;        /* Darkest background */
            --panel-bg: #0d1323;       /* Main chat/panel background */
            --bubble-bg: #0a101d;      /* Slightly darker inner panels */
            --border-color: #1a2639;   /* Subtle panel borders */
            --cyan-glow: #38bdf8;      /* The bright blue text */
            --text-main: #e2e8f0;      /* Off-white readable text */
            --text-muted: #94a3b8;     /* Gray text for timestamps/labels */
            --gold-accent: #fbbf24;    /* Gold dot */
            --error-red: #ef4444;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-deep);
            color: var(--text-main);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* Main App Container */
        .app-container {
            width: 100%;
            max-width: 800px;
            background-color: var(--panel-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        /* Top Header Area */
        .app-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 24px;
            border-bottom: 1px solid var(--border-color);
            background-color: rgba(13, 19, 35, 0.8);
        }

        .header-title {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 18px;
            font-weight: 700;
            color: var(--cyan-glow);
        }

        .header-title svg {
            width: 20px;
            height: 20px;
            fill: var(--cyan-glow);
        }

        .header-status {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            letter-spacing: 0.5px;
        }


        /* Main Content Area */
        .app-body {
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            min-height: 400px;
        }

        /* The Weather Form (Styled like a message input) */
        form {
            display: flex;
            gap: 10px;
            background-color: var(--bubble-bg);
            padding: 12px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }

        input { 
            flex-grow: 1;
            background: transparent;
            border: none;
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            outline: none;
            padding: 0 10px;
        }

        input::placeholder {
            color: var(--text-muted);
        }

        button { 
            background-color: rgba(56, 189, 248, 0.1);
            border: 1px solid rgba(56, 189, 248, 0.3);
            color: var(--cyan-glow);
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        button:hover {
            background-color: rgba(56, 189, 248, 0.2);
            border-color: var(--cyan-glow);
        }

        /* Weather Output Card (Styled like a system message) */
        .weather-message {
            background-color: var(--bubble-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
            max-width: 400px;
            align-self: flex-start;
            position: relative;
        }

        .weather-message .sender {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 15px;
            font-size: 12px;
            font-weight: 600;
            color: var(--gold-accent);
        }

        .weather-message .sender span {
            display: inline-block;
            width: 16px;
            height: 16px;
            background-color: #1e293b;
            border-radius: 4px;
            text-align: center;
            line-height: 16px;
            color: white;
            font-size: 10px;
        }

        .weather-data {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .weather-icon-container img {
            width: 60px;
            height: 60px;
            filter: drop-shadow(0 0 8px rgba(56, 189, 248, 0.4));
        }

        .weather-details h2 {
            font-size: 24px;
            margin-bottom: 4px;
        }

        .weather-details p {
            font-size: 13px;
            color: var(--text-muted);
            margin: 2px 0;
        }

        .weather-details .temp {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        .error-message {
            background-color: rgba(239, 68, 68, 0.1);
            border: 1px solid var(--error-red);
            color: var(--error-red);
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            align-self: flex-start;
        }
    </style>
</head>
<body>

    <div class="app-container">
        <div class="app-header">
            <div class="header-title">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 2H4C2.9 2 2 2.9 2 4V22L6 18H20C21.1 18 22 17.1 22 16V4C22 2.9 21.1 2 20 2ZM20 16H5.17L4 17.17V4H20V16ZM7 9H17V11H7V9Z"/>
                </svg>
                Prescript Network
            </div>
        </div>

        <div class="app-body">
            
            <form action="{{ route('weather.index') }}" method="GET">
                <input type="text" name="city" placeholder="Enter target coordinates (City Name)..." required autocomplete="off">
                <button type="submit">QUERY</button>
            </form>

            @if(isset($error))
                <div class="error-message">
                    SYSTEM ERROR: {{ $error }}
                </div>
            @endif

            @if(!empty($weatherData))
                <div class="weather-message">
                    <div class="sender">
                        <span>S</span> SYSTEM
                    </div>
                    
                    <div class="weather-data">
                        <div class="weather-icon-container">
                            <img src="https://openweathermap.org/img/wn/{{ $weatherData['weather'][0]['icon'] }}@2x.png" alt="Weather icon">
                        </div>
                        
                        <div class="weather-details">
                            <h2>{{ $weatherData['name'] }}, {{ $weatherData['sys']['country'] }}</h2>
                            <div class="temp">{{ round($weatherData['main']['temp']) }}°C</div>
                            <p>STATUS: {{ strtoupper($weatherData['weather'][0]['description']) }}</p>
                            <p>HUMIDITY: {{ $weatherData['main']['humidity'] }}%</p>
                            <p>WIND V: {{ $weatherData['wind']['speed'] }} m/s</p>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>

</body>
</html>