<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEYPES | SKILLS</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style>
        header{
            margin: 100px;
            padding: 50px 100px 100px 100px;
        }
        h1{
            font-size: 50px;
        }
        .skills, .tools{
            margin-left: 100px;;
        }
        .logo{
            height: auto;
            width: 100px;
        }
        .logo-il, .logo-vs{
            height: 50px;
        }
        .outputs{
            height: auto;
            width: 900px;
            display: block;
            margin: auto;
            box-shadow: 2px 2px 4px gray;
        }
    </style>
</head>
<body class="bg-success">

    <header class="card bg-light">
    <form action="/neypes" method="GET">
            <button type="submit"class="btn btn-outline-secondary fs-4">BACK</button>
        </form>
        <h1 class="card-header header-text text-center">NEYPES | SKILLS</h1> <br>
        <div class="progress">
            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%;"></div>
        </div> <br>

         <div class="skills">
            <h1>Skills And Abilities</h1>
            <h2>Technical Skills</h2>
            <ul>
                <li>Data Entry</li>
                <li>Management</li>
                <li>C & C++ (Basic)</li>
                <li>Java (Intermediate)</li>
                <li>UI Design</li>
                <li>Graphic Design</li>
                <li>Thumbnail Design</li> 
                <li>Web Design</li>
                <li>Prototyping</li>
            </ul>
            <h2>Soft Skills</h2>
            <ul>
                <li>Time Management</li>
                <li>Attention to Detail</li>
                <li>Communication (English, Tagalog)</li>
                <li>Problem Solving</li>
                <li>Flexible</li>
            </ul>
        </div>

        <div class="tools">
        <h1>Tools Proficiency</h1>
        <img src="{{ asset('images/tools-img/ms-office.png') }}" alt="MS" class="logo">
        <img src="{{ asset('images/tools-img/google-workspace.png') }}" alt="Google Workspace" class="logo">
        <img src="{{ asset('images/tools-img/canva.png') }}" alt="Canva" class="logo">
        <img src="{{ asset('images/tools-img/ps.png') }}" alt="Photoshop" class="logo">
        <img src="{{ asset('images/tools-img/il.png') }}" alt="Illustrator" class="logo-il">
        <img src="{{ asset('images/tools-img/cc.png') }}" alt="CapCut" class="logo">
        <img src="{{ asset('images/tools-img/figma.png') }}" alt="Figma" class="logo">
        <img src="{{ asset('images/tools-img/vs.png') }}" alt="Visual Studio Code" class="logo-vs">
            <ul>
                <li>MS Office (Word, Excel, PowerPoint, Access)</li>
                <li>Google Workspace (Docs, Sheets)</li>
                <li>Canva</li>
                <li>Adobe Photoshop (Intermediate)</li>
                <li>Adobe Illustrator (Basic)</li>
                <li>CapCut</li>
                <li>Figma (Intermediate)</li>
                <li>Visual Studio Code (HTML, CSS, Bootstrap, PHP)</li>
            </ul>
        </div>
        <div class="progress">
            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%;"></div>
        </div> <br>

        <div class="sample">
        <h1>Sample Outputs</h1> <br>
        <h2>Thumbnail Designs Using Adobe Photoshop CS6</h2> <br>
        <img src="{{ asset('images/amv-thumbnail_watermarked.jpg') }}" alt="Thumbnail" class="outputs"> <br> <br>
        <img src="{{ asset('images/High-Card-Finn.jpg') }}" alt="Thumbnail" class="outputs"> <br> <br>

        <br>
        <h2>Web Designing Using HTML/CSS/Bootstrap</h2> <br>
        <img src="{{ asset('images/cbt-fest.jpg') }}" alt="Web" class="outputs"> <br> <br>
        <img src="{{ asset('images/e-commerce.jpg') }}" alt="Web" class="outputs"> <br> <br>
        <img src="{{ asset('images/web-blog.jpg') }}" alt="Web" class="outputs"> <br> <br>

        <br>
        <h2>Prototype Design Using Figma</h2> <br>
        <img src="{{ asset('images/web-figma.jpg') }}" alt="Prototype" class="outputs"> <br> <br>
        <img src="{{ asset('images/app-1.jpg') }}" alt="Prototype" class="outputs"> <br> <br>
        <img src="{{ asset('images/app-2.jpg') }}" alt="Prototype" class="outputs"> <br> <br>
        <br>
    </div>
</body>
</html>