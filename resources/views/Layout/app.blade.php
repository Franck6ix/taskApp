<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>App Task</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">   
</head>

<body>
<div class= "w-full max-w-2xl">
        <!-- header -->
        <div class="">
            <h1 class="text-4xl font-bold text-gray-800 mb-2"> My to do List</h1>
            <p class="text-gray-500">Organisation des taches du jour</p>
        </div>
        @yield('content')
    </div>

    
</body>
</html>