<?php
session_start();

if (!isset($_SESSION['email'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['email']);
    header('location: login.php');
    exit;
}

require_once 'db_connect.php';
include 'header.php';

// Validate and sanitize the ID parameter from the URL
if (isset($_GET['id'])) {

    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Fetch requirement details
    $sql = "SELECT * FROM tbl_requirement WHERE Id = $id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        // Populate fields
        $company_name = $row['company_name'];
        $location = $row['location'];
        $position_level = $row['position_level'];
        $no_of_positions = $row['no_of_positions'];
        $job_profile = $row['job_profile'];
        $job_description = $row['job_description'];
        $skills_required = $row['skills_required'];
        $education = $row['education'];
        $open_date = $row['open_date'];
        $close_date = $row['close_date'] ?? '';
        $select_candidate = $row['select_candidate'];
        $years_of_experience = $row['years_of_experience'] ?? '';

    } else {
        echo "No requirement found with the given ID.";
        exit();
    }

} else {
    echo "ID parameter is missing.";
    exit();
}
?>

<body>

<section id="main-consultancy-content">
<section class="out-wrapper">

<div class="inner-wrapper">

    <div class="universal-form">

        <!-- Header -->
        <div class="con-form-header">

            <div class="form-title">

                <span class="con-form-header-icon">✏️</span>

                <div>
                    <h2>Update Requirement</h2>
                    <p>Update job requirement details</p>
                </div>

            </div>

        </div>

        <!-- Form -->
        <form action="" method="post" class="con-actual-form">

            <input type="hidden"
                   name="id"
                   value="<?= htmlspecialchars($id); ?>">

            <!-- Company Name -->
            <div class="con-actual-form-group">
                <label>Company Name <span>*</span></label>

                <input type="text"
                       name="company_name"
                       placeholder="Enter company name"
                       required
                       value="<?= htmlspecialchars($company_name); ?>">
            </div>

            <!-- Location -->
            <div class="con-actual-form-group">
                <label>Location <span>*</span></label>

                <input type="text"
                       name="location"
                       placeholder="Enter location"
                       required
                       value="<?= htmlspecialchars($location); ?>">
            </div>

            <!-- Position Level -->
            <div class="con-actual-form-group">
                <label>Position Level <span>*</span></label>

                <select id="position_level"
                        name="position_level"
                        required>

                    <option value="">Select Position Level</option>

                    <option value="Fresher"
                        <?= ($position_level == 'Fresher') ? 'selected' : ''; ?>>
                        Fresher
                    </option>

                    <option value="Experienced"
                        <?= ($position_level == 'Experienced') ? 'selected' : ''; ?>>
                        Experienced
                    </option>

                </select>
            </div>

            <!-- Experience -->
            <div class="con-actual-form-group"
                 id="experience_div"
                 style="<?= ($position_level == 'Experienced') ? 'display:block;' : 'display:none;'; ?>">

                <label>Years of Experience</label>

                <input type="text"
                       name="years_of_experience"
                       placeholder="Enter years of experience"
                       min="0"
                       value="<?= htmlspecialchars($years_of_experience); ?>">
            </div>
          <div class="con-actual-form-row">
            <!-- Number of Positions -->
            <div class="con-actual-form-group">
                <label>Number of Positions <span>*</span></label>

                <input type="number"
                       name="no_of_positions"
                       placeholder="Enter number of positions"
                       required
                       min="1"
                       value="<?= htmlspecialchars($no_of_positions); ?>">
            </div>

            <!-- Job Profile -->
            <div class="con-actual-form-group">
                <label>Job Profile <span>*</span></label>

                <input type="text"
                       name="job_profile"
                       placeholder="Enter job profile"
                       required
                       value="<?= htmlspecialchars($job_profile); ?>">
            </div>
          </div>

            <!-- Job Description -->
            <div class="con-actual-form-group">
                <label>Job Description <span>*</span></label>

                <textarea name="job_description"
                          placeholder="Enter job description"
                          style="min-height: 75px !important;"
                          required><?= htmlspecialchars($job_description); ?></textarea>
            </div>

            <!-- Skills -->
            <div class="con-actual-form-group">
                <label>Skills Required <span>*</span></label>

                <textarea
                       name="skills_required"
                       placeholder="Enter required skills"
                       style="min-height: 75px !important;"
                       required><?= htmlspecialchars($skills_required); ?></textarea>
            </div>

            <div class="con-actual-form-row">
            <!-- Education -->
            <div class="con-actual-form-group">
                <label>Education <span>*</span></label>

                <input type="text"
                       name="education"
                       placeholder="Enter education"
                       required
                       value="<?= htmlspecialchars($education); ?>">
            </div>

            <!-- Select Candidate -->
            <div class="con-actual-form-group">
                <label>Select Candidate <span>*</span></label>

                <input type="number"
                       name="select_candidate"
                       placeholder="Enter candidate count"
                       required
                       min="0"
                       value="<?= htmlspecialchars($select_candidate); ?>">
            </div>
            </div>

            <!-- Dates -->
            <div class="con-actual-form-row">

                <div class="con-actual-form-group">
                    <label>Open Date <span>*</span></label>

                    <input type="date"
                           name="open_date"
                           required
                           value="<?= htmlspecialchars($open_date); ?>">
                </div>

                <div class="con-actual-form-group">
                    <label>Close Date <span>*</span></label>

                    <input type="date"
                           name="close_date"
                           required
                           value="<?= htmlspecialchars($close_date); ?>">
                </div>

            </div>


            <!-- Submit -->
            <button type="submit"
                    name="update"
                    class="form-submit-btn">

                <span>✏️</span>
                Update Requirement

            </button>

        </form>

        <?php

        if (isset($_POST['update'])) {

            // Get form values
            $id = mysqli_real_escape_string($conn, $_POST['id']);
            $company_name = mysqli_real_escape_string($conn, $_POST['company_name']);
            $location = mysqli_real_escape_string($conn, $_POST['location']);
            $position_level = mysqli_real_escape_string($conn, $_POST['position_level']);
            $no_of_positions = mysqli_real_escape_string($conn, $_POST['no_of_positions']);
            $job_profile = mysqli_real_escape_string($conn, $_POST['job_profile']);
            $job_description = mysqli_real_escape_string($conn, $_POST['job_description']);
            $skills_required = mysqli_real_escape_string($conn, $_POST['skills_required']);
            $education = mysqli_real_escape_string($conn, $_POST['education']);
            $open_date = mysqli_real_escape_string($conn, $_POST['open_date']);
            $close_date = mysqli_real_escape_string($conn, $_POST['close_date']);
            $select_candidate = mysqli_real_escape_string($conn, $_POST['select_candidate']);

            // Optional experience field
            $years_of_experience = isset($_POST['years_of_experience'])
                ? mysqli_real_escape_string($conn, $_POST['years_of_experience'])
                : null;

            // Update record
            $sql = "UPDATE tbl_requirement SET
                        company_name = '$company_name',
                        location = '$location',
                        position_level = '$position_level',
                        no_of_positions = $no_of_positions,
                        job_profile = '$job_profile',
                        job_description = '$job_description',
                        skills_required = '$skills_required',
                        education = '$education',
                        open_date = '$open_date',
                        close_date = '$close_date',
                        select_candidate = '$select_candidate',
                        years_of_experience = '$years_of_experience'
                    WHERE Id = $id";

            if (mysqli_query($conn, $sql)) {

                echo "<script>
                        alert('Updated Successfully');
                        window.location.href='view-requirement.php';
                      </script>";

            } else {

                echo "Error: " . mysqli_error($conn);
            }
        }

        ?>

    </div>

</div>

</section>
</section>

<!-- <?php include 'footer.php'; ?> -->

<script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/jquery.scrollTo.js"></script>

<script>
document.getElementById('position_level').addEventListener('change', function () {

    var experienceDiv = document.getElementById('experience_div');

    if (this.value === 'Experienced') {
        experienceDiv.style.display = 'block';
    } else {
        experienceDiv.style.display = 'none';
    }

});
</script>

</body>
</html>