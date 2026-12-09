<?php
$submitted = false;
$data = [];

$allowedGenders = [
    "Female",
    "Male",
    "Other",
    "Prefer not to say"
];

$allowedSemesters = [
    "1st Sem",
    "2nd Sem",
    "3rd Sem",
    "4th Sem",
    "5th Sem",
    "6th Sem",
    "7th Sem",
    "8th Sem"
];

$allowedCourses = [
    "Computer Science Engineering",
    "Information Science Engineering",
    "Artificial Intelligence and Machine Learning",
    "Electronics and Communication Engineering",
    "Mechanical Engineering",
    "Civil Engineering"
];

$allowedInterests = [
    "Coding",
    "Sports",
    "Music",
    "Photography",
    "Art",
    "Volunteering"
];

function clean($value) {
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usn       = clean($_POST["usn"] ?? "");
    $name      = clean($_POST["name"] ?? "");
    $email     = clean($_POST["email"] ?? "");
    $phone     = clean($_POST["phone"] ?? "");
    $gender    = clean($_POST["gender"] ?? "");
    $sem       = clean($_POST["sem"] ?? "");
    $dob       = trim((string)($_POST["dob"] ?? ""));
    $course    = clean($_POST["course"] ?? "");
    $address   = clean($_POST["address"] ?? "");
    $interests = $_POST["interests"] ?? [];

    $date = DateTime::createFromFormat("!Y-m-d", $dob);
    $validDate = $date && $date->format("Y-m-d") === $dob && $dob <= date("Y-m-d");
    $validInterests = is_array($interests) && count($interests) > 0;

    if ($validInterests) {
        foreach ($interests as $item) {
            if (!in_array($item, $allowedInterests, true)) {
                $validInterests = false;
                break;
            }
        }
    }

    if (
        preg_match("/^[A-Za-z0-9-]{4,20}$/", $usn) &&
        preg_match("/^[A-Za-z .'\-]{2,60}$/", $name) &&
        filter_var($email, FILTER_VALIDATE_EMAIL) &&
        preg_match("/^[0-9]{10}$/", $phone) &&
        in_array($gender, $allowedGenders, true) &&
        in_array($sem, $allowedSemesters, true) &&
        $validDate &&
        in_array($course, $allowedCourses, true) &&
        $address !== "" &&
        $validInterests
    ) {
        $data = [
            "id"        => "CC-" . date("Ymd") . "-" . random_int(1000, 9999),
            "time"      => date("d M Y, h:i A"),
            "usn"       => $usn,
            "name"      => $name,
            "email"     => $email,
            "phone"     => $phone,
            "gender"    => $gender,
            "sem"       => $sem,
            "dob"       => $date->format("Y-m-d"),
            "course"    => $course,
            "interests" => clean(implode(", ", $interests)),
            "address"   => nl2br($address)
        ];
        $submitted = true;
    } else {
        die("Invalid information. Please go back and check your application.");
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $submitted ? "Registration Successful | CampusConnect" : "CampusConnect | Student Registration" ?></title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f2f4fb;
            color: #252b45;
            padding-bottom: 40px;
        }

        /* Header */
        .header {
            background: #171d3b;
            color: white;
            padding: 25px 8%;
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
        }

        .logo span {
            color: #a99aff;
        }

        .header p {
            font-size: 11px;
            letter-spacing: 2px;
            margin-top: 7px;
            color: #c7c9dc;
        }

        /* Main container */
        .container {
            max-width: 950px;
            margin: 35px auto;
            padding: 0 18px;
        }

        /* Welcome section */
        .welcome {
            background: linear-gradient(120deg, #292f67, #6554bd);
            color: white;
            padding: 35px;
            border-radius: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .tag {
            background: #ffffff25;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            letter-spacing: 1px;
            display: inline-block;
        }

        .welcome h1 {
            font-size: 30px;
            margin: 22px 0 12px;
        }

        .welcome p {
            max-width: 550px;
            line-height: 1.7;
            color: #e2e2f5;
        }

        .welcome-icon {
            font-size: 75px;
        }

        /* Form card */
        .form-card {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(30, 35, 80, 0.08);
        }

        .form-heading {
            margin-bottom: 28px;
        }

        .form-heading h2 {
            font-size: 25px;
            color: #252b58;
        }

        .form-heading p {
            color: #777d91;
            margin-top: 8px;
            font-size: 14px;
        }

        /* Section headings */
        .section-title {
            color: #343b75;
            font-size: 17px;
            margin: 25px 0 18px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e8e9f1;
        }

        /* Input grid */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            font-size: 14px;
            font-weight: bold;
            color: #414660;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #dfe1eb;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            outline: none;
            background: #fcfcff;
            color: #252b45;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #6657c8;
            box-shadow: 0 0 0 3px #6657c820;
        }

        /* Interests */
        .interest-heading {
            margin-top: 32px;
        }

        .interest-description {
            font-size: 13px;
            color: #777d91;
            margin-bottom: 15px;
        }

        .interest-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .interest-card {
            border: 1px solid #e1e2ee;
            border-radius: 10px;
            padding: 17px 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 9px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
            background: #fafaff;
        }

        .interest-card input {
            width: auto;
            accent-color: #6657c8;
        }

        .interest-card:hover,
        .interest-card.selected {
            border-color: #6657c8;
            background: #f2f0ff;
        }

        .interest-icon {
            font-size: 27px;
        }

        /* Address */
        .address-group {
            margin-top: 25px;
        }

        /* Buttons */
        .button-group {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 28px;
        }

        button,
        .home,
        .print {
            padding: 13px 23px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .reset-btn,
        .home {
            background: #eeeeF5;
            color: #424762;
        }

        .submit-btn,
        .print {
            background: #5145a8;
            color: white;
        }

        .submit-btn:hover,
        .print:hover {
            background: #383078;
        }

        .reset-btn:hover,
        .home:hover {
            background: #dedee9;
        }

        /* Footer */
        .footer-note {
            text-align: center;
            margin-top: 30px;
            color: #999bad;
            font-size: 12px;
        }

        /* Confirmation Card */
        .success-card {
            max-width: 750px;
            margin: 30px auto;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(30, 35, 80, 0.08);
        }

        .success-header {
            background: linear-gradient(120deg, #292f67, #6554bd);
            color: white;
            text-align: center;
            padding: 35px 20px;
        }

        .success-icon {
            font-size: 48px;
            margin-bottom: 12px;
        }

        .success-header h1 {
            font-size: 27px;
            margin-bottom: 10px;
        }

        .success-header p {
            color: #e5e3ff;
            font-size: 14px;
        }

        .details {
            padding: 30px;
        }

        .details h2 {
            color: #343b75;
            font-size: 22px;
            margin-bottom: 20px;
            text-align: left;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .details-table th,
        .details-table td {
            padding: 15px;
            border: 1px solid #e2e3ed;
            font-size: 14px;
            vertical-align: top;
            text-align: left;
        }

        .details-table th {
            width: 35%;
            background: #f1efff;
            color: #343b75;
            font-weight: bold;
        }

        .details-table td {
            background: white;
            color: #44495d;
            overflow-wrap: anywhere;
        }

        .details-table tr:hover td {
            background: #faf9ff;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            padding: 0 20px 30px;
        }

        /* Mobile responsive design */
        @media (max-width: 650px) {
            .welcome {
                padding: 25px;
                flex-direction: column;
                text-align: center;
            }

            .welcome h1 {
                font-size: 23px;
            }

            .welcome-icon {
                font-size: 45px;
            }

            .form-card,
            .details {
                padding: 22px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .interest-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .button-group,
            .buttons {
                flex-direction: column;
            }

            button,
            .home,
            .print {
                width: 100%;
                text-align: center;
            }
        }

        @media (max-width: 550px) {
            .details-table th,
            .details-table td {
                padding: 10px;
                font-size: 12px;
            }
        }

        /* Print Design */
        @media print {
            * {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            body {
                background: #f2f4fb;
                color: #252b45;
                padding-bottom: 0;
            }

            .header {
                background: #171d3b;
                color: white;
            }

            .welcome {
                background: linear-gradient(120deg, #292f67, #6554bd);
                color: white;
            }

            .buttons {
                display: none !important;
            }

            .container {
                margin: 20px auto;
                padding: 0 18px;
                max-width: 100%;
            }

            .form-card,
            .success-card {
                background: #ffffff;
                box-shadow: none;
                margin: 0 auto;
                max-width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header class="header">
        <div class="logo">
            Campus<span>Connect</span>
        </div>
        <p>YOUR CAMPUS. YOUR COMMUNITY. YOUR FUTURE.</p>
    </header>

    <main class="container">

        <?php if (!$submitted): ?>

            <!-- Welcome Section -->
            <section class="welcome">
                <div>
                    <span class="tag">STUDENT COMMUNITY PORTAL</span>
                    <h1>Start Your Campus Journey!</h1>
                    <p>
                        Register with CampusConnect and become a part
                        of an active student community. Share your
                        interests and discover new opportunities.
                    </p>
                </div>
                <div class="welcome-icon">🎓</div>
            </section>

            <!-- Registration Form -->
            <section class="form-card">
                <div class="form-heading">
                    <h2>Student Registration</h2>
                    <p>
                        Please enter your details to create your student profile.
                    </p>
                </div>

                <form id="registrationForm" action="" method="POST">

                    <!-- Personal Information -->
                    <h3 class="section-title">
                        Personal Information
                    </h3>

                    <div class="form-grid">

                        <!-- USN -->
                        <div class="form-group">
                            <label for="usn">USN</label>
                            <input
                                type="text"
                                id="usn"
                                name="usn"
                                placeholder="Enter your USN"
                                pattern="[A-Za-z0-9-]{4,20}"
                                required>
                        </div>

                        <!-- Student Name -->
                        <div class="form-group">
                            <label for="name">Student Name</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                placeholder="Enter your full name"
                                pattern="[A-Za-z .'\-]{2,60}"
                                required>
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="example@gmail.com"
                                required>
                        </div>

                        <!-- Phone -->
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                placeholder="10-digit phone number"
                                pattern="[0-9]{10}"
                                maxlength="10"
                                required>
                        </div>

                        <!-- Gender -->
                        <div class="form-group">
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender" required>
                                <option value="">Select your gender</option>
                                <option value="Female">Female</option>
                                <option value="Male">Male</option>
                                <option value="Other">Other</option>
                                <option value="Prefer not to say">Prefer not to say</option>
                            </select>
                        </div>

                        <!-- Semester -->
                        <div class="form-group">
                            <label for="sem">Semester</label>
                            <select id="sem" name="sem" required>
                                <option value="">Select your semester</option>
                                <option value="1st Sem">1st Sem</option>
                                <option value="2nd Sem">2nd Sem</option>
                                <option value="3rd Sem">3rd Sem</option>
                                <option value="4th Sem">4th Sem</option>
                                <option value="5th Sem">5th Sem</option>
                                <option value="6th Sem">6th Sem</option>
                                <option value="7th Sem">7th Sem</option>
                                <option value="8th Sem">8th Sem</option>
                            </select>
                        </div>

                        <!-- Date of Birth -->
                        <div class="form-group">
                            <label for="dob">Date of Birth</label>
                            <input
                                type="date"
                                id="dob"
                                name="dob"
                                required>
                        </div>

                        <!-- Course -->
                        <div class="form-group">
                            <label for="course">Course</label>
                            <select id="course" name="course" required>
                                <option value="">Select your course</option>
                                <option value="Computer Science Engineering">
                                    Computer Science Engineering
                                </option>
                                <option value="Information Science Engineering">
                                    Information Science Engineering
                                </option>
                                <option value="Artificial Intelligence and Machine Learning">
                                    AI and Machine Learning
                                </option>
                                <option value="Electronics and Communication Engineering">
                                    Electronics and Communication Engineering
                                </option>
                                <option value="Mechanical Engineering">
                                    Mechanical Engineering
                                </option>
                                <option value="Civil Engineering">
                                    Civil Engineering
                                </option>
                            </select>
                        </div>

                    </div>

                    <!-- Student Interests -->
                    <h3 class="section-title interest-heading">
                        Choose Your Interests
                    </h3>

                    <p class="interest-description">
                        Select the activities you are interested in.
                        You can choose more than one.
                    </p>

                    <div class="interest-grid">
                        <label class="interest-card">
                            <input type="checkbox" name="interests[]" value="Coding">
                            <span class="interest-icon">💻</span>
                            <span>Coding</span>
                        </label>

                        <label class="interest-card">
                            <input type="checkbox" name="interests[]" value="Sports">
                            <span class="interest-icon">⚽</span>
                            <span>Sports</span>
                        </label>

                        <label class="interest-card">
                            <input type="checkbox" name="interests[]" value="Music">
                            <span class="interest-icon">🎵</span>
                            <span>Music</span>
                        </label>

                        <label class="interest-card">
                            <input type="checkbox" name="interests[]" value="Photography">
                            <span class="interest-icon">📷</span>
                            <span>Photography</span>
                        </label>

                        <label class="interest-card">
                            <input type="checkbox" name="interests[]" value="Art">
                            <span class="interest-icon">🎨</span>
                            <span>Art</span>
                        </label>

                        <label class="interest-card">
                            <input type="checkbox" name="interests[]" value="Volunteering">
                            <span class="interest-icon">🤝</span>
                            <span>Volunteering</span>
                        </label>
                    </div>

                    <!-- Address -->
                    <div class="form-group address-group">
                        <label for="address">
                            Residential Address
                        </label>
                        <textarea
                            id="address"
                            name="address"
                            placeholder="Enter your address"
                            rows="3"
                            required></textarea>
                    </div>

                    <!-- Buttons -->
                    <div class="button-group">
                        <button type="reset" class="reset-btn">
                            Clear Form
                        </button>
                        <button type="submit" class="submit-btn">
                            Register Now &rarr;
                        </button>
                    </div>

                </form>

                <!-- Footer -->
                <p class="footer-note">
                    &copy; 2026 CampusConnect | Student Community Portal
                </p>
            </section>

            <script>
            $(document).ready(function () {

                // Prevent picking a future date in Date of Birth
                let today = new Date().toISOString().split("T")[0];
                $("#dob").attr("max", today);

                // Highlight interest card when checkbox is checked/unchecked
                $(".interest-card input[type='checkbox']").on("change", function () {
                    $(this).closest(".interest-card").toggleClass("selected", $(this).is(":checked"));
                });

                // Validate all fields on submit
                $("#registrationForm").on("submit", function (e) {

                    let usn = $("#usn").val().trim();
                    let name = $("#name").val().trim();
                    let email = $("#email").val().trim();
                    let phone = $("#phone").val().trim();
                    let gender = $("#gender").val();
                    let sem = $("#sem").val();
                    let dob = $("#dob").val();
                    let course = $("#course").val();
                    let interestsCount = $("input[name='interests[]']:checked").length;
                    let address = $("#address").val().trim();

                    if (usn === "") {
                        alert("Please enter your USN.");
                        e.preventDefault();
                    }
                    else if (name === "") {
                        alert("Please enter your full name.");
                        e.preventDefault();
                    }
                    else if (email === "" || !email.includes("@") || !email.includes(".")) {
                        alert("Please enter a valid email address.");
                        e.preventDefault();
                    }
                    else if (phone.length !== 10 || isNaN(phone)) {
                        alert("Please enter a valid 10-digit phone number.");
                        e.preventDefault();
                    }
                    else if (gender === "") {
                        alert("Please select your gender.");
                        e.preventDefault();
                    }
                    else if (sem === "") {
                        alert("Please select your semester.");
                        e.preventDefault();
                    }
                    else if (dob === "" || dob > today) {
                        alert("Please select a valid date of birth.");
                        e.preventDefault();
                    }
                    else if (course === "") {
                        alert("Please select your course.");
                        e.preventDefault();
                    }
                    else if (interestsCount === 0) {
                        alert("Please select at least one interest.");
                        e.preventDefault();
                    }
                    else if (address === "") {
                        alert("Please enter your residential address.");
                        e.preventDefault();
                    }
                    else {
                        if (!confirm("Are you sure you want to submit your registration?")) {
                            e.preventDefault();
                        }
                    }
                });

                // Confirm before resetting and clear selected interest styles
                $("#registrationForm").on("reset", function (e) {
                    if (!confirm("Do you want to clear all entered details?")) {
                        e.preventDefault();
                        return;
                    }
                    $(".interest-card").removeClass("selected");
                });

            });
            </script>

        <?php else: ?>

            <!-- Confirmation Card -->
            <div class="success-card">

                <div class="success-header">
                    <div class="success-icon">🎉</div>
                    <h1>Registration Successful!</h1>
                    <p>
                        Welcome to the CampusConnect student community.
                    </p>
                </div>

                <div class="details">
                    <h2>Student Registration Details</h2>

                    <table class="details-table">
                       
                        <tr>
                            <th>Submitted On</th>
                            <td><?= $data["time"] ?></td>
                        </tr>
                        <tr>
                            <th>USN</th>
                            <td><?= $data["usn"] ?></td>
                        </tr>
                        <tr>
                            <th>Student Name</th>
                            <td><?= $data["name"] ?></td>
                        </tr>
                        <tr>
                            <th>Email Address</th>
                            <td><?= $data["email"] ?></td>
                        </tr>
                        <tr>
                            <th>Phone Number</th>
                            <td><?= $data["phone"] ?></td>
                        </tr>
                        <tr>
                            <th>Gender</th>
                            <td><?= $data["gender"] ?></td>
                        </tr>
                        <tr>
                            <th>Semester</th>
                            <td><?= $data["sem"] ?></td>
                        </tr>
                        <tr>
                            <th>Date of Birth</th>
                            <td><?= $data["dob"] ?></td>
                        </tr>
                        <tr>
                            <th>Course</th>
                            <td><?= $data["course"] ?></td>
                        </tr>
                        <tr>
                            <th>Interests</th>
                            <td><?= $data["interests"] ?></td>
                        </tr>
                        <tr>
                            <th>Residential Address</th>
                            <td><?= $data["address"] ?></td>
                        </tr>
                    </table>
                </div>

                <div class="buttons">
                    <a href="index.php" class="home">
                        Back to Home
                    </a>
                    <button type="button" onclick="window.print()" class="print">
                        Print Registration
                    </button>
                </div>

            </div>

        <?php endif; ?>

    </main>

</body>

</html>