<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nishi | Education</title>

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

        /* UNIFIED NAVBAR WITH BIGGER NISHI LOGO */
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

        .container {
            max-width: 900px;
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

        .edu-card {
            background: rgba(255,255,255,0.6);
            padding: 25px;
            border-radius: 16px;
            margin-bottom: 25px;
            box-shadow: 0 12px 35px rgba(0,0,0,0.12);
            backdrop-filter: blur(10px);
            animation: slideUp .9s ease;
            transition: .3s ease;
        }

        .edu-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 45px rgba(0,0,0,0.18);
        }

        .edu-card h3 {
            font-size: 22px;

            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            -webkit-text-fill-color: transparent;

            margin-bottom: 5px;
        }

        .institution {
            font-size: 17px;
            color: #374151;
            margin-bottom: 8px;
        }

        .year {
            font-size: 15px;
            color: #6b7280;
            margin-bottom: 15px;
        }

        .edu-card p {
            font-size: 15px;
            color: #4b5563;
            line-height: 1.7;
        }

        footer {
            background: #111827;
            padding: 20px;
            text-align: center;
            margin-top: 60px;
            color: #9ca3af;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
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
    <h2>My Education</h2>

    <div class="edu-card">
        <h3>Bachelor of Science</h3>
        <div class="institution">Daffodil International University</div>
        <div class="year">2022 – Present</div>
        <p>
            CGPA : 3.5
        </p>
    </div>

    <div class="edu-card">
    <h3>Higher Secondary Certificate (HSC)</h3>
    <div class="institution">Gurudayal Govt. College, Kishoreganj</div>
    <div class="year">Completed 2020</div>
    <p>
        GPA: <strong>5.00</strong><br>
        Successfully completed HSC with outstanding academic performance from
        Gurudayal Government College, Kishoreganj.
    </p>
</div>

<div class="edu-card">
    <h3>Secondary School Certificate (SSC)</h3>
    <div class="institution">S.V Govt Girls' High School, Kishoreganj</div>
    <div class="year">Completed 2018</div>
    <p>
        GPA: <strong>5.00</strong><br>
        Achieved excellent academic results during SSC studies at
        S.V Government Girls' High School, Kishoreganj.
    </p>
</div>

</div>

<footer>
    © {{ date('Y') }} Monisha Jahan Nishi. All Rights Reserved.
</footer>

</body>
</html>
