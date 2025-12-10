<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nishi | Contact</title>

    <!-- FONT AWESOME ICONS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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

        /* SUCCESS MESSAGE */
        #successMessage {
            position: fixed;
            top: 85px;
            left: 50%;
            transform: translateX(-50%);
            background: #10b981;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 9999;
            opacity: 1;
            transition: opacity 0.8s ease;
            font-size: 15px;
        }

        /* NAVBAR */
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
            color: white;
            z-index: 99999;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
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

        /* CONTACT CONTAINER */
        .container {
            max-width: 900px;
            margin: 50px auto;
            background: rgba(255,255,255,0.55);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 12px 35px rgba(0,0,0,0.12);
            backdrop-filter: blur(10px);
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
        }

        .left, .right {
            flex: 1;
            min-width: 260px;
        }

        h2 {
            font-size: 28px;
            margin-bottom: 20px;
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
        }

        .info-box {
            background: rgba(255,255,255,0.65);
            padding: 20px;
            border-radius: 12px;
            line-height: 1.8;
            color: #1e1b4b;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        /* SOCIAL ICONS */
        .social-links {
            margin-top: 18px;
            display: flex;
            gap: 15px;
        }

        .social-links a {
            font-size: 22px;
            color: #4f46e5;
            background: rgba(255,255,255,0.7);
            padding: 10px 12px;
            border-radius: 10px;
            text-decoration: none;
            transition: 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .social-links a:hover {
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            color: white;
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(79,70,229,0.35);
        }

        /* FORM */
        form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        input, textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            background: #f9fafb;
            transition: .25s ease;
        }

        input:focus, textarea:focus {
            border-color: #6366f1;
            background: #fff;
            box-shadow: 0 0 8px rgba(99,102,241,0.3);
        }

        textarea {
            resize: none;
            height: 140px;
        }

        button {
            padding: 14px;
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: .25s ease;
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 18px rgba(124,58,237,0.25);
        }

        footer {
            background: #111827;
            padding: 20px;
            text-align: center;
            margin-top: 60px;
            color: #9ca3af;
        }

        @media (max-width: 760px) {
            .container {
                padding: 25px;
                margin-top: 20px;
            }
            #successMessage {
                top: 75px;
            }
        }
    </style>
</head>

<body>

@if(session('success'))
<div id="successMessage">
    {{ session('success') }}
</div>
@endif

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
    <div class="left">
        <h2>Contact Information</h2>

        <div class="info-box">
            <strong>Name:</strong> Monisha Jahan Nishi <br>
            <strong>Email:</strong> nishi22205101114@diu.edu.bd <br>
            <strong>Phone:</strong> 01775074959 <br>
            <strong>Location:</strong> Dhaka, Bangladesh <br>

            <!-- SOCIAL LINKS HERE -->
            <div class="social-links">
                <a href="https://www.facebook.com/monisha.jahan.nishi" target="_blank"><i class="fab fa-facebook"></i></a>
                <a href="https://github.com/yourprofile" target="_blank"><i class="fab fa-github"></i></a>
                <a href="https://www.instagram.com/monisha.nishi_/" target="_blank"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </div>

    <div class="right">
        <h2>Send a Message</h2>

        <form action="{{ route('contact.store') }}" method="POST">
            @csrf

            <input type="text" name="name" placeholder="Your Name" required>

            <input type="email" name="email" placeholder="Your Email" required>

            <input type="text" name="subject" placeholder="Subject">

            <textarea name="message" placeholder="Your Message" required></textarea>

            <button type="submit">Send Message</button>
        </form>
    </div>
</div>

<footer>
    © {{ date('Y') }} Monisha Jahan Nishi. All Rights Reserved.
</footer>

<script>
    setTimeout(() => {
        const message = document.getElementById('successMessage');
        if (message) {
            message.style.opacity = '0';
            setTimeout(() => message.remove(), 800);
        }
    }, 3000);
</script>

</body>
</html>
