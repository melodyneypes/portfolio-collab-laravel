<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEYPES | MOTTO</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style>
        header{
            margin: 100px;
            padding: 50px 100px 100px 100px;
        }
        .card-header{
            font-size: 50px;
        }
        h1{
            font-size: 25px;
        }
        h2{
            font-size: 15px;
        }
        i{
            margin-left: 30px;
            font-family: 'Times New Roman', Times, serif;
            font-size: 50px;
        }
    </style>
</head>
<body class="bg-success">
    <header class="card bg-light">
    <form action="/neypes" method="GET">
            <button type="submit"class="btn btn-outline-secondary fs-4">BACK</button>
        </form>
        <h1 class="card-header header-text text-center">NEYPES | MOTTO</h1> <br>
         
        <div class="progress">
            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%;"></div>
        </div> <br>

         <div class="info text-center">
            <h1><i>"Kesa mapunta ka sa iba, mamatay na lang tayong lahat"</i></h1>
        </div>
</body>
</html>