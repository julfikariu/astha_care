<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f9;
        }
        .container {
            text-align: center;
            background: #fff;
            padding: 30px;
            width: 25%;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .container h1 {
            margin-bottom: 20px;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-input {
            padding: 10px;
            width: 100%;
            max-width: 300px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .form-button {
            padding: 10px 20px;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .form-button:hover {
            background: #0056b3;
        }
        .invalid_feedback {
            color: red;
            text-align: left;
            font-size: 12px;
            padding: 10px 0 0 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Welcome</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
            <input type="email" name="email" placeholder="Email" class="form-input" />
            @error('email')
                <div class="invalid_feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <input type="password" name="password" placeholder="Password" class="form-input" />
            @error('password')
                <div class="invalid_feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="form-button">Login</button>
    </form>
</div>
</body>
</html>
