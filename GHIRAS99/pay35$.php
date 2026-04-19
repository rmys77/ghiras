<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enroll · Ghiras Academy</title>
    <link rel="stylesheet" href="Style/CSS/navbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url('Style/IMG/background.png');
            min-height: 100vh;
            padding-top: 150px;
        }

        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .back-button {
            background: transparent;
            color: #8b7355;
            border: 2px solid #d4a574;
            padding: 12px 30px;
            border-radius: 50px;
            font-size: 1em;
            cursor: pointer;
            margin-bottom: 30px;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }

        .back-button:hover {
            background: #d4a574;
            color: white;
        }

        .enrollment-form {
            background: white;
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            margin: 0 auto;
        }

        .enrollment-form h2 {
            color: #8b7355;
            font-size: 2.2em;
            margin-bottom: 20px;
            font-weight: 300;
            text-align: center;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            color: #8b7355;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 1.1em;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e8dcc8;
            border-radius: 10px;
            font-size: 1.1em;
            background: white;
            cursor: pointer;
            transition: 0.3s;
        }

        .form-group select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%238b7355' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'/></svg>");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 20px;
            padding-right: 50px;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #d4a574;
            box-shadow: 0 0 0 3px rgba(212, 165, 116, 0.1);
        }

        .subscribe-btn {
            width: 100%;
            background: linear-gradient(135deg, #8b7355, #6b4f3a);
            color: white;
            padding: 20px;
            border: none;
            border-radius: 50px;
            font-size: 1.3em;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: 0.3s;
            margin-top: 30px;
        }

        .subscribe-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(139, 115, 85, 0.3);
        }

        .subscribe-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .secure-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
            padding: 20px;
            background: #f5f0e8;
            border-radius: 10px;
            color: #8b7355;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 50px;
            max-width: 600px;
            width: 90%;
            text-align: center;
            animation: slideIn 0.5s;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .success-icon {
            font-size: 5em;
            color: #4CAF50;
            margin-bottom: 20px;
        }

        .whatsapp-group {
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin: 30px 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            font-size: 1.2em;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s;
        }

        .whatsapp-group:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(37, 211, 102, 0.3);
        }

        .footer {
            background: rgba(139, 115, 85, 0.05);
            padding: 40px 20px;
            text-align: center;
            margin-top: 80px;
        }

        .footer p {
            color: #8b7355;
            font-size: 1em;
        }

        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }

        @media (max-width:768px) {
            .enrollment-form {
                padding: 30px;
            }

            .modal-content {
                padding: 30px;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="logo"><img src="Style/IMG/logo.png" class="logo-img" alt="Logo"> Ghiras Academy</div>
        <div class="hamburger"><span></span><span></span><span></span></div>
        <ul class="nav-menu">
            <li><a href="all.php">Home</a></li>
            <li><a href="aboutus.php">About Us</a></li>
            <li><a href="revertclass.php">Revert Classes</a></li>
            <li><a href="strenght.php">Beginners Classes</a></li>
            <li><a href="private.php">Private Classes</a></li>
            <li><a href="Registration.php">E-Book</a></li>
            <li><a href="contact.php">Contact Us</a></li>
        </ul>
    </nav>

    <div class="container">
        <a href="javascript:history.back()" class="back-button"><i class="fas fa-arrow-left"></i> Back to Programs</a>

        <div class="enrollment-form">
            <h2><i class="fas fa-calendar-check"></i> Enroll</h2>
            <form id="enrollmentForm" action="enrollment.php" method="POST">
                <input type="hidden" name="price" value="35">

                <?php
                $conn = new mysqli("localhost", "root", "", "ghiras_db");
                if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

                $class_id = isset($_GET['class_id']) ? intval($_GET['class_id']) : 0;
                $program_id = isset($_GET['program_id']) ? intval($_GET['program_id']) : 0;

                $sql = "SELECT id, day, time, max_students, whatsapp_group_link,
                        (SELECT COUNT(*) FROM enrollments e WHERE e.course_id = c.id) AS current_students
                        FROM courses c
                        WHERE program_id = ?
                        ORDER BY FIELD(day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), time";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $program_id);
                $stmt->execute();
                $courses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                $stmt->close();
                $conn->close();
                ?>

                <div class="form-group">
                    <label><i class="fas fa-calendar-day"></i> Choose Your Preferred Course</label>
                    <select id="preferredDay" name="preferredDay" required>
                        <option value="">-- Select a course --</option>
                        <?php foreach ($courses as $course):
                            $full = $course['current_students'] >= $course['max_students'];
                            $label = $course['day'] . ' · ' . $course['time'] . ($full ? ' (Full)' : '');
                        ?>
                            <option value="<?= $course['id'] ?>" data-day="<?= $course['day'] ?>" data-time="<?= $course['time'] ?>" data-whatsapp="<?= $course['whatsapp_group_link'] ?>" <?= $full ? 'disabled' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group"><label><i class="fas fa-user"></i> Full Name</label><input type="text" id="fullName" name="fullName" placeholder="Enter your full name" required></div>
                <div class="form-group"><label><i class="fas fa-user"></i> Last Name</label><input type="text" id="lastName" name="lastName" placeholder="Enter your last name" required></div>
                <div class="form-group"><label><i class="fas fa-envelope"></i> Email Address</label><input type="email" id="email" name="email" placeholder="your@email.com" required></div>
                <div class="form-group"><label><i class="fas fa-phone"></i> Phone (WhatsApp)</label><input type="tel" id="phone" name="phone" placeholder="+1 234 567 8900" required></div>

                <button type="submit" class="subscribe-btn"><i class="fas fa-lock"></i> Subscribe with Ruul – $35/month</button>
            </form>

            <div class="secure-badge"><i class="fas fa-shield-alt"></i> Secure payment via Ruul · Flexible scheduling</div>
        </div>
    </div>

    <div id="successModal" class="modal">
        <div class="modal-content">
            <div class="success-icon"><i class="fas fa-check-circle"></i></div>
            <h2>Subscription Confirmed! 🎉</h2>
            <p>Welcome, <span id="studentName"></span>!</p>
            <div class="subscription-details">
                <div class="subscription-item"><span>Lesson Day:</span><span id="modalDay">--</span></div>
                <div class="subscription-item"><span>Next Billing:</span><span id="nextBilling"></span></div>
            </div>
            <a href="#" id="whatsappLink" target="_blank" class="whatsapp-group"><i class="fab fa-whatsapp"></i> Join Your Study Group</a>
            <p><i class="fas fa-envelope"></i> Confirmation sent to: <span id="studentEmail"></span></p>
            <a href="login.php" class="login-link"><i class="fas fa-sign-in-alt"></i> Go to Student Dashboard</a>
            <div class="close-modal" onclick="closeModal()" style="margin-top:30px;cursor:pointer;color:#999;">Close</div>
        </div>
    </div>

    <footer class="footer">
        <p>© 2024 Ghiras Academy. All rights reserved.</p>
        <p>Choose your day · authentic Islamic education</p>
    </footer>

    <script>
        const RUUL_PAYMENT_LINK = 'https://ruul.space/4empires/services/19529';

        function getNextBillingDate() {
            const d = new Date();
            d.setMonth(d.getMonth() + 1);
            return d.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        }

        const form = document.getElementById('enrollmentForm');
        form.addEventListener('submit', e => {
            e.preventDefault();
            const selected = document.getElementById('preferredDay').selectedOptions[0];
            const data = {
                fullName: document.getElementById('fullName').value,
                lastName: document.getElementById('lastName').value,
                email: document.getElementById('email').value,
                courseId: selected.value,
                preferredDay: selected.dataset.day,
                classTime: selected.dataset.time,
                whatsappLink: selected.dataset.whatsapp,
                price: form.querySelector('[name="price"]').value
            };
            localStorage.setItem('pendingEnrollment', JSON.stringify(data));
            window.location.href = RUUL_PAYMENT_LINK + '?amount=' + data.price;
        });

        function checkPaymentSuccess() {
            const params = new URLSearchParams(window.location.search);
            if (params.get('status') === 'success' || params.get('session_id')) {
                const pending = localStorage.getItem('pendingEnrollment');
                if (pending) {
                    const data = JSON.parse(pending);
                    document.getElementById('studentName').innerText = data.fullName + ' ' + data.lastName;
                    document.getElementById('studentEmail').innerText = data.email;
                    document.getElementById('modalDay').innerText = data.preferredDay + ' · ' + data.classTime;
                    document.getElementById('nextBilling').innerText = getNextBillingDate();
                    const wLink = document.getElementById('whatsappLink');
                    wLink.href = data.whatsappLink;
                    wLink.innerHTML = `<i class="fab fa-whatsapp"></i> Join ${data.preferredDay} Study Group`;
                    document.getElementById('successModal').classList.add('show');
                    localStorage.removeItem('pendingEnrollment');
                }
            }
        }

        function closeModal() {
            document.getElementById('successModal').classList.remove('show');
            window.location.href = 'dashboard.php';
        }
        window.addEventListener('load', checkPaymentSuccess);

        const navbar = document.querySelector(".navbar");
        window.addEventListener("scroll", () => {
            navbar.classList.toggle("scrolled", window.scrollY > 50)
        });
        const hamburger = document.querySelector(".hamburger");
        const navMenu = document.querySelector(".nav-menu");
        if (hamburger) {
            hamburger.addEventListener("click", () => {
                hamburger.classList.toggle("active");
                navMenu.classList.toggle("active");
            })
        }
    </script>
</body>

</html>