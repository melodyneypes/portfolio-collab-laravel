<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CASIPIT | EDUCATION</title>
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
        .info{
            margin-left: 100px;;
        }
    </style>
</head>
<body class="bg-success">
    <header class="card bg-light">
    <form action="/casipit" method="GET">
            <button type="submit"class="btn btn-outline-secondary fs-4">BACK</button>
        </form>
        <h1 class="card-header header-text text-center">CASIPIT | EDUCATION</h1> <br>
         
        <div class="progress">
            <div class="progress-bar" role="progressbar" style="width: 25%;" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"></div>
            <div class="progress-bar bg-success" role="progressbar" style="width: 50%;" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"></div>
            <div class="progress-bar bg-info" role="progressbar" style="width: 25%;" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>        
        </div> <br>

         <div class="info">
            <h1>ELEMENTARY</h1>
            <h2>School: Telbang Elementary School</h2>
            <h2>School Address: Telbang, Alaminos City, Pangasinan</h2>
            <br>
            <h1>JUNIOR HIGH SCHOOL</h1>
            <h2>School: Telbang National High School</h2>
            <h2>School Address: Telbang, Alaminos City, Pangasinan</h2>
            <br>
            <h1>SENIOR HIGH SCHOOL</h1>
            <h2>School: Golden West Colleges</h2>
            <h2>School Address: Poblacion, Alaminos City, Pangasinan</h2>
        </div>
</body>
</html>