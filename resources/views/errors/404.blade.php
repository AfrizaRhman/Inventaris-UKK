<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - You can't access this page</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .error-container {
            text-align: center;
            padding: 2rem;
        }

        .error-image {
            max-width: 400px;
            width: 100%;
            height: auto;
            margin-bottom: 20px;
        }

        .error-message {
            font-size: 1.25rem;
            color: #333333;
            margin-bottom: 25px;
            font-weight: 500;
        }

        .btn-back {
            display: inline-block;
            background-color: #0d6efd;
            color: white;
            text-decoration: none;
            padding: 10px 24px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 1rem;
            transition: background-color 0.2s ease;
            cursor: pointer;
            border: none;
        }

        .btn-back:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>
<body>

    <div class="error-container">
        <!-- Image Error 404 (Pastikan gambar disimpan di public/img/404.png) -->
        <img src="{{ asset('img/404.png') }}" alt="404 Error" class="error-image">
        
        <div class="error-message">
            You can't access this page.
        </div>

        <button onclick="window.history.back()" class="btn-back">
            Back
        </button>
    </div>

</body>
</html>
