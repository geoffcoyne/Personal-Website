<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = htmlspecialchars(strip_tags(trim($_POST['name'])));
    $email   = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars(strip_tags(trim($_POST['message'])));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: about.php?status=error');
        exit;
    }

    $to      = trim(file_get_contents('/etc/myEmail'));
    $subject = "Contact form message from $name";
    $body    = "Name: $name\nEmail: $email\n\nMessage:\n$message";
    $headers = "From: noreply@noreply.geoffcoyne.com\r\nReply-To: $email\r\n";

    if (mail($to, $subject, $body, $headers)) {
        header('Location: about.php?status=sent');
    } else {
        header('Location: about.php?status=error');
    }
    exit;
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Geoffrey's Site</title>
        <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
        <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
        <link rel="manifest" href="/site.webmanifest">
        <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
        <meta name="msapplication-TileColor" content="#da532c">
        <meta name="theme-color" content="#ffffff">
        <link id="stylesheet-link" rel="stylesheet" type="text/css" href="style-lightmode.css">
        <script src="script.js"></script>
    </head>
    <script>
        function openContactWindow() {
            const popup = document.getElementById("contactpopup");
            popup.style.visibility = "visible";
        }
        if (new URLSearchParams(window.location.search).has('status')) {
            openContactWindow();
        }
        //Script to automaticall update my age
        function getAge(dateString){
            const ageTag = document.getElementById("myAge");  
        
            const today = new Date(Date.now());
            const birthDate = new Date(dateString);
            const age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            if (monthDiff < 0 || monthDiff === 0 && today.getDate() - birthDate.getDate() <0) {
                age--;
            }

            ageTag.innerText = age;
            return age;
        }
    </script>
    <body onload="getAge('April 30, 2001 00:00:00')">
        <header>
            <a onclick="switchLights()" title=" Flip the Light Switch"><h1>Geoffrey Coyne</h1></a>
            <div id="links">
                <div><a id="github" href="https://github.com/geoffcoyne"><svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg></a></div>
                <div><a id="linkedin" href="https://www.linkedin.com/in/geoffrey-coyne-46316918b"><svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><title>LinkedIn</title><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg></a></div>
                <div><a id="medium" href="https://medium.com/@gmancoyne"><svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><title>Medium</title><path d="M13.54 12a6.8 6.8 0 01-6.77 6.82A6.8 6.8 0 010 12a6.8 6.8 0 016.77-6.82A6.8 6.8 0 0113.54 12zM20.96 12c0 3.54-1.51 6.42-3.38 6.42-1.87 0-3.39-2.88-3.39-6.42s1.52-6.42 3.39-6.42 3.38 2.88 3.38 6.42M24 12c0 3.17-.53 5.75-1.19 5.75-.66 0-1.19-2.58-1.19-5.75s.53-5.75 1.19-5.75C23.47 6.25 24 8.83 24 12z"/></svg></a></div>
            </div>
        </header> 
        <nav>
            <div class="navbaritem"><a href="index.html">Portfolio</a></div>
            <div class="navbaritem"><a href="blogs.html">Blog</a></div>
            <div class="navbaritem" id="activepage"><a href="about.php">About</a></div>
        </nav>
        <div class="popup" id="contactpopup" style="visibility: hidden;">
            <form class="contact-form" action="about.php" method="POST">
                <div class="close-button" onclick="document.getElementById('contactpopup').style.visibility='hidden'">&times;</div>
                <h2>Contact Me</h2>
                <?php if (isset($_GET['status'])): ?>
                    <?php if ($_GET['status'] === 'sent'): ?>
                        <p style="color: green;">Message sent!</p>
                    <?php else: ?>
                        <p style="color: red;">Something went wrong. Please try again.</p>
                    <?php endif; ?>
                <?php endif; ?>
                <div class="form-row">
                    <label>Name:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-row">
                    <label>Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-row">
                    <label>Message:</label>
                    <textarea id="message" name="message" required></textarea>
                </div>
                <button type="submit">Send</button>
            </form>
        </div>
        <article>
            <div class="post">
                <h2>About Me</h2>
                <div class="postcontent">
                    <div class="posttext">
                        <p>Hi! I'm Geoffrey Coyne, I'm a <span id="myAge"></span> year old Facility Records Technician at Louisville Gas and Electric. At work I use GIS to keep accurate records of Louisville and its surrounding area's electric assets. Through my geography classes at the University of Louisville and work at TreesLouisville, I learned how to look at problems through a spatial lens and answer the question "Why is <i>X</i> where it is". I have a strong understanding of ArcGIS Pro,  GE Smallworld, and QGis. Aside from geography, I have learned a fair amount about programming and have a good understanding of Python, Javascript, Arcade, SQL, and Rust. Outside of my academic interests I am passionate about music and I enjoy playing video games, watching TV, and riding my bike.</p>
                        <div class="postimage">
                            <a href="media/about/me.jpg"><image src="media/about/me.jpg" class="image"></image></a>
                        </div>
                        <p class="postlink"><a type="button" onclick="openContactWindow()">Contact Me</a></p> 
                    </div> 
                </div>
            </div>
        </article>        
    </body>

</html>