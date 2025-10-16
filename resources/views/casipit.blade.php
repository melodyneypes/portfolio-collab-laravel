<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CASIPIT | PORTFOLIO</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style>
        header{
            margin: 50px;
            padding: 50px;
        }
        h1{
            font-size: 50px;
        }
        .angela{
            height: auto;
            width: 400px;
            display: block;
            margin: auto;
            border-radius: 50px;
            box-shadow: 2px 2px 4px gray;
        }

        .angela:hover{
            transform: scale(1.06);
            box-shadow: 2px 2px 4px gray;
        }
        .buttons{
            display: flex;
            margin-left: 270px;
        }
        .btn{
            margin-right: 20px;
        }
    </style>
</head>
<body class="bg-success">
<header class="card bg-light">
<form action="/" method="GET">
            <button type="submit"class="btn btn-outline-secondary fs-4">BACK</button>
        </form>
    <img src="{{ asset('images/anglea-1.jpg') }}" alt="Angela" class="angela"> <br>
    <h1 class="card-header header-text text-center">CASIPIT, ANGELA JADE C.</h1> <br>

    <div class="buttons">
        <form action="/casipit-about" method="GET" class="text-center">
            <button type="submit"class="btn btn-outline-info fs-4">ABOUT ME</button>
        </form> <br>

        <form action="/casipit-educ" method="GET" class="text-center">
            <button type="submit"class="btn btn-outline-info fs-4">EDUCATION</button>
        </form> <br>

        <form action="/casipit-skill" method="GET" class="text-center">
            <button type="submit"class="btn btn-outline-info fs-4">SKILLS</button>
        </form>
        <form action="/casipit-motto" method="GET" class="text-center">
            <button type="submit"class="btn btn-outline-info fs-4">MOTTO</button>
        </form>
    </div>
</header>
</body>
</html>