@extends('layouts.app')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>

    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #b6b9bd, #221f28);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .profile-card {
            background: #173a92;
            padding: 40px 50px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .profile-name {
            font-size: 2rem;
            font-weight: 700;
            color: #e3e8ed;
            margin-bottom: 10px;
        }

        .profile-degree {
            font-size: 1.1rem;
            color: #e0e4e9;
            letter-spacing: 0.5px;
        }
        .profile-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.profile-action {
    margin-top: 20px;
}
    </style>
</head>
<body>

    <div class="profile-wrapper">
    <div class="profile-card">
        <div class="profile-name">
            Renee Clint Gortifacion
        </div>
        <div class="profile-degree">
            Master of Science in Information Technology
        </div>
    </div>

    <div class="profile-action">
        <a href="{{ route('login') }}" class="btn btn-secondary">
            Back
        </a>
    </div>
</div>
</body>
</html>
