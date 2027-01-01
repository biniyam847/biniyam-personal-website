
<?php

$status = $_GET["status"] ?? "";

$feedback = "";
switch ($status) {
    case "success":
        $feedback = "Your message has been sent successfully!";
        break;

    case "empty":
        $feedback = "Please fill in all fields.";
        break;

    case "invalid_name":
        $feedback = "Please enter a valid name.";
        break;

    case "invalid_email":
        $feedback = "Please enter a valid email address.";
        break;

    case "message_too_long":
        $feedback = "Your message is too long.";
        break;

    case "error":
        $feedback = "Something went wrong. Please try again.";
        break;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biniyam Desalegn portfolio</title>
    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <link rel="stylesheet" href="./style.css">
     <link rel="icon" type="image/png" href="./portifolio_pic.png">
  
</head>
<body>
    <header id="header">
    
           <a href="#home" style="text-decoration: none;"> <h1>Biniyam <span style="color: #38bdf8;">Desalegn</span></h1></a>
            <nav>
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#experience">Education & Experience</a>
            <a href="#skill">Skill</a>
            <a href="#project">projects</a>
            <a href="#contact">Contact</a>
            </nav>
            
            <button id="ld-btn"><i class="fa-solid fa-moon"></i></button>
            <a href="#" id="cv">Download cv</a>
           <button id="menu-btn"><i class="fa-solid fa-bars"></i></button>
    </header>
    <main>
        <section id="home">
            <div class="home-content">
                <p class="welcome"></p>
                <h1>Biniyam <span style="color: #28bdf8;">Desalegn</span></h1>
                <h2>Software Engineering student
                <span>& web developer</span>
                </h2>
                <p class="description">
                    I build responsive, user-friendly website and web application while continuously developing my software engineering and full-stack skills.
                </p>
                <div class="home-buttons">
                    <a href="#project" class="btn project-btn" >view my projects</a>
                    <a href="#" class="btn cv-btn">Download cv</a>
                </div>

                <div class="social-links">
                  <a href="https://github.com/biniyam847"><i class="fa-brands fa-github"></i></a>
                  <a href="#" ><i class="fa-brands fa-linkedin"></i></a>
                  <a href="#"><i class="fa-regular fa-envelope"></i></a>
                </div>


            </div>
            <div class="home-image">
                <img src="./portfolio_image.png" alt="profile picture" >

            </div>

        </section>
        <section id="about" class="about">
            <div class="about-side">
                <h2>About Me</h2>
                <p></p>
                <div class="about-image">
                    <img src="./portfolio_image.png" alt="profile picture" >
                </div>
            </div>
            <div class="about-section">
                <h3>Software Engineering Student & Aspiring Full-stack developer</h3>
                <p>I am a third-year software engineering student at Bahir Dar University 
                    with a strong interest in web development and software engineering</p>
                <p>My journey in web development began with HTML and CSS, and I’ve continued to develop my skills in JavaScript to build interactive and dynamic web applications. I'm also expanding my knowledge of Node.js, Express.js, and MySQL as I work toward becoming a well-rounded full-stack developer.
                    I'm passionate about clean design, problem-solving, and turning ideas into practical digital solutions.</p>
           <p>I'm continuously learning, experimenting with new technologies, and building projects that challenge me to improve. 
            My goal is to grow as a developer and create reliable, scalable, and meaningful digital solutions.</p>
            <div class="about-section-cards">
                <div class="about-card">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <h4>Education</h4>
                    <p>software engineering at Bahir Dar University</p>
                </div>
                <div class="about-card">
                    <i class="fa-solid fa-laptop-code"></i>
                    <h4>Focus</h4>
                    <p>Web & Full-stack dev(frontend and backend)</p>
                </div>
                <div class="about-card">
                    <i class="fa-solid fa-location-dot"></i>
                    <h4>Location</h4>
                    <p>Bahir Dar, Ethiopia</p>
                </div>
            </div>
            <a href="#contact" class="about-btn" >let's Work Together</a>
            </div>
        </section>
        <!-- Education & Experience Section -->
<section id="experience">

    <div class="section-heading">
        <h2>Education & Experience</h2>

        <p>
            My academic foundation and practical experience as I grow in the field of software
            development.
        </p>

       
    </div>

    <div class="journey">

        <!-- Education Panel -->
        <div class="journey-panel">

            <span class="journey-label">EDUCATION</span>

            <div class="journey-content">

                <h3>Bachelor of Science in Software Engineering</h3>

                <div class="journey-info">
                    <span>Bahir Dar University</span>
                    <span>Bahir Dar, Ethiopia</span>
                    <span>Third-year student</span>
                </div>

                <p>
                    Currently developing a strong foundation in programming,
                    software design, database systems, and modern web technologies.
                </p>

            </div>

        </div>


        <!-- Experience Panel -->
        <div class="journey-panel">

            <span class="journey-label">EXPERIENCE</span>

            <div class="journey-content">

                <h3>Front-End Developer</h3>

                <div class="journey-info">
                    <span>Personal & Academic Projects</span>
                    <span>Approximately 1 year</span>
                </div>

                <p>
                    Approximately one year of practical experience developing
                    responsive websites and interactive user interfaces.
                    Currently expanding my skills in backend development
                    and database integration.
                </p>

                <div class="technology-list">

                    <span class="technology-heading">TECHNOLOGIES</span>

                    <div class="technology-tags">
                        <span>HTML5</span>
                        <span>CSS3</span>
                        <span>JavaScript</span>
                        <span>Bootstrap</span>
                        <span>PHP</span>
                        <span>MySQL</span>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
        <section id="skill">
            <h2>Technical <span style="color: #38bdf8;">Skills</span></h2>
            <p>curated toolset and architectural component applied across my software 
                <br> engineering coursework and real-world project.</p>
            <div class="skill-grid">

                <div class="skill-card">
                    <div class="skill-card-icon">
                        <i class="fa-solid fa-code"></i>
                        <h3>Frontend</h3>
                    </div>
                <div class="skill-card-content">
                  <div class="skill-list">
                        <div>
                        <i class="fa-brands fa-html5" style="color: orangered;"> </i>
                        <p>  HTML5</p>
                        </div>
                        <div>
                        <i class="fa-brands fa-css3-alt" style="color: #38bdf8;"></i>
                        <p> CSS3</p>
                        </div>
                        <div>
                        <i class="fa-brands fa-square-js" style="color: yellow;"></i> 
                         <p>JavaScript</p>
                        </div>    
                        <div>
                        <i class="fa-brands fa-bootstrap"></i>
                        <p>Bootstrap</p>
                        </div>
                         </div>
                   <div class="skill-list"> 

                        <div>
                        <i class="fa-solid fa-laptop"></i>
                        <p>Responsive Design</p>
                        </div>
                    </div>
                    
                    </div>
                    
        
                </div>

                <div class="skill-card">
                    <div class="skill-card-icon">
                        <i class="fa-solid fa-server"></i>
                        <h3>Backend</h3>
                    </div>
                <div class="skill-card-content">
                  <div class="skill-list">
                        <div>
                        <i class="fa-brands fa-node-js" style="color: green;"></i>
                        <p>Node.js</p>
                        </div>
                        <div>
                        <i class="fa-solid fa-server"></i>
                        <p>Express.Js</p>
                        </div>
                       
                   </div>
                    </div>
                    
        
                </div>

 <div class="skill-card">
                    <div class="skill-card-icon">
                        <i class="fa-solid fa-database"></i>
                        <h3>Database</h3>
                    </div>
                <div class="skill-card-content">
                  <div class="skill-list">
                        <div>
                        <i class="fa-solid fa-database"></i>
                        <p>MySQL</p>
                        </div>
                   </div>
                    </div> 
                </div>

 <div class="skill-card">
                    <div class="skill-card-icon">
                        <i class="fa-solid fa-laptop-code"></i>
                        <h3>Programming</h3>
                    </div>
                <div class="skill-card-content">
                  <div class="skill-list">
                        <div>
                        <i class="fa-brands fa-java"></i>
                        <p>Java(oop)</p>
                        </div>
                        <div>
                        
                        <p>C++</p>
                        </div>
                        <div>
                        <i class="fa-brands fa-js"></i>
                         <p>Javascript</p>
                        </div>
                
                 
                        </div>
                        
                    </div>
                    
        
                </div>

                <div class="skill-card">
                    <div class="skill-card-icon">
                        <i class="fa-solid fa-toolbox"></i>
                        <h3>Developer Tools</h3>
                    </div>
                <div class="skill-card-content">
                  <div class="skill-list">
                        <div>
                        <i class="fa-brands fa-git-alt"></i>
                        <p>Git</p>
                        </div>
                        <div>
                        <i class="fa-brands fa-github"></i>
                        <p> GitHub</p>
                        </div>
                        <div>
                        <i class="fa-brands fa-visual-studio"></i>
                         <p>vs code</p>
                        </div>
                      
                        <div>
                        <i class="fa-solid fa-code"></i>
                        <p>NetBeans</p>
                        </div>
                        </div>
                        <div class="skill-list">  
                        <div>
                        <i class="fa-brands fa-wikipedia-w"></i>
                        <p>WampServer</p>
                        </div>
                    </div>
                    
                    </div>
                </div>
                </div>
        </section>
        <section id="project">
            <h1>Featured projects</h1>
            <p>tangible solutions engineered from 
                requirement to functional web interface 
                and relational database backends</p>
                <div class="project-grid">
                    <div class="project-card">
                        <img src="./project-image/easy-shop.png" alt="easy-shope-website">
                        <div class="project-description">
                            <h3>Easy online shopping</h3>
                            <p>electronics shopping website with product browsing , 
                                real-time search filtering , dynamic shopping cart 
                                calculation, and persistent functionality.
                            </p>
                            <div class="project-tools">
                                <p>Html5</p>
                                <p>css3</p>
                                <p>javascript</p>
                                <p>Localstorage</p>
                            </div>
                        </div>
                        <div class="project-buttons">
                            <a href="https://easy-online-shopping.vercel.app"  class="demo-btn">Live Demo</a>
                            <a href="https://github.com/biniyam847/Easy_online_shopping" class="github-btn"><i class="fa-brands fa-github"></i></a>

                        </div>

                    </div>

                    <div class="project-card">
                        <img src="./project-image/tana-car-rental.png" alt="tana-car-rental-website">
                        <div class="project-description">
                            <h3>car rental system</h3>
                            <p> web-based system for managing available vehicles,
                                registered customer, booking , status tracking , and 
                                seamless rental fleet administrative operation.
                            </p>
                            <div class="project-tools">
                                <p>Html5</p>
                                <p>css3</p>
                                <p>javascript</p>
                                <p>database</p>
                            </div>
                        </div>
                        <div class="project-buttons">
                            <a href="#"  class="demo-btn">Live Demo</a>
                            <a href="https://github.com/biniyam847/tana-car-rental-system.git" class="github-btn"><i class="fa-brands fa-github"></i></a>

                        </div>

                    </div>
                    <div class="project-card">
                        <img src="./project-image/student-man.png" alt="student-management-website">
                        <div class="project-description">
                            <h3>student Management  <span style="color: red; font-size: 14px;">Future project</span></h3>
                           
                            <p>Full-featured CRUD application for student records,
                                enrollment status , and course allocation utilizing
                                structured based endpoint and MySQL database....
                            </p>
                            <div class="project-tools">
                                <p>node.js</p>
                                <p>Express.js</p>
                                <p>MySQL</p>
                                <p>Rest API</p>
                            </div>
                        </div>
                        <div class="project-buttons">
                            <a href="#"  class="demo-btn">Live Demo</a>
                            <a href="#" class="github-btn"><i class="fa-brands fa-github"></i></a>

                        </div>

                    </div>

                </div>


        </section>
<section id="contact">
            <h1>Contact Me</h1>
            <div class="contact-container">
            <div class="contact-info">
                <h2>Let's build something together</h2>
                <p>If you have a personal idea , internship opportunity , or simply 
                    want to connect with an enthusiastic software engineering , fell
                    free to send a message.
                </p>
                <div>
                    <i class="fa-regular fa-envelope"></i>
                    <div>
                        <h4>EMAIL</h4>
                        <p>biniyamd746@gmail.com</p>
                    </div>
                </div>
                <div>
                    <i class="fa-solid fa-phone"></i>
                    <div>
                        <h4>PHONE</h4>
                        <p>0972058707</p>
                    </div>
                </div>
                <div>
                    <i class="fa-solid fa-location-dot"></i>
                    <div>
                        <h4>LOCATION</h4>
                        <p>Bahir Dar, Ethiopia</p>
                    </div>
                </div>
            </div>
            <div class="contact-form">
                <?php if (!empty($feedback)): ?>
    <div class="form-feedback">
        <?= htmlspecialchars($feedback) ?>
    </div>
<?php endif; ?>
                <form action="backend/contact.php" method="POST">
                    <div class="input-group">
                        <label for="name">Your Name</label>
                        <i class="fa-solid fa-user"></i>
                        <input type="text" name="name" id="name" placeholder="Enter your name" required>
                        
                        
                    </div>
                    <div class="input-group">
                        <label for="email">Your Email</label>
                        <i class="fa-regular fa-envelope"></i>
                        <input type="email" name="email" id="email" placeholder="Enter your email" required>
                        </div>
                    <div>
                        <label for="message">Your Message</label>
                        <textarea name="message" id="message" placeholder="Enter your message..." required></textarea>
                    </div>
                    <button type="submit" class="form-btn">Send Message           <i class="fa-solid fa-paper-plane"></i></button>
                </form>
            </div>
            </div>
        </section>

    </main>

<!-- Footer Section -->
<footer class="footer" id="footer">

    <div class="footer-container">

        <div class="footer-brand">
            <h2>Biniyam</h2>
            <h4>WEB DEVELOPER</h4>

            <p>
                Building modern, responsive, and user-focused
                web applications with clean code and structured
                architectures.
            </p>
        </div>

        <!-- Quick Links -->
        <div class="footer-links">
            <h3>QUICK LINKS</h3>

            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#skill">Skills</a></li>
                <li><a href="#project">Projects</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>

        <!-- Contact Information -->
        <div class="footer-contact">
            <h3>CONTACT</h3>

            <ul>
                <li>
                    <i class="fa-regular fa-envelope"></i>
                    <a href="mailto:biniyamd746@gmail.com">
                        biniyamd746@gmail.com
                    </a>
                </li>

                <li>
                    <i class="fa-solid fa-location-dot"></i>
                    <span>Bahir Dar, Ethiopia</span>
                </li>

                <li>
                    <i class="fa-solid fa-phone"></i>
                    <a href="tel:+251972058707">
                        +251 972 058 707
                    </a>
                </li>
            </ul>
        </div>

        <!-- Social Media -->
        <div class="footer-social">
            <h3>CONNECT</h3>

            <div class="social-icons">

                <a href="https://github.com/biniyam847"
                   target="_blank" aria-label="GitHub">
                    <i class="fa-brands fa-github"></i>
                </a>

                <a href="https://linkedin.com/in/yourusername"
                   target="_blank" aria-label="LinkedIn">
                    <i class="fa-brands fa-linkedin-in"></i>
                </a>



                <a href="#" aria-label="Instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>

            </div>
        </div>

    </div>

    <div class="footer-bottom">

        <p>
            © <span id="year"></span> Biniyam. All Rights Reserved.
           
        </p>

        <a href="#home" class="back-to-top">
            Back to Top <i class="fa-solid fa-arrow-up"></i>
        </a>

    </div>

</footer>

    <script src="./script.js"></script>
    
</body>
</html>