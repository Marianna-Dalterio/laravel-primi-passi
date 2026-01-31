<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
</head>

<body>
    @include('Header')
    <main class="container mt-5">
        <h1>{{ $title }}</h1>
        <p class="lead">{{ $description }}</p>
    </main>

</body>

</html>