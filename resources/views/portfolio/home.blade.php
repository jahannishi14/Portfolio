<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nishi | Home</title>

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

        /* UNIFIED NAVBAR */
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

            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            overflow: hidden;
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

        .logo {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 1px;
            color: white;
            cursor: default;
            user-select: none;
        }


        /* HERO SECTION */
        .hero {
            max-width: 1100px;
            margin: 80px auto;
            padding: 50px;

            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            gap: 40px;

            background: rgba(255, 255, 255, 0.45);
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(12px);

            animation: fadeIn 1.2s ease;
        }

        .hero-text {
            flex: 1;
        }

        .hero-text h1 {
            font-size: 45px;
            line-height: 1.2;
            color: #1e1b4b;
            animation: slideLeft 1s ease;
        }

        .hero-text h1 span {
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            -webkit-text-fill-color: transparent;
        }

        .hero-text p {
            margin-top: 15px;
            font-size: 17px;
            color: #4b5563;
            line-height: 1.8;
            animation: slideLeft 1.3s ease;
        }

        .hero-button {
            display: inline-block;
            margin-top: 25px;
            padding: 14px 28px;
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            color: white;
            font-size: 16px;
            border-radius: 10px;
            text-decoration: none;
            transition: 0.3s ease;
            animation: slideLeft 1.5s ease;
        }

        .hero-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 18px rgba(124, 58, 237, 0.3);
        }

        .hero-img {
            flex: 1;
            display: flex;
            justify-content: flex-end;
        }

        .hero-img img {
            width: 280px;
            height: 280px;
            object-fit: cover;
            border-radius: 50%;
            border: 6px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
            animation: fadeIn 1.4s ease;
        }

        /* ABOUT SECTION */
        .section-title {
            text-align: center;
            font-size: 32px;
            margin-top: 60px;
            margin-bottom: 25px;

            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            -webkit-text-fill-color: transparent;

            animation: fadeIn 1.2s ease;
        }

        .about-box {
            max-width: 850px;
            margin: 0 auto 60px;
            padding: 35px;

            background: rgba(255, 255, 255, 0.55);
            border-radius: 15px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);

            font-size: 17px;
            line-height: 1.8;
            color: #374151;

            animation: slideUp 1.3s ease;
        }

        footer {
            background: #111827;
            padding: 20px;
            color: #9ca3af;
            text-align: center;
            margin-top: 60px;
        }

        /* ANIMATIONS */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideLeft {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 760px) {
            .hero {
                flex-direction: column;
                text-align: center;
            }

            .hero-img {
                justify-content: center;
            }

            .hero-img img {
                width: 230px;
                height: 230px;
            }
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

    <div class="hero">
        <div class="hero-text">
            <h1>Hello, I'm <span>Monisha Jahan Nishi</span></h1>
            <p>
                A passionate and dedicated learner who loves exploring technology,
                crafting beautiful web experiences, and continuously improving skills.
                Welcome to my personal portfolio where you can learn more about my journey,
                projects, education, and technical abilities.
            </p>

            <a href="{{ route('contact') }}" class="hero-button">Contact Me</a>
        </div>

        <div class="hero-img">
            <img src="/images/nishi.jpg" alt="Nishi">
        </div>
    </div>

    <h2 class="section-title">About Me</h2>

    <div class="about-box">
        I am <strong>Monisha Jahan Nishi</strong>, a motivated and hardworking learner with
        an interest in technology, creativity, and continuous personal development.
        I aim to build meaningful digital experiences and expand my skills in
        modern web development.
    </div>

    <footer>
        © {{ date('Y') }} Monisha Jahan Nishi. All Rights Reserved.
    </footer>

</body>

</html>