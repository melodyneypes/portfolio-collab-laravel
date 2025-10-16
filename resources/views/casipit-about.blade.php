<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CASIPIT | ABOUT ME</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style>
        header{
            margin: 100px;
            padding: 50px 100px 100px 100px;
        }
        h1{
            font-size: 50px;
        }
        .info{
            margin-left: 100px;;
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
    </style>
</head>
<body class="bg-success">
    <header class="card bg-light">
    <form action="/casipit" method="GET">
            <button type="submit"class="btn btn-outline-secondary fs-4">BACK</button>
        </form>
        <h1 class="card-header header-text text-center">CASIPIT | ABOUT ME</h1> <br>
        <img src="{{ asset('images/angela.jpg') }}" alt="Angela" class="angela"> <br>
        
        <div class="progress">
            <div class="progress-bar" role="progressbar" style="width: 25%;" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"></div>
            <div class="progress-bar bg-success" role="progressbar" style="width: 50%;" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"></div>
            <div class="progress-bar bg-info" role="progressbar" style="width: 25%;" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>        
        </div> <br>

         <div class="info">
            <h2>Name: Angela Jade C. Casipit</h2>
            <h2>Birthday: March 22, 2023 </h2>
            <h2>Age: 21 years old</h2>
            <h2>Address: Victoria, Alaminos City, Pangasinan</h2>
        </div>
</body>
</html>