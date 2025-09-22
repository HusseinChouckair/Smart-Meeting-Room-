<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Homepage</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite('resources/js/homepage.js')
    <style>body { margin:0; font-family: system-ui, -apple-system, 'Segoe UI', Roboto, Arial; }</style>
</head>
<body>
    <div id="app">
    <home-page></home-page>
</div>

</body>
</html>
