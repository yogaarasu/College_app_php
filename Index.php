<!DOCTYPE html>
<html>
<head>
    <title>GAC College</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<!-- HEADER -->
<header>
    <img src="logo.png" alt="College Logo">
    <div>
        <h1>Government Arts College (Autonomous), Coimbatore-18</h1>
        <p>Knowledge is Power</p>
    </div>
</header>

<!-- LAYOUT -->
<div class="layout">

    <!-- LEFT QUICK LINKS -->
    <div class="sidebar">
        <a href="?page=home">Home</a>
        <a href="?page=about">About</a>
        <a href="?page=courses">Courses</a>
        <a href="?page=academic">Academic</a>
        <a href="?page=administration">Administration</a>
        <a href="?page=exam">Examination</a>
        <a href="?page=results">Results</a>
        <a href="?page=contact">Contact</a>
        <a href="?page=staff_login">Staff Login</a>
        <a href="?page=student_login">Student Login</a>

    </div>

    <!-- MAIN CONTENT -->
    <div class="content">
        <div class="card">
        <?php
        $page = isset($_GET['page']) ? $_GET['page'] : "home";

        if ($page == "home") {
            echo "<h2>Welcome to GAC College</h2>";
            echo "<p>We provide quality education with experienced faculty and excellent infrastructure.</p>";
        }
        elseif ($page == "about") {
            echo "<h2>About Our College</h2>";
            echo "<p>Founded in 2005, GAC College offers excellent infrastructure and placement support.</p>";
        }
        elseif ($page == "courses") {
            echo "<h2>Courses Offered</h2>";
            echo "<ul>
                    <li>B.Sc Computer Science</li>
                    <li>BCA</li>
                    <li>B.Com</li>
                    <li>M.Sc Computer Science</li>
                  </ul>";
        }
        elseif ($page == "contact") {
            echo "<h2>Contact Us</h2>";
            echo "<p>Email: GACcollege@gmail.com</p>";
            echo "<p>Phone: 9876543210</p>";
            echo "<p>Location: Coimbatore</p>";
        }
        elseif ($page == "academic") {
    echo "<h2>Academic Information</h2>";
    echo "<p>GAC College provides high-quality education in various disciplines with experienced faculty and modern labs.</p>";

    // Departments
    echo "<h3>Departments</h3>";
    echo "<ul>
            <li>Computer Science</li>
            <li>Information Technology</li>
            <li>Computer Apllications</li>
          </ul>";

    // Courses Offered
    echo "<h3>Courses Offered</h3>";
    echo "<ul>
            <li>B.Sc Computer Science</li>
            <li>MCA</li>
            <li>M.Sc Computer Science</li>
            <li>B.Sc.IT</li>
            <li>M.Sc.IT</li>
          </ul>";

    // Syllabus / Semesters
    echo "<h3>Syllabus Highlights</h3>";
    echo "<ul>
            <li>Computer Science: Programming, DBMS, AI, Networking</li>
            <li>IT: Web Development, Software Engineering, Cloud Computing</li>
            
         </ul>";

    // Faculty
    echo "<h3>Faculty Members</h3>";
    echo "<ul>
            <li>Dr.L.Robert - Head, Computer Science</li>
            <li>Dr.S.Chitra, Computer Science</li>
	    <li>Dr.M.Devapriya, Computer Science</li>
            <li>Dr.K.Saraswathi, Computer Science</li>
	    <li>Dr.A.Malathi, Computer Science</li>
	    <li>Dr.P.Balamurugan, Computer Science</li>
            <li>Mrs.V.B.Bhuvaneswari, Computer Science</li>
            <li>Dr.S.K.Mahendran, Computer Science</li>
            </ul>";
}
elseif ($page == "administration") {
    echo "<h2>Administration</h2>";
    echo "<p>GAC College is managed by experienced administrators ensuring academic excellence and smooth functioning of all departments.</p>";

    // Management
    echo "<h3>Management Team</h3>";
    echo "<ul>
            <li>Dr. Yezhili - Principal</li>
            <li>Dr. Selvaraj - Controller of Examinations</li>
            <li>Dr.S.K.Mahendran - Duputy</li>
          </ul>";

    // Departments Admin Heads
    echo "<h3>Department Heads</h3>";
    echo "<ul>
            <li>Computer Science - Dr.L.Robert</li>
            <li>Information Technology - Dr.B.Loganathan</li>
            <li>Comuputer Application-Dr.R.A.Roseline</li>
            </ul>";

    // Facilities Admin
    echo "<h3>Facilities Administration</h3>";
    echo "<ul>
            <li>Library - Dr.Vasantha</li>
            <li>Hostel - Dr.Gunasekaran</li>
            <li>Laboratories - Dr.Pramila</li>
          </ul>";
}
elseif ($page == "exam") {
?>
<h2>Examination</h2>
<p>Internal and External Marks Display</p>

<!-- THEORY PAPERS -->
<h3>Theory Papers (25 + 75 = 100)</h3>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
<tr>
    <th>Subject</th>
    <th>Internal (25)</th>
    <th>External (75)</th>
    <th>Total (100)</th>
</tr>

<?php
$theory = [
    ["Theory1", 20, 65],
    ["Theory2", 18, 70],
    ["Theory3", 22, 68]
];

foreach ($theory as $sub) {
    $total = $sub[1] + $sub[2];
    echo "<tr>
            <td>$sub[0]</td>
            <td>$sub[1]</td>
            <td>$sub[2]</td>
            <td>$total</td>
          </tr>";
}
?>
</table>

<br>

<!-- PRACTICAL PAPERS -->
<h3>Practical Papers (40 + 60 = 100)</h3>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
<tr>
    <th>Practical</th>
    <th>Internal (40)</th>
    <th>External (60)</th>
    <th>Total (100)</th>
</tr>

<?php
$practical = [
    ["LAB1", 35, 55],
    ["LAB2", 38, 58]
];

foreach ($practical as $lab) {
    $total = $lab[1] + $lab[2];
    echo "<tr>
            <td>$lab[0]</td>
            <td>$lab[1]</td>
            <td>$lab[2]</td>
            <td>$total</td>
          </tr>";
}
?>
</table>
<?php
}



 elseif ($page == "results") {
        ?>
            <div class="result-block">
                <h3>Examination Result</h3>

                <form method="post" action="?page=results">
                    <input type="text" name="regno" placeholder="Enter Register Number" required>
                    <button type="submit">View Result</button>
                </form>

                <?php
                if (isset($_POST['regno'])) {
                    $regno = $_POST['regno'];

                    // Sample data (replace with DB)
                    $name = "Arun Kumar";
                    $internal = 22;
                    $external = 60;
                    $total = $internal + $external;

                    $result = ($internal >= 10 && $external >= 35) ? "PASS" : "FAIL";

                    echo "<hr>";
                    echo "<p><b>Register Number:</b> $regno</p>";
                    echo "<p><b>Student Name:</b> $name</p>";
                    echo "<p><b>Internal:</b> $internal / 25</p>";
                    echo "<p><b>External:</b> $external / 75</p>";
                    echo "<p><b>Total:</b> $total / 100</p>";
                    echo "<p><b>Result:</b> $result</p>";
                    echo "<br>";
                    echo "<button onclick='window.print()'>Download PDF</button>";
                }
                ?>
            </div>
         
        <?php
        } 

elseif ($page == "student_login") {
        ?>

<?php
session_start();

/* Hardcoded student credentials (NO SQL) */
$students = [
    "101" => "pass101",
    "102" => "pass102",
    "103" => "pass103"
];

/* Handle Logout */
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

/* Handle Login */
$error = "";
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (isset($students[$username]) && $students[$username] == $password) {
        $_SESSION['student'] = $username;
    } else {
        $error = "Invalid Login";
    }
}
?>

<div class="box">

<?php
/* If NOT logged in → show login form */
if (!isset($_SESSION['student'])) {
?>

    <h2>Student Login</h2>

    <form method="post">
        <input type="text" name="username" placeholder="Register Number" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <?php if ($error) echo "<p class='error'>$error</p>"; ?>

<?php
}
/* If logged in → show dashboard */
else {
?>

    <h2>Welcome Student</h2>
    <p><b>Register Number:</b> <?php echo $_SESSION['student']; ?></p>

    <p>You have successfully logged in.</p>

    <a href="?logout=1">Logout</a>

<?php } ?>

</div>




<?php
        }


elseif ($page == "staff_login") {
        ?>
<?php
session_start();


/* Hardcoded staff credentials (NO SQL) */
$students = [
    "101" => "staff101",
    "102" => "staff102",
    "103" => "staff103"
];


/* Handle Logout */
if (isset($_GET['action'])&&$_get['action']=='Logout') {
    session_unset();
    session_destroy();
    header("Location: index.php?page=staff_login");
    exit;
}

/* Handle Login */
$error = "";
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (isset($students[$username]) && $students[$username] == $password) {
        $_SESSION['student'] = $username;
    } else {
        $error = "Invalid Login";
    }
}
?>

<div class="box">

<?php
/* If NOT logged in → show login form */
if (!isset($_SESSION['student'])) {
?>

    <h2>Student Login</h2>

    <form method="post">
        <input type="text" name="username" placeholder="Register Number" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <?php if ($error) echo "<p class='error'>$error</p>"; ?>

<?php
}
/* If logged in → show dashboard */
else {
?>

    <h2>Welcome Staff</h2>
    <p><b>Register Number:</b> <?php echo $_SESSION['student']; ?></p>

    <p>You have successfully logged in.</p>

    <a href="index.php?action="Logout">Logout</a>

<?php } ?>

</div>



<?php
        }






     else {
            echo "<h2>Page under construction</h2>";
        }
        ?>
        </div>
    </div>

</div>

<!-- FOOTER -->
<footer>
    &copy; <?php echo date("Y"); ?> GAC College. All Rights Reserved.
</footer>

</body>
</html>
