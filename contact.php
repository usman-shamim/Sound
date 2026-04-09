<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Contact Us — SOUND Group</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        .hero h1,
        .navbar-brand,
        .section-heading h2 {
            font-family: Poppins, sans-serif;
            -webkit-text-fill-color: transparent
        }

        .col-panel,
        .hero,
        .navbar,
        footer {
            backdrop-filter: blur(10px)
        }

        :root {
            --primary: #7c3aed;
            --primary-dark: #6d28d9;
            --primary-light: #a78bfa;
            --secondary: #ec4899;
            --accent: #06b6d4;
            --dark: #0f172a;
            --gray-100: #f8fafc;
            --gray-200: #e2e8f0;
            --gray-600: #475569;
            --gray-800: #1e293b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box
        }

        body {
            font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            color: var(--gray-800);
            min-height: 100vh;
            display: flex;
            flex-direction: column
        }

        .navbar {
            background: rgba(15, 23, 42, .95);
            border-bottom: 1px solid rgba(124, 58, 237, .1);
            padding: .75rem 0;
            position: sticky;
            top: 0;
            z-index: 1000
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.4rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-family: "Poppins", sans-serif;
            letter-spacing: -1px
        }

        .navbar-brand i {
            margin-right: .5rem
        }

        .navbar-nav .nav-link {
            color: #cbd5e1 !important;
            font-weight: 500;
            transition: all .3s ease;
            position: relative
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: var(--primary) !important
        }

        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            transition: width .3s ease
        }

        .navbar-nav .nav-link:hover::after,
        .navbar-nav .nav-link.active::after {
            width: 100%
        }

        .navbar .btn {
            font-weight: 600;
            border-radius: .5rem;
            padding: .5rem 1.25rem;
            transition: all .3s ease;
            font-size: .9rem
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: 0
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark), #c2185b);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(124, 58, 237, .3)
        }

        .btn-outline-secondary {
            color: #94a3b8;
            border: 1.5px solid rgba(124, 58, 237, .3);
            transition: all .3s ease
        }

        .btn-outline-secondary:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary)
        }

        .page-header {
            padding: 3rem 0;
            text-align: center;
            margin-bottom: 3rem
        }

        .page-header h1 {
            font-size: 2.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #ffffff, var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem
        }

        .page-header p {
            font-size: 1.1rem;
            color: #cbd5e1;
            max-width: 600px;
            margin: 0 auto
        }

        .contact-section {
            flex: 1;
        }

        .contact-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            margin-bottom: 3rem
        }

        @media (max-width: 768px) {
            .contact-row {
                grid-template-columns: 1fr;
                gap: 2rem
            }
        }

        .contact-card {
            background: rgba(30, 41, 59, .6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(124, 58, 237, .15);
            border-radius: 1rem;
            padding: 2rem;
            transition: all .3s ease
        }

        .contact-card:hover {
            background: rgba(30, 41, 59, .8);
            border-color: rgba(124, 58, 237, .3);
            transform: translateY(-4px)
        }

        .contact-card h3 {
            color: white;
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: .75rem
        }

        .contact-card i {
            color: var(--primary);
            font-size: 1.5rem
        }

        .contact-card p {
            color: #cbd5e1;
            line-height: 1.6
        }

        .contact-info-item {
            margin-bottom: 1rem
        }

        .contact-info-label {
            color: var(--primary);
            font-weight: 600;
            font-size: .9rem;
            text-transform: uppercase;
            letter-spacing: .5px
        }

        .contact-info-value {
            color: white;
            font-weight: 500;
            margin-top: .25rem
        }

        .form-group {
            margin-bottom: 1.25rem
        }

        .form-label {
            color: #cbd5e1;
            font-weight: 600;
            margin-bottom: .5rem;
            display: block
        }

        .form-control {
            background: rgba(15, 23, 42, .6);
            border: 1.5px solid rgba(124, 58, 237, .3);
            color: white;
            padding: .75rem 1rem;
            border-radius: .5rem;
            transition: all .3s ease;
            font-size: .95rem;
            font-family: inherit
        }

        .form-control:focus {
            background: rgba(15, 23, 42, .8);
            border-color: var(--primary);
            color: white;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, .1)
        }

        .form-control::placeholder {
            color: #64748b
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem
        }

        .form-row .form-group {
            margin-bottom: 0
        }

        @media (max-width: 576px) {
            .form-row {
                grid-template-columns: 1fr
            }
        }

        .btn-submit {
            width: 100%;
            padding: .85rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: 0;
            color: white;
            font-weight: 700;
            border-radius: .5rem;
            cursor: pointer;
            transition: all .3s ease;
            font-size: 1rem
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, var(--primary-dark), #c2185b);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(124, 58, 237, .3)
        }

        .error-msg {
            color: #ff6b6b;
            font-size: .85rem;
            margin-top: .25rem
        }

        .success-msg {
            color: #51cf66;
            font-size: .85rem;
            margin-top: .25rem
        }

        /* footer styles removed — included centrally in includes/footer.php */

        ::-webkit-scrollbar {
            width: 8px
        }

        ::-webkit-scrollbar-track {
            background: rgba(124, 58, 237, .05)
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, var(--primary), var(--secondary));
            border-radius: 4px
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, var(--primary-dark), #c2185b)
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index2.php">
                <i class="bi bi-music-note-beamed"></i> SOUND
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" style="background: rgba(124, 58, 237, 0.2);">
                <i class="bi bi-list" style="color: white; font-size: 1.25rem;"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link" href="index2.php">
                            <i class="bi bi-house-fill"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="music.php">
                            <i class="bi bi-music-note-list"></i> Music
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="videos.php">
                            <i class="bi bi-play-btn-fill"></i> Videos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="contact.php">
                            <i class="bi bi-envelope"></i> Contact
                        </a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-3 ms-lg-4 pt-3 pt-lg-0">
                    <?php if((isset($_SESSION['fullname']) && !empty($_SESSION['fullname'])) || (isset($_SESSION['admin_name']) && !empty($_SESSION['admin_name']))): ?>
                        <?php $displayName = isset($_SESSION['fullname']) ? $_SESSION['fullname'] : $_SESSION['admin_name']; ?>
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted small">Welcome,</span>
                            <span style="color: #fff; font-weight:700;"><?php echo htmlspecialchars($displayName); ?></span>
                            <span class="d-none d-lg-inline" style="font-size:1.2rem;">&nbsp;👋</span>
                            <a href="logout.php" class="btn btn-link text-white small" style="margin-left:8px; text-decoration:none;">Logout</a>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1><i class="bi bi-envelope-heart"></i> Contact Us</h1>
            <p>Have questions? We'd love to hear from you. Get in touch with us anytime.</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-row">
                <!-- Contact Info -->
                <div>
                    <div class="contact-card">
                        <h3><i class="bi bi-geo-alt-fill"></i> Address</h3>
                        <div class="contact-info-item">
                            <div class="contact-info-label">Headquarters</div>
                            <div class="contact-info-value">123 Entertainment Street<br>Music City, MC 12345</div>
                        </div>
                    </div>

                    <div class="contact-card" style="margin-top: 1.5rem;">
                        <h3><i class="bi bi-telephone-fill"></i> Phone</h3>
                        <div class="contact-info-item">
                            <div class="contact-info-label">Customer Support</div>
                            <div class="contact-info-value">+1 (800) 123-4567</div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-info-label">Business Inquiries</div>
                            <div class="contact-info-value">+1 (800) 987-6543</div>
                        </div>
                    </div>

                    <div class="contact-card" style="margin-top: 1.5rem;">
                        <h3><i class="bi bi-envelope-fill"></i> Email</h3>
                        <div class="contact-info-item">
                            <div class="contact-info-label">General Inquiry</div>
                            <div class="contact-info-value"><a href="mailto:info@soundgroup.com" style="color: var(--primary); text-decoration: none;">info@soundgroup.com</a></div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-info-label">Support</div>
                            <div class="contact-info-value"><a href="mailto:support@soundgroup.com" style="color: var(--primary); text-decoration: none;">support@soundgroup.com</a></div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div>
                    <div class="contact-card">
                        <h3 style="margin-bottom: 1.5rem;"><i class="bi bi-chat-dots-fill"></i> Send us a Message</h3>

                        <form id="contactForm" onsubmit="handleContact(event)">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">First Name <span style="color: #ff6b6b;">*</span></label>
                                    <input type="text" class="form-control" id="firstName" placeholder="Your first name" required>
                                    <div class="error-msg" id="firstNameError"></div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Last Name <span style="color: #ff6b6b;">*</span></label>
                                    <input type="text" class="form-control" id="lastName" placeholder="Your last name" required>
                                    <div class="error-msg" id="lastNameError"></div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Email Address <span style="color: #ff6b6b;">*</span></label>
                                <input type="email" class="form-control" id="email" placeholder="your@email.com" required>
                                <div class="error-msg" id="emailError"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Phone Number <span style="color: #ff6b6b;">*</span></label>
                                <input type="tel" class="form-control" id="phone" placeholder="+1 (800) 123-4567" required>
                                <div class="error-msg" id="phoneError"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Subject <span style="color: #ff6b6b;">*</span></label>
                                <input type="text" class="form-control" id="subject" placeholder="How can we help?" required>
                                <div class="error-msg" id="subjectError"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Message <span style="color: #ff6b6b;">*</span></label>
                                <textarea class="form-control" id="message" placeholder="Type your message here..." required></textarea>
                                <div class="error-msg" id="messageError"></div>
                            </div>

                            <button type="submit" class="btn-submit">
                                <i class="bi bi-send"></i> Send Message
                            </button>
                            <div class="success-msg" id="successMsg" style="text-align: center; margin-top: 1rem;"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function handleContact(event) {
            event.preventDefault();

            // Clear messages
            document.querySelectorAll('.error-msg').forEach(el => el.innerHTML = '');
            document.getElementById('successMsg').innerHTML = '';

            const firstName = document.getElementById('firstName').value.trim();
            const lastName = document.getElementById('lastName').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const subject = document.getElementById('subject').value.trim();
            const message = document.getElementById('message').value.trim();

            let isValid = true;

            if (firstName.length < 2) {
                document.getElementById('firstNameError').innerHTML = 'First name must be at least 2 characters';
                isValid = false;
            }

            if (lastName.length < 2) {
                document.getElementById('lastNameError').innerHTML = 'Last name must be at least 2 characters';
                isValid = false;
            }

            if (!email.includes('@')) {
                document.getElementById('emailError').innerHTML = 'Please enter a valid email address';
                isValid = false;
            }

            if (phone.length < 10) {
                document.getElementById('phoneError').innerHTML = 'Please enter a valid phone number';
                isValid = false;
            }

            if (subject.length < 5) {
                document.getElementById('subjectError').innerHTML = 'Subject must be at least 5 characters';
                isValid = false;
            }

            if (message.length < 10) {
                document.getElementById('messageError').innerHTML = 'Message must be at least 10 characters';
                isValid = false;
            }

            if (isValid) {
                document.getElementById('successMsg').innerHTML = '✓ Message sent successfully! We will get back to you soon.';
                document.getElementById('contactForm').reset();
            }
        }
    </script>
</body>

</html>
