<?php
session_start();

if (!isset($_SESSION['email'])) {
    $_SESSION['msg'] = 'You must log in first';
    header('Location: login.php');
    exit();
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit();
}

require_once 'db_connect.php';

$errors = [];
$form = $_POST;
$escape = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$post = static function ($key) {
    return trim((string) ($_POST[$key] ?? ''));
};

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $post('name');
    $email = $post('email');
    $phone = $post('phone');
    $address = $post('address');
    $experience = $post('experience');
    $experience_description = $post('experience_description');
    $dob = $post('dob');
    $gender = $post('gender');
    $skills = $post('skills');

    $ten_th_percentage = $post('ten_th_percentage');
    $ten_th_year_of_passing = $post('ten_th_year_of_passing');
    $twelve_th_percentage = $post('twelve_th_percentage');
    $twelve_th_year_of_passing = $post('twelve_th_year_of_passing');
    $graduation = $post('graduation');
    $graduation_percentage = $post('graduation_percentage');
    $graduation_year_of_passing = $post('graduation_year_of_passing');
    $post_graduation = $post('post_graduation');
    $post_graduation_percentage = $post('post_graduation_percentage');
    $post_graduation_year_of_passing = $post('post_graduation_year_of_passing');

    if ($name === '' || $email === '' || $phone === '' || $dob === '') {
        $errors[] = 'Name, email, phone, and date of birth are required.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if (!in_array($experience, ['Fresher', 'Experience'], true)) {
        $errors[] = 'Choose Fresher or Experience.';
    }
    if (!in_array($gender, ['Male', 'Female'], true)) {
        $errors[] = 'Choose a valid gender.';
    }

    foreach ([
        '10th' => $ten_th_percentage,
        '12th' => $twelve_th_percentage,
        'Graduation' => $graduation_percentage,
        'Post graduation' => $post_graduation_percentage,
    ] as $qualification => $percentage) {
        if ($percentage !== '' && (!is_numeric($percentage) || $percentage < 0 || $percentage > 100)) {
            $errors[] = $qualification . ' percentage must be between 0 and 100.';
        }
    }

    $resumeName = '';
    if (!isset($_FILES['resume']) || $_FILES['resume']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Please upload the student resume.';
    } else {
        $resume = $_FILES['resume'];
        $extension = strtolower(pathinfo($resume['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, ['pdf', 'doc', 'docx'], true)) {
            $errors[] = 'Resume must be a PDF, DOC, or DOCX file.';
        } elseif ($resume['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Resume must be 5 MB or smaller.';
        }
    }

    if (!$errors) {
        $uploadDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'resumes';
        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
            $errors[] = 'Could not prepare the resume upload folder.';
        } else {
            $resumeName = bin2hex(random_bytes(16)) . '.' . $extension;
            if (!move_uploaded_file($resume['tmp_name'], $uploadDirectory . DIRECTORY_SEPARATOR . $resumeName)) {
                $errors[] = 'Resume upload failed. Please try again.';
            }
        }
    }

    if (!$errors) {
        $ten_th = '10th';
        $twelve_th = '12th';
        $ten_th_percentage = $ten_th_percentage === '' ? null : $ten_th_percentage;
        $twelve_th_percentage = $twelve_th_percentage === '' ? null : $twelve_th_percentage;
        $graduation_percentage = $graduation_percentage === '' ? null : $graduation_percentage;
        $post_graduation_percentage = $post_graduation_percentage === '' ? null : $post_graduation_percentage;

        $sql = 'INSERT INTO tbl_registration (
            name, email, phone, address, experience, experience_description, dob, gender, skills,
            ten_th, ten_th_percentage, ten_th_year_of_passing,
            twelve_th, twelve_th_percentage, twelve_th_year_of_passing,
            graduation, graduation_percentage, graduation_year_of_passing,
            post_graduation, post_graduation_percentage, post_graduation_year_of_passing, resume
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';

        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) {
            $errors[] = 'Could not prepare the student record.';
            if ($resumeName !== '') {
                @unlink($uploadDirectory . DIRECTORY_SEPARATOR . $resumeName);
            }
        } else {
            mysqli_stmt_bind_param(
                $stmt,
                'ssssssssssssssssssssss',
                $name,
                $email,
                $phone,
                $address,
                $experience,
                $experience_description,
                $dob,
                $gender,
                $skills,
                $ten_th,
                $ten_th_percentage,
                $ten_th_year_of_passing,
                $twelve_th,
                $twelve_th_percentage,
                $twelve_th_year_of_passing,
                $graduation,
                $graduation_percentage,
                $graduation_year_of_passing,
                $post_graduation,
                $post_graduation_percentage,
                $post_graduation_year_of_passing,
                $resumeName
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                $_SESSION['student_flash'] = 'Student added successfully.';
                header('Location: view-student.php');
                exit();
            }

            $errors[] = 'Could not save the student record. Please review the form and try again.';
            mysqli_stmt_close($stmt);
            if ($resumeName !== '') {
                @unlink($uploadDirectory . DIRECTORY_SEPARATOR . $resumeName);
            }
        }
    }
}

include 'header.php';
?>

<section id="main-consultancy-content">
    <section class="out-wrapper">
        <div class="inner-wrapper">
            <div class="universal-form">
                <div class="con-form-header">
                    <div class="form-title">
                        <span class="con-form-header-icon">🎓</span>
                        <div><h2>Add Student</h2><p>Enter student profile and education details</p></div>
                    </div>
                </div>

                <form class="con-actual-form add-student-form" method="post" enctype="multipart/form-data">
                    <?php if ($errors) { ?>
                        <div class="add-student-errors" role="alert">
                            <strong>Please check the following:</strong>
                            <ul><?php foreach ($errors as $error) { ?><li><?= $escape($error); ?></li><?php } ?></ul>
                        </div>
                    <?php } ?>

                    <div class="form-input-section-title"><div class="input-section-title"><span class="input-section-title-icon">01</span><h2>Basic Information</h2></div></div>
                    <div class="con-actual-form-row">
                        <div class="con-actual-form-group"><label for="name">Name <span>*</span></label><input id="name" name="name" type="text" placeholder="STUDENT NAME" value="<?= $escape($form['name'] ?? ''); ?>" required></div>
                        <div class="con-actual-form-group"><label for="email">Email <span>*</span></label><input id="email" name="email" type="email" placeholder="EMAIL ADDRESS" value="<?= $escape($form['email'] ?? ''); ?>" required></div>
                    </div>
                    <div class="con-actual-form-row">
                        <div class="con-actual-form-group"><label for="phone">Phone <span>*</span></label><input id="phone" name="phone" type="tel" placeholder="PHONE NUMBER" value="<?= $escape($form['phone'] ?? ''); ?>" required></div>
                        <div class="con-actual-form-group"><label for="address">City</label><input id="address" name="address" type="text" placeholder="CITY" value="<?= $escape($form['address'] ?? ''); ?>"></div>
                    </div>
                    <div class="con-actual-form-row">
                        <div class="con-actual-form-group"><label for="dob">Date of Birth <span>*</span></label><input id="dob" name="dob" type="date" value="<?= $escape($form['dob'] ?? ''); ?>" required></div>
                        <div class="con-actual-form-group"><label for="gender">Gender <span>*</span></label><select id="gender" name="gender" required><option value="">Select Gender</option><option value="Male" <?= ($form['gender'] ?? '') === 'Male' ? 'selected' : ''; ?>>Male</option><option value="Female" <?= ($form['gender'] ?? '') === 'Female' ? 'selected' : ''; ?>>Female</option></select></div>
                    </div>

                    <div class="form-input-section-title"><div class="input-section-title"><span class="input-section-title-icon">02</span><h2>Experience</h2></div></div>
                    <div class="con-actual-form-row">
                        <div class="con-actual-form-group"><label for="experience">Fresher / Experience <span>*</span></label><select id="experience" name="experience" required><option value="">Select</option><option value="Fresher" <?= ($form['experience'] ?? '') === 'Fresher' ? 'selected' : ''; ?>>Fresher</option><option value="Experience" <?= ($form['experience'] ?? '') === 'Experience' ? 'selected' : ''; ?>>Experience</option></select></div>
                    </div>
                    <div class="con-actual-form-group"><label for="experience_description">Experience Description</label><textarea id="experience_description" name="experience_description" rows="3" placeholder="EXPERIENCE DETAILS"><?= $escape($form['experience_description'] ?? ''); ?></textarea></div>

                    <div class="form-input-section-title"><div class="input-section-title"><span class="input-section-title-icon">03</span><h2>Educational Qualifications</h2></div></div>
                    <div class="add-student-qualification-wrap">
                        <table class="add-student-qualification-table">
                            <thead><tr><th>Qualification</th><th>Course / Stream</th><th>Percentage</th><th>Year of Passing</th></tr></thead>
                            <tbody>
                                <tr><th scope="row">10th</th><td><span>Secondary school</span></td><td><input aria-label="10th percentage" name="ten_th_percentage" type="number" min="0" max="100" step="0.01" value="<?= $escape($form['ten_th_percentage'] ?? ''); ?>"></td><td><input aria-label="10th year of passing" name="ten_th_year_of_passing" type="text" inputmode="numeric" value="<?= $escape($form['ten_th_year_of_passing'] ?? ''); ?>"></td></tr>
                                <tr><th scope="row">12th</th><td><span>Higher secondary</span></td><td><input aria-label="12th percentage" name="twelve_th_percentage" type="number" min="0" max="100" step="0.01" value="<?= $escape($form['twelve_th_percentage'] ?? ''); ?>"></td><td><input aria-label="12th year of passing" name="twelve_th_year_of_passing" type="text" inputmode="numeric" value="<?= $escape($form['twelve_th_year_of_passing'] ?? ''); ?>"></td></tr>
                                <tr><th scope="row">Graduation</th><td><input aria-label="Graduation course" name="graduation" type="text" value="<?= $escape($form['graduation'] ?? ''); ?>"></td><td><input aria-label="Graduation percentage" name="graduation_percentage" type="number" min="0" max="100" step="0.01" value="<?= $escape($form['graduation_percentage'] ?? ''); ?>"></td><td><input aria-label="Graduation year of passing" name="graduation_year_of_passing" type="text" inputmode="numeric" value="<?= $escape($form['graduation_year_of_passing'] ?? ''); ?>"></td></tr>
                                <tr><th scope="row">Post graduation</th><td><input aria-label="Post graduation course" name="post_graduation" type="text" value="<?= $escape($form['post_graduation'] ?? ''); ?>"></td><td><input aria-label="Post graduation percentage" name="post_graduation_percentage" type="number" min="0" max="100" step="0.01" value="<?= $escape($form['post_graduation_percentage'] ?? ''); ?>"></td><td><input aria-label="Post graduation year of passing" name="post_graduation_year_of_passing" type="text" inputmode="numeric" value="<?= $escape($form['post_graduation_year_of_passing'] ?? ''); ?>"></td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="form-input-section-title"><div class="input-section-title"><span class="input-section-title-icon">04</span><h2>Skills and Resume</h2></div></div>
                    <div class="con-actual-form-group"><label for="skills">Skills</label><textarea id="skills" name="skills" rows="3" placeholder="SKILLS"><?= $escape($form['skills'] ?? ''); ?></textarea></div>
                    <div class="con-actual-form-group"><label for="resume">Upload Resume <span>*</span></label><input class="add-student-file-input" id="resume" name="resume" type="file" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required><small class="add-student-file-note">PDF, DOC, or DOCX · up to 5 MB</small></div>

                    <button class="form-submit-btn" type="submit"><span aria-hidden="true"><i class="fa fa-plus"></i></span>Add Student</button>
                    <a class="con-form-cancel-btn add-student-cancel" href="view-student.php">Cancel</a>
                </form>
            </div>
        </div>
    </section>
</section>

<script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/jquery.scrollTo.js"></script>
</body>
</html>
