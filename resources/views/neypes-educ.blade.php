<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEYPES | EDUCATION</title>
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
    <form action="/neypes" method="GET">
            <button type="submit"class="btn btn-outline-secondary fs-4">BACK</button>
        </form>
        <h1 class="card-header header-text text-center">NEYPES | EDUCATION</h1> <br>
        
        <div class="progress">
            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%;"></div>
        </div> <br>

         <div class="info">
            <h1>ELEMENTARY</h1>
            <h2>School: Bacnotan Central School</h2>
            <h2>Year Graduated: Transferred</h2>
            <h2>School: Aroas Elementary School</h2>
            <h2>Year Graduated: 2014</h2>
            <br>
            <h1>HIGH SCHOOL</h1>
            <h2>Junior High School: Agno National High School</h2>
            <h2>Year Graduated: 2018</h2>
            <h2>Senior High School: Agno National High School</h2>
            <h2>Year Graduated: 2020</h2>
        </div>
</body>
</html>