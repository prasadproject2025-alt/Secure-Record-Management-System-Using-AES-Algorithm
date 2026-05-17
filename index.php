<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing Page</title>
    <style>
        /* Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f5f5;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 800px;
            text-align: center;
            padding: 40px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        header h1 {
            font-size: 2.5em;
            font-weight: bold;
            margin-bottom: 10px;
            color: #007bff;
        }

        header .subtitle {
            font-size: 1.2em;
            color: #555;
            margin-bottom: 40px;
        }

        /* Link Buttons */
        .links p {
            margin: 20px 0;
        }

        .links .btn {
            display: inline-block;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 1.1em;
            font-weight: bold;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        /* Primary Button */
        .links .primary-btn {
            background-color: #007bff;
            color: white;
        }

        .links .primary-btn:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }

        /* Secondary Button */
        .links .secondary-btn {
            background-color: #f1f1f1;
            color: #333;
            border: 2px solid #ddd;
        }

        .links .secondary-btn:hover {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
            transform: translateY(-2px);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            header h1 {
                font-size: 2em;
            }

            header .subtitle {
                font-size: 1em;
            }

            .container {
                padding: 20px;
            }

            .links .btn {
                font-size: 1em;
                padding: 12px 25px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <h1>Welcome to the Web App</h1>
            <p class="subtitle">Your gateway to efficient management and service</p>
        </header>

        <div class="links">
            <p><a href="register_manager.php" class="btn primary-btn">Register Manager</a></p>
            <p><a href="manager.php" class="btn secondary-btn">Manager Login</a></p>
            <p><a href="employee.php" class="btn secondary-btn">Employee Login</a></p>
            <p><a href="client.php" class="btn secondary-btn">Client Login</a></p>
        </div>
    </div>
</body>

</html>
