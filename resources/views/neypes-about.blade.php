<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEYPES | ABOUT ME</title>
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
        .melody{
            height: 300px;
            width: 400px;
            display: block;
            margin: auto;
            border-radius: 50px;
            box-shadow: 2px 2px 4px gray;
        }

        .melody:hover{
            transform: scale(1.06);
            box-shadow: 2px 2px 4px gray;
        }
    </style>
</head>
<body class="bg-success">
    <header class="card bg-light">
    <form action="/neypes" method="GET">
            <button type="submit"class="btn btn-outline-secondary fs-4">BACK</button>
        </form>
        <h1 class="card-header header-text text-center">NEYPES | ABOUT ME</h1> <br>
        <img src="{{ asset('images/melody.jpeg') }}" alt="Melody" class="melody"> <br>
        
        <div class="progress">
            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%;"></div>
        </div> <br>

         <div class="info">
            <h2>Name: Melody Cantillo Neypes</h2>
            <h2>Birthday: August 1, 2002 </h2>
            <h2>Age: 22 years old</h2>
            <h2>Address: Agno, Pangasinan</h2>
        </div>
        
    
</body>
</html>