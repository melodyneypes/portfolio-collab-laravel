<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OUR PERSONAL PORTFOLIO</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style>
        header{
            margin: 100px;
            padding: 100px;
        }
        h1{
            font-size: 100px;
            overflow: hidden; 
            white-space: nowrap; 
            animation: typing 5s steps(80, end) forwards;
        }
        @keyframes typing {
            0% { width: 0; }
            100% { width: 100%; }
        }
        h2{
            font-size: 30px;
        }
        .buttons{
            display: flex;
            margin-left: 150px;
        }
        .btn{
            margin-right: 20px;
        }
    </style>
</head>
<body class="bg-dark">
    <header class="card bg-light">
        <h1 class="card-header header-text">HELLO, </h1>
        <br>

        <h2 class="text-center">WELCOME TO OUR PERSONAL PORTFOLIO!!</h2> <br>
        <div class="buttons">
        <form action="/neypes" method="GET" class="text-center">
            <button type="submit" class="btn btn-primary fs-4">NEYPES, MELODY C.</button>
        </form> <br>

        <form action="/casipit" method="GET" class="text-center">
            <button type="submit" class="btn btn-primary fs-4">CASIPIT, ANGELA JADE C.</button>
        </form>
        </div>
    </header>
</body>
</html>