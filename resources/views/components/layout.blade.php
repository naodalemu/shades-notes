<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/x-icon" href="/icon.svg">
    <title>Shades | A Notes App</title>
    @vite(["resources/css/app.css", "resources/js/app.js"])
    @lemonJS
</head>
<body class="">
    {{ $slot }}
</body>
</html>