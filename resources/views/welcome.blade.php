
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio | Angelica Lomarda</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f8f5fc;
            color: #333;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 8%;
            background: white;
        }

        nav h2 {
            color: #660066;
        }

        nav a {
            text-decoration: none;
            color: #444;
            margin-left: 25px;
        }

        nav a:hover {
            color: #660066;
        }

        .hero {
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 60px 12%;
            gap: 50px;
        }

        .hero-text {
            max-width: 550px;
        }

        .hero-text h3 {
            color: #8b4a9c;
            margin-bottom: 15px;
        }

        .hero-text h1 {
            font-size: 52px;
            color: #660066;
            margin-bottom: 20px;
        }

        .hero-text p {
            font-size: 17px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .hero-text a {
            display: inline-block;
            background: #660066;
            color: white;
            padding: 13px 28px;
            border-radius: 6px;
            text-decoration: none;
        }

        .hero-image {
            width: 300px;
            height: 300px;
            border: 8px solid #660066;
            border-radius: 50%;
            background: #e8d8ed;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #660066;
            text-align: center;
            padding: 20px;
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 20px;
            }

            nav a {
                margin: 0 8px;
            }

            .hero {
                flex-direction: column-reverse;
                text-align: center;
            }

            .hero-text h1 {
                font-size: 38px;
            }
        }
    </style>
</head>

<body>

    <nav>
        <h2>My Portfolio</h2>

        <div>
            <a href="/">Home</a>
            <a href="#about">About</a>
            <a href="#projects">Projects</a>
            <a href="#contact">Contact</a>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-text">
            <h3>Hello, welcome to my portfolio!</h3>

            <h1>I'm Angelica Lomarda</h1>

            <p>
                An Information Systems student currently learning
                technology, web development, and acquiring new skills.
                Welcome to my personal portfolio!
            </p>

            <a href="#about">Get to Know Me</a>
        </div>

        <div class="hero-image">
            Your Photo Here
        </div>
    </section>

    <section id="about" style="padding: 80px 12%; background: white;">
        <h1>About Me</h1>
        <p style="margin-top: 20px; line-height: 1.8;">
            I am an Information Systems student passionate about
            technology, creativity, and continuous learning.
        </p>
    </section>

    <section id="projects" style="padding: 80px 12%;">
        <h1>My Projects</h1>
        <p style="margin-top: 20px;">My projects will be displayed here.</p>
    </section>

    <section id="contact" style="padding: 80px 12%; background: white;">
        <h1>Contact Me</h1>
        <p style="margin-top: 20px;">Email: your-email@example.com</p>
    </section>

</body>
</html>
