<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kevin Kelly - Portfolio Home</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap">
</head>
<body>

    <!-- Header Section -->
   <header class="header">
        <div class="navbar-logo">WELCOME TO MY PROFILE</div>
        <nav class="navbar">
            <ul class="navbar-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="service.html">Services</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li><a href="projects.html">Projects</a></li>
            </ul>
        </nav>
    </header>
 

    <!-- Profile Section with Ring and Tech Icons -->
    <section class="profile-section">
        <div class="container">
            <div class="ring">
                <!-- Center Profile Image -->
                <div class="center-image">
                    <!-- Placeholder image if kevoh.jpg is not found -->
                    <img src="./images/kevoh.jpg" alt="kevoh.jpg" onerror="this.onerror=null;this.src='https://placehold.co/150x150/0f172a/0ff?text=K.K';" />
                </div>
                <!-- Wrapper for tech icons to allow them to rotate independently and be behind the image -->
                <div class="tech-icons-wrapper">
                    <div class="tech">GO</div>
                    <div class="tech">JS</div>
                    <div class="tech">🐍</div>
                    <div class="tech">dj</div>
                    <div class="tech">⚛️</div>
                    <div class="tech">HTML</div> <!-- Added HTML for more icons -->
                </div>
            </div>
        </div>

        <!-- About Text Section -->
        <div class="me-profile">
            <h1>Front-End Developer</h1>
            <p>Hello, I'm <strong>Kevin Kelly</strong> — a passionate student learning web development. This is my profile page created using HTML and CSS.</p>
            <p>Feel free to explore my hobbies, skills, and services I offer. I'm excited to share my journey in the tech world with you!</p>
        </div>
    </section>

    <!-- Footer Section -->
    <footer>
    <div class="social-links">
    <!-- Facebook -->
    <a href="https://www.facebook.com/yourusername" target="_blank">
        <i class="fa-brands fa-square-facebook"></i>
    </a>

    <!-- Instagram -->
    <a href="https://www.instagram.com/yourusername" target="_blank">
        <i class="fa-brands fa-instagram"></i>
    </a>

    <!-- WhatsApp -->
    <a href="https://wa.me/254714199985?text=Hi%20Kevin%2C%20I%27m%20interested%20in%20your%20services" target="_blank">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

    <!-- Twitter (X) -->
    <a href="https://x.com/kevinkelly0456?t=iTvctDENOfW7MKZbLUkycA&s=08" target="_blank">
        <i class="fa-brands fa-square-x-twitter"></i>
    </a>

    <!-- YouTube -->
    <a href="https://www.youtube.com/@yourchannel" target="_blank">
        <i class="fa-brands fa-square-youtube"></i>
    </a>

    <!-- LinkedIn -->
   <a href="https://www.linkedin.com/in/kevin-kelly-14465a2b0" target="_blank">
    <i class="fa-brands fa-linkedin"></i>
</a>


    <!-- Email -->
    <a href="mailto:kevinkellyk194@gmail.com">
        <i class="fa-solid fa-envelope"></i>
    </a>
</div>

        <p>&copy; 2023 Kevin Kelly. All rights reserved.</p>
    </footer>

    <!-- JavaScript for dynamic positioning of tech icons -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const techIconsWrapper = document.querySelector('.tech-icons-wrapper');
            const techIcons = techIconsWrapper.querySelectorAll('.tech');
            const numIcons = techIcons.length;
            // The radius should be half of the .ring's width/height minus half of the icon's width/height
            // Assuming .ring is 280px and .tech is 60px (from CSS)
            const ringRadius = 280 / 2; // Half of the ring's width/height
            const iconSize = 60; // Width/height of a tech icon
            const placementRadius = ringRadius - (iconSize / 2) - 5; // Adjust to place icons within the ring border

            techIcons.forEach((icon, index) => {
                const angle = (index / numIcons) * 2 * Math.PI; // Calculate angle for each icon
                const x = placementRadius * Math.cos(angle); // X coordinate
                const y = placementRadius * Math.sin(angle); // Y coordinate

                // Position icons relative to the center of the ring
                icon.style.left = `calc(50% + ${x}px)`;
                icon.style.top = `calc(50% + ${y}px)`;
                icon.style.transform = `translate(-50%, -50%)`; // Center the icon itself
            });
        });
    </script>
</body>
</html>
