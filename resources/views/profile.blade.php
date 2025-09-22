<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>My Profile</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite('resources/js/profile.js')
    <style>body { margin:0; font-family: system-ui, -apple-system, 'Segoe UI', Roboto, Arial; }</style>
</head>
<body>
    <div id="profile-app"></div>
</body>
</html>
