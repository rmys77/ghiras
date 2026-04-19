<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Private Reserve Classes</title>
    
    <link rel="stylesheet" href="Style/CSS/navbar.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-image: url(Style/IMG/background.png);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding-top: 140px;
        }

        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            max-width: 1000px;
            width: 100%;
            padding: 40px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header h1 {
            color: #2c3e50;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .header p {
            color: #555;
            font-size: 15px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 24px;
        }

        label {
            display: block;
            color: #4a5568;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        select,
        textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 15px;
            color: #2d3748;
            background: white;
            transition: all 0.2s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="tel"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #4a90e2;
            box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1);
        }

        input::placeholder,
        textarea::placeholder {
            color: #a0aec0;
        }

        select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%234a5568' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 40px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
            font-family: inherit;
        }

        .radio-group {
            display: flex;
            gap: 24px;
            margin-top: 8px;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .radio-option input[type="radio"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #4a90e2;
        }

        .radio-option label {
            margin: 0;
            cursor: pointer;
            font-weight: 400;
        }

        .hidden {
            display: none;
        }

        button {
            width: 100%;
            padding: 14px 24px;
            background: #4a90e2;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 8px;
        }

        button:hover {
            background: #357abd;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(74, 144, 226, 0.3);
        }

        button:active {
            transform: translateY(0);
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            display: none;
        }
        

    </style>
</head>
<body>
     <!-- ===== NAVBAR ===== -->
    <nav class="navbar">
        <div class="logo">
            <img src="Style/IMG/logo.png" class="logo-img" alt="Logo">
            Ghiras Academy
        </div>

        <div class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
 <ul class="nav-menu">
            <li><a href="all.php">Home</a></li>
           <li><a href="aboutus.php">About Us</a></li>
            <li><a href="revertclass.php">Revert Classes</a></li>
            <li><a href="strenght.php">beginners classes</a></li>
            <li><a href="private.php">Private classes</a></li>
            <li><a href="Registration.php">E-Book</a></li>
            <li><a href="contact.php" class="login-btn">Contact us</a></li>
        </ul>
    </nav>
    </script>
    <script>
        // Navbar scroll effect
        const navbar = document.querySelector(".navbar");

        window.addEventListener("scroll", () => {
            if (window.scrollY > 50) {
                navbar.classList.add("scrolled");
            } else {
                navbar.classList.remove("scrolled");
            }
        });
        const hamburger = document.querySelector(".hamburger");
        const navMenu = document.querySelector(".nav-menu");

        hamburger.addEventListener("click", () => {
            hamburger.classList.toggle("active");
            navMenu.classList.toggle("active");
        });
    </script>
    <div class="container">
        <div class="header">
            <h1>Private Reserve Classes</h1>
            <p>We are happy to receive your <strong>inquiries and questions</strong>. We will contact you as soon as possible.</p>
        </div>

        <div class="success-message" id="successMessage">
            Thank you! Your registration has been submitted successfully.
        </div>

        <form id="classForm">
            <!-- Name -->
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your name" required>
            </div>

            <!-- Country -->
            <div class="form-group">
                <label for="country">Country</label>
                <input type="text" id="country" name="country" placeholder="Enter your country" required>
            </div>

            <!-- Revert or Born Muslim -->
            <div class="form-group">
                <label>Are you a revert or born Muslim?</label>
                <div class="radio-group">
                    <div class="radio-option">
                        <input type="radio" id="revert" name="muslimType" value="revert" required>
                        <label for="revert">Revert</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" id="bornMuslim" name="muslimType" value="born_muslim" required>
                        <label for="bornMuslim">Born Muslim</label>
                    </div>
                </div>
            </div>

            <!-- Phone Number -->
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
            </div>

            <!-- Gmail -->
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>

            <!-- What you want to learn - for Reverts -->
            <div class="form-group hidden" id="revertLearning">
                <label for="revertSubject">What do you want to learn?</label>
                <select id="revertSubject" name="revertSubject">
                    <option value="">Select a topic</option>
                    <option value="basics_of_islam">Basics of Islam</option>
                    <option value="quran_recitation">Quran Recitation</option>
                    <option value="arabic_language">Arabic Language</option>
                    <option value="daily_prayers">Daily Prayers (Salah)</option>
                    <option value="islamic_history">Islamic History</option>
                    <option value="hadith_studies">Hadith Studies</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <!-- What you want to learn - for Born Muslims -->
            <div class="form-group hidden" id="bornMuslimLearning">
                <label for="bornMuslimSubject">What do you want to learn?</label>
                <select id="bornMuslimSubject" name="bornMuslimSubject">
                    <option value="">Select a topic</option>
                    <option value="quran_memorization">Quran Memorization (Hifz)</option>
                    <option value="quran_tafsir">Quran Tafsir (Interpretation)</option>
                    <option value="advanced_arabic">Advanced Arabic Studies</option>
                    <option value="fiqh">Fiqh (Islamic Jurisprudence)</option>
                    <option value="tajweed">Tajweed (Quran Recitation Rules)</option>
                    <option value="hadith_studies">Hadith Studies</option>
                    <option value="islamic_finance">Islamic Finance</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <!-- Custom input for "Other" -->
            <div class="form-group hidden" id="customLearning">
                <label for="customSubject">Please specify what you want to learn:</label>
                <textarea id="customSubject" name="customSubject" placeholder="Describe what you would like to learn..."></textarea>
            </div>

            <button type="submit">Submit Registration</button>
            
        </form>
    </div>

    <script>
        const form = document.getElementById('classForm');
        const revertRadio = document.getElementById('revert');
        const bornMuslimRadio = document.getElementById('bornMuslim');
        const revertLearning = document.getElementById('revertLearning');
        const bornMuslimLearning = document.getElementById('bornMuslimLearning');
        const customLearning = document.getElementById('customLearning');
        const revertSubject = document.getElementById('revertSubject');
        const bornMuslimSubject = document.getElementById('bornMuslimSubject');
        const successMessage = document.getElementById('successMessage');

        // Show/hide learning options based on muslim type selection
        function updateLearningOptions() {
            if (revertRadio.checked) {
                revertLearning.classList.remove('hidden');
                bornMuslimLearning.classList.add('hidden');
                customLearning.classList.add('hidden');
                revertSubject.required = true;
                bornMuslimSubject.required = false;
                bornMuslimSubject.value = '';
            } else if (bornMuslimRadio.checked) {
                bornMuslimLearning.classList.remove('hidden');
                revertLearning.classList.add('hidden');
                customLearning.classList.add('hidden');
                bornMuslimSubject.required = true;
                revertSubject.required = false;
                revertSubject.value = '';
            }
        }

        // Show/hide custom input based on "Other" selection
        function updateCustomInput() {
            const activeSelect = revertRadio.checked ? revertSubject : bornMuslimSubject;
            
            if (activeSelect.value === 'other') {
                customLearning.classList.remove('hidden');
                document.getElementById('customSubject').required = true;
            } else {
                customLearning.classList.add('hidden');
                document.getElementById('customSubject').required = false;
                document.getElementById('customSubject').value = '';
            }
        }

        // Event listeners
        revertRadio.addEventListener('change', updateLearningOptions);
        bornMuslimRadio.addEventListener('change', updateLearningOptions);
        revertSubject.addEventListener('change', updateCustomInput);
        bornMuslimSubject.addEventListener('change', updateCustomInput);

        // Form submission
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Collect form data
            const formData = new FormData(form);
            const data = {};
            
            for (let [key, value] of formData.entries()) {
                data[key] = value;
            }
            
            // Show success message
            successMessage.style.display = 'block';
            
            // Log form data (in production, you would send this to a server)
            console.log('Form submitted:', data);
            
            // Reset form after 2 seconds
            setTimeout(() => {
                form.reset();
                revertLearning.classList.add('hidden');
                bornMuslimLearning.classList.add('hidden');
                customLearning.classList.add('hidden');
                successMessage.style.display = 'none';
            }, 2000);
        });
    </script>
    <div class="success-message" id="successMessage">
    Thank you! We will contact you soon.
</div>
<script>
    form.addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Collect form data
    const formData = new FormData(form);
    const data = {};
    
    for (let [key, value] of formData.entries()) {
        data[key] = value;
    }
    
    // Show success message
    successMessage.style.display = 'block';
    successMessage.textContent = 'Thank you! We will contact you soon.'; // <- updated message
    
    // Log form data (in production, you would send this to a server)
    console.log('Form submitted:', data);
    
    
});
</script>

</body>
</html>