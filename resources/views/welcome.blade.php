use App\Models\Post;

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles -->
      
    </head>
    <body class="bg-[#e0e0b9]  text-[#f9f9ea] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
       {{ $posts = \App\Models\Post::all() }}
       <!-- <pre>{{ dd($posts) }}</pre> -->
    </body>
</html>
