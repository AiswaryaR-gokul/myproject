<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <title>Welcome to PS_Task1</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
        <style>
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background-color: #f8f9fa;
            }
            
            .welcome-container {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }
            
            .welcome-card {
                background: white;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                padding: 40px;
                text-align: center;
                max-width: 500px;
                width: 100%;
            }
            
            .welcome-title {
                color: #6f42c1;
                font-weight: 700;
                margin-bottom: 20px;
            }
            
            .welcome-text {
                font-size: 18px;
                color: #6c757d;
                margin-bottom: 30px;
                line-height: 1.6;
            }
            
            .btn-primary {
                background-color: #6f42c1;
                border-color: #6f42c1;
                padding: 10px 30px;
                font-weight: 600;
                border-radius: 5px;
                transition: all 0.3s ease;
            }
            
            .btn-primary:hover {
                background-color: #5a32a3;
                border-color: #5a32a3;
                transform: translateY(-2px);
            }
        </style>
    </head>
    <body>
        <div class="welcome-container">
            <div class="welcome-card">
                <h1 class="welcome-title">Welcome to PS_Task1</h1>
                <p class="welcome-text">This is a simple landing page for your application. Sign in to access all features and manage your tasks efficiently.</p>
                <a href="{{ route('login') }}" class="btn btn-primary">Log In</a>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    </body>
</html>