<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Application Form</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>
<body>
    <header class="site-header">
        <div class="brand-mark">OA</div>
        <div>
            <h1>Online Application Portal</h1>
            <p>Applicant Registration Form</p>
        </div>
    </header>

    <main class="container">
        <section class="intro">
            <span class="eyebrow">APPLICATION FORM</span>
            <h2>Start your application</h2>
            <p>Please complete all required fields carefully. Your submitted details will be displayed for review.</p>
        </section>

        <form id="applicationForm" action="process.php" method="POST" novalidate>
            <section class="form-section">
                <h3><span>01</span> Personal information</h3>
                <div class="form-grid">
                    <div class="field">
                        <label for="full_name">Full name <b>*</b></label>
                        <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" required maxlength="80">
                    </div>
                    <div class="field">
                        <label for="dob">Date of birth <b>*</b></label>
                        <input type="date" id="dob" name="dob" required>
                    </div>
                    <div class="field">
                        <label for="gender">Gender <b>*</b></label>
                        <select id="gender" name="gender" required>
                            <option value="">Select gender</option>
                            <option>Male</option>
                            <option>Female</option>
                            <option>Other</option>
                            <option>Prefer not to say</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="email">Email address <b>*</b></label>
                        <input type="email" id="email" name="email" placeholder="name@example.com" required maxlength="120">
                    </div>
                    <div class="field">
                        <label for="phone">Mobile number <b>*</b></label>
                        <input type="tel" id="phone" name="phone" placeholder="10-digit mobile number" required inputmode="numeric" maxlength="10">
                    </div>
                </div>
            </section>

            <section class="form-section">
                <h3><span>02</span> Address details</h3>
                <div class="form-grid">
                    <div class="field full-width">
                        <label for="address">Residential address <b>*</b></label>
                        <textarea id="address" name="address" rows="3" placeholder="House number, street, area..." required maxlength="300"></textarea>
                    </div>
                    <div class="field">
                        <label for="city">City <b>*</b></label>
                        <input type="text" id="city" name="city" required maxlength="60">
                    </div>
                    <div class="field">
                        <label for="state">State <b>*</b></label>
                        <input type="text" id="state" name="state" required maxlength="60">
                    </div>
                    <div class="field">
                        <label for="pincode">PIN code <b>*</b></label>
                        <input type="text" id="pincode" name="pincode" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" placeholder="6-digit PIN code" required>
                    </div>
                </div>
            </section>

            <section class="form-section">
                <h3><span>03</span> Education details</h3>
                <div class="form-grid">
                    <div class="field">
                        <label for="qualification">Highest qualification <b>*</b></label>
                        <select id="qualification" name="qualification" required>
                            <option value="">Select qualification</option>
                            <option>SSLC / 10th</option>
                            <option>PUC / 12th</option>
                            <option>Diploma</option>
                            <option>Undergraduate</option>
                            <option>Postgraduate</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="institution">School / College name <b>*</b></label>
                        <input type="text" id="institution" name="institution" required maxlength="120">
                    </div>
                    <div class="field">
                        <label for="year">Year of completion <b>*</b></label>
                        <input type="number" id="year" name="year" min="1950" max="2100" placeholder="e.g. 2026" required>
                    </div>
                    <div class="field">
                        <label for="course">Course / Stream</label>
                        <input type="text" id="course" name="course" placeholder="e.g. Computer Science" maxlength="100">
                    </div>
                </div>
            </section>

            <label class="consent">
                <input type="checkbox" id="declaration" name="declaration" value="yes" required>
                <span>I confirm that the information provided above is accurate to the best of my knowledge. <b>*</b></span>
            </label>

            <p class="required-note">Fields marked * are mandatory.</p>
            <div id="clientMessage" class="message" role="alert" aria-live="polite"></div>
            <button type="submit" class="submit-btn">Submit application <span>→</span></button>
        </form>
        <footer>Online Application Portal · Demonstration project</footer>
    </main>
</body>
</html>
