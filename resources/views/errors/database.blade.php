<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PawMart is taking a quick nap</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="error-page">
    <div>
        <div class="big">😴🐶</div>
        <h1>PawMart is taking a quick nap</h1>
        <p class="muted">We couldn't reach the database. Please try again in a moment.</p>
        <a class="btn btn-primary" href="{{ url('/') }}">Try again</a>
    </div>
</div>
</body>
</html>
