<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Prueba Archivos</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 p-6">
    <div id="app" class="max-w-4xl mx-auto">
        <file-upload @uploaded="$root.$emit('uploaded')"></file-upload>
        <file-list></file-list>
    </div>
</body>

</html>