<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>OJTMS | AI-Assisted OJT Monitoring System</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
/* BRAND COLOR - RED AND WHITE */
:root{
    --ojtms-red:#d32f2f;
    --ojtms-dark-red:#b71c1c;
}

/* NAVBAR */
.navbar-ojtms{
    background-color:var(--ojtms-red);
    box-shadow: 0 2px 10px rgba(211,47,47,0.2);
}

.navbar-ojtms .nav-link{
    color:rgba(255,255,255,.9);
    font-weight:500;
}

.navbar-ojtms .nav-link:hover,
.navbar-ojtms .nav-link.active{
    color:#ffffff;
    text-decoration:underline;
    text-underline-offset:4px;
}

.navbar-ojtms .navbar-brand{
    color:#ffffff;
    font-weight:bold;
    font-size:1.5rem;
}

/* ABOUT SECTION */
.about-section{
    background: linear-gradient(135deg, rgba(211,47,47,0.1) 0%, rgba(255,255,255,0.5) 100%);
    padding: 60px 20px;
}

.about-box{
    background:white;
    border-left: 5px solid var(--ojtms-red);
    box-shadow: 0 4px 15px rgba(211,47,47,0.1);
}

/* MISSION & VISION */
.mission-box, .vision-box{
    background:white;
    border-top: 4px solid var(--ojtms-red);
    box-shadow: 0 4px 15px rgba(211,47,47,0.1);
}

.mission-box h4, .vision-box h4{
    color:var(--ojtms-red);
    font-weight:bold;
}

/* ANNOUNCEMENTS */
.announcement-card{
    border-left: 4px solid var(--ojtms-red);
    box-shadow: 0 2px 8px rgba(211,47,47,0.08);
}

.announcement-card:hover{
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(211,47,47,0.15);
}

/* BUTTONS */
.btn-ojtms{
    background-color:var(--ojtms-red);
    border:none;
    font-weight:600;
}

.btn-ojtms:hover{
    background-color:var(--ojtms-dark-red);
    color:white;
}

/* SOCIAL ICONS */
.social-icon{
    width:40px;
    height:40px;
    border-radius:50%;
    background:white;
    color:var(--ojtms-red);
    display:inline-flex;
    align-items:center;
    justify-content:center;
    margin:0 8px;
    font-size:18px;
    transition: all 0.3s;
}

.social-icon:hover{
    background:var(--ojtms-red);
    color:white;
    transform: scale(1.1);
}

/* FOOTER */
.footer-ojtms{
    background-color:var(--ojtms-red);
    color:white;
}

.footer-ojtms a{
    color:rgba(255,255,255,0.9);
    text-decoration:none;
}

.footer-ojtms a:hover{
    color:white;
    text-decoration:underline;
}

/* SECTION HEADERS */
.section-header{
    color:var(--ojtms-red);
    font-weight:bold;
    border-bottom: 3px solid var(--ojtms-red);
    display:inline-block;
    padding-bottom:5px;
}
</style>

</head>

<body>
    
<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-ojtms px-4 sticky-top">
    <a class="navbar-brand" href="/">OJTMS</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navMenu">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link active" href="#home">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#about">About</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#announcements">Announcements</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#contact">Contact</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/login" style="background:rgba(0,0,0,0.2); border-radius:5px; padding:5px 15px;">Login</a>
            </li>
        </ul>
    </div>
</nav>

<!-- ===== HERO SECTION ===== -->
<section id="home" class="py-5" style="background: linear-gradient(135deg, var(--ojtms-red) 0%, var(--ojtms-dark-red) 100%); color:white;">
<div class="container text-center">
    <h1 class="display-4 fw-bold mb-3">AI-Assisted OJT Monitoring System</h1>
    <p class="lead mb-4">Streamline On-the-Job Training Management with Intelligent Analytics</p>
    <a href="/login" class="btn btn-light btn-lg fw-bold">Get Started</a>
</div>
</section>

<!-- ===== ABOUT US ===== -->
<section id="about" class="about-section">
<div class="container">
    <h2 class="section-header mb-4">About OJTMS</h2>
    
    <div class="about-box p-4 rounded mb-4">
        <p class="mb-0">
            {{ $cms['about'] ?? 'The OJT Monitoring System (OJTMS) is committed to fostering meaningful partnerships between educational institutions, companies, and students through comprehensive on-the-job training management, real-time monitoring, and intelligent analytics.' }}
        </p>
    </div>

    <div class="row g-4">
        <!-- MISSION -->
        <div class="col-md-6">
            <div class="mission-box p-4 rounded h-100">
                <h4 class="mb-3"><i class="fas fa-bullseye me-2"></i>Mission</h4>
                <p>
                    {{ $cms['mission'] ?? 'To empower students and educators through an intelligent, integrated platform that monitors OJT progress, ensures quality internship experiences, and facilitates meaningful skill development.' }}
                </p>
            </div>
        </div>

        <!-- VISION -->
        <div class="col-md-6">
            <div class="vision-box p-4 rounded h-100">
                <h4 class="mb-3"><i class="fas fa-eye me-2"></i>Vision</h4>
                <p>
                    {{ $cms['vision'] ?? 'A comprehensive platform leveraging AI and data analytics to create transparent, measurable, and transformative internship experiences that bridge academia and industry.' }}
                </p>
            </div>
        </div>
    </div>
</div>
</section>

<!-- ===== ANNOUNCEMENTS ===== -->
<section id="announcements" class="py-5 bg-light">
<div class="container">
    <h2 class="section-header mb-4">Latest Announcements</h2>
    
    <div class="row g-4">
        @foreach($announcements as $announcement)
        <div class="col-md-6 col-lg-4">
            <div class="announcement-card bg-white p-4 rounded h-100">
                <h5 class="fw-bold mb-2">{{ $announcement->title }}</h5>
                <p class="text-muted small">{{ $announcement->created_at->format('M d, Y') }}</p>
                <p>{{ Str::limit($announcement->content, 100) }}</p>
            </div>
        </div>
        @endforeach
    </div>

    @if($announcements->isEmpty())
    <div class="alert alert-info text-center">
        No announcements at this time. Check back soon!
    </div>
    @endif
</div>
</section>

<!-- ===== CONTACT SECTION ===== -->
<section id="contact" class="py-5">
<div class="container">
    <div class="row g-4">

        <!-- CONTACT FORM -->
        <div class="col-md-6">
            <div class="bg-light p-4 rounded h-100">
                <h3 class="fw-bold mb-3"><i class="fas fa-envelope me-2" style="color:var(--ojtms-red)"></i>Contact Us</h3>
                <form>
                    <input type="text" class="form-control mb-3" placeholder="Full Name" required>
                    <input type="email" class="form-control mb-3" placeholder="Email" required>
                    <textarea class="form-control mb-3" rows="5" placeholder="Message" required></textarea>
                    <button type="submit" class="btn btn-ojtms w-100">Send Message</button>
                </form>
            </div>
        </div>

        <!-- CONTACT INFO -->
        <div class="col-md-6">
            <div class="bg-light p-4 rounded h-100">
                <h3 class="fw-bold mb-3"><i class="fas fa-phone me-2" style="color:var(--ojtms-red)"></i>Get in Touch</h3>
                <p class="mb-3"><strong>Email:</strong> <br>{{ $cms['contact_email'] ?? 'ojtms@example.edu.ph' }}</p>
                <p class="mb-3"><strong>Contact:</strong> <br>{{ $cms['contact_phone'] ?? '+63 900 000 0000' }}</p>
                <p><strong>Address:</strong> <br>{{ $cms['contact_address'] ?? 'Sample City, Philippines' }}</p>
            </div>
        </div>

    </div>
</div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="footer-ojtms text-center py-4">

<div class="mb-3">
    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
    <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
</div>

<div class="mb-2">
    <a href="#" class="me-3">Privacy Policy</a>
    <a href="#" class="me-3">Terms of Service</a>
    <a href="#">Accessibility</a>
</div>

<div class="small mt-3">
    © 2026 OJT Monitoring System. All rights reserved.
</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
