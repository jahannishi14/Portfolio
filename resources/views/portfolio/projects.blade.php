<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nishi | Projects</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #eef2ff, #e0e7ff);
            padding-top: 90px;
        }

        /* UNIFIED NAVBAR WITH BIGGER LOGO */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 70px;

            background: rgba(79, 70, 229, 0.9);
            backdrop-filter: blur(10px);

            display: flex;
            justify-content: space-between;
            align-items: center;

            padding: 0 25px;
            z-index: 9999;
            color: white;

            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            overflow: hidden;
        }

        .logo {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 1px;
            color: white;
            user-select: none;
        }

        nav .nav-links {
            display: flex;
            gap: 18px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            white-space: nowrap;
            transition: .25s ease;
        }

        nav a:hover {
            opacity: 0.8;
            transform: translateY(-2px);
        }

        /* PAGE CONTENT */
        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        h2 {
            text-align: center;
            font-size: 34px;
            margin-bottom: 40px;

            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            -webkit-text-fill-color: transparent;

            animation: fadeIn 1s ease;
        }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 28px;
        }

        .project-card {
            background: rgba(255,255,255,0.6);
            padding: 22px;
            border-radius: 16px;
            box-shadow: 0 12px 35px rgba(0,0,0,0.12);
            backdrop-filter: blur(10px);

            transition: 0.35s ease;
            animation: slideUp 1s ease;
        }

        .project-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 45px rgba(0,0,0,0.20);
        }

        /* PROJECT IMAGE PLACEHOLDER */
        .project-img {
            width: 100%;
            height: 180px;
            background: #dfe3ff;
            border-radius: 12px;
            margin-bottom: 15px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 18px;
            font-weight: 600;
            color: #4f46e5;
        }

        .project-card h3 {
            font-size: 20px;
            margin-bottom: 8px;

            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            -webkit-text-fill-color: transparent;
        }

        .project-card p {
            font-size: 15px;
            color: #4b5563;
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .project-card a {
            display: inline-block;
            padding: 10px 16px;
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            color: white;
            text-decoration: none;
            font-size: 15px;
            border-radius: 8px;
            transition: .25s ease;
        }

        .project-card a:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(124,58,237,0.25);
        }

        footer {
            background: #111827;
            padding: 20px;
            text-align: center;
            margin-top: 60px;
            color: #9ca3af;
        }

        /* ANIMATIONS */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(25px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

<nav>
    <div class="logo">Nishi</div>

    <div class="nav-links">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('education') }}">Education</a>
        <a href="{{ route('projects') }}">Projects</a>
        <a href="{{ route('skills') }}">Skills</a>
        <a href="{{ route('contact') }}">Contact</a>
    </div>
</nav>

<div class="container">
    <h2>My Projects</h2>

    <div class="projects-grid">

        <div class="project-card">
            <div class="project-img">Image Placeholder</div>
            <h3>Project Title 1</h3>
            <p>
                Short description about this project. Mention the tools used,
                key features, or what you learned while building it.
            </p>
            <a href="#">View Details</a>
        </div>

        <div class="project-card">
            <div class="project-img">Image Placeholder</div>
            <h3>Project Title 2</h3>
            <p>
                Write a brief overview of this project. Keep it simple and appealing.
            </p>
            <a href="#">View Details</a>
        </div>

        <div class="project-card">
            <div class="project-img">Image Placeholder</div>
            <h3>Project Title 3</h3>
            <p>
                Add highlights, technologies used, and unique aspects of this project.
            </p>
            <a href="#">View Details</a>
        </div>

    </div>
</div>

<footer>
    © {{ date('Y') }} Monisha Jahan Nishi. All Rights Reserved.
</footer>

</body>
</html>
