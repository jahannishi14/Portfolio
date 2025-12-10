<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nishi | Skills</title>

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

        /* UNIFIED NAVBAR WITH BIGGER LOGO (Copied from Projects page) */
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
            transition: 0.25s ease;
        }

        nav a:hover {
            opacity: 0.8;
            transform: translateY(-2px);
        }

        /* PAGE CONTENT */
        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
        }

        h2 {
            text-align: center;
            font-size: 34px;
            margin-bottom: 40px;

            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: fadeIn 1s ease;
        }

        .skill-section h3 {
            font-size: 22px;
            margin: 25px 0 15px;
            color: #4f46e5;
        }

        .skill-row {
            margin-bottom: 18px;
        }

        .skill-label {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 5px;
            color: #1f2937;
        }

        .bar-container {
            width: 100%;
            height: 10px;
            background: #ddd;
            border-radius: 5px;
        }

        .bar {
            height: 100%;
            background: #4f46e5;
            border-radius: 5px;
        }

        .w-95 { width: 95%; }
        .w-90 { width: 90%; }
        .w-88 { width: 88%; }
        .w-85 { width: 85%; }
        .w-80 { width: 80%; }
        .w-75 { width: 75%; }
        .w-70 { width: 70%; }

        footer {
            background: #111827;
            padding: 20px;
            text-align: center;
            margin-top: 60px;
            color: #9ca3af;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

<!-- NAVBAR (Copied EXACTLY from Projects page) -->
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
    <h2>My Skills</h2>

    <div class="skill-section">
        <h3>Frontend Development</h3>

        <div class="skill-row">
            <div class="skill-label">HTML – 95%</div>
            <div class="bar-container"><div class="bar w-95"></div></div>
        </div>

        <div class="skill-row">
            <div class="skill-label">CSS – 90%</div>
            <div class="bar-container"><div class="bar w-90"></div></div>
        </div>

        <div class="skill-row">
            <div class="skill-label">JavaScript – 75%</div>
            <div class="bar-container"><div class="bar w-75"></div></div>
        </div>

        <div class="skill-row">
            <div class="skill-label">Responsive Design – 85%</div>
            <div class="bar-container"><div class="bar w-85"></div></div>
        </div>
    </div>

    <div class="skill-section">
        <h3>Backend Development</h3>

        <div class="skill-row">
            <div class="skill-label">PHP – 80%</div>
            <div class="bar-container"><div class="bar w-80"></div></div>
        </div>

        <div class="skill-row">
            <div class="skill-label">Laravel – 70%</div>
            <div class="bar-container"><div class="bar w-70"></div></div>
        </div>

        <div class="skill-row">
            <div class="skill-label">REST API – 75%</div>
            <div class="bar-container"><div class="bar w-75"></div></div>
        </div>
    </div>

    <div class="skill-section">
        <h3>Database Skills</h3>

        <div class="skill-row">
            <div class="skill-label">MySQL – 85%</div>
            <div class="bar-container"><div class="bar w-85"></div></div>
        </div>

        <div class="skill-row">
            <div class="skill-label">Database Design – 80%</div>
            <div class="bar-container"><div class="bar w-80"></div></div>
        </div>
    </div>

    <div class="skill-section">
        <h3>Other Skills</h3>

        <div class="skill-row">
            <div class="skill-label">Git & GitHub – 85%</div>
            <div class="bar-container"><div class="bar w-85"></div></div>
        </div>

        <div class="skill-row">
            <div class="skill-label">Communication – 90%</div>
            <div class="bar-container"><div class="bar w-90"></div></div>
        </div>

        <div class="skill-row">
            <div class="skill-label">Teamwork – 88%</div>
            <div class="bar-container"><div class="bar w-88"></div></div>
        </div>
    </div>
</div>

<footer>
    © {{ date('Y') }} Monisha Jahan Nishi. All Rights Reserved.
</footer>

</body>
</html>