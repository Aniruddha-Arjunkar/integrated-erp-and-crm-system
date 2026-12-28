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

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    exit('A valid requirement ID is required.');
}

$stmt = mysqli_prepare($conn, 'SELECT * FROM tbl_requirement WHERE Id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$row) {
    http_response_code(404);
    exit('Requirement not found.');
}

$value = static function ($key) use ($row) {
    $text = trim((string) ($row[$key] ?? ''));
    return $text !== '' ? htmlspecialchars($text, ENT_QUOTES, 'UTF-8') : 'Not provided';
};

include 'header.php';
?>

<main id="main-consultancy-content" class="req-detail-page">
    <section class="out-wrapper">
        <div class="cons-view-data-page req-detail-shell">
            <div class="req-detail-heading">
                <div class="req-detail-title-wrap">
                    <div class="req-detail-eyebrow">CONSULTANCY · REQUIREMENTS</div>
                    <h1 class="req-detail-title"><span aria-hidden="true">📋</span> Requirement Details</h1>
                    <p class="req-detail-subtitle">Review the role information and hiring timeline.</p>
                </div>

                <div class="req-detail-actions">
                    <a class="req-detail-back" href="view-requirement.php">
                        <span aria-hidden="true">←</span> Back
                    </a>
                    <a class="req-detail-update" href="update-requirement.php?id=<?= (int) $id; ?>">
                        <span aria-hidden="true">✎</span> Update Requirement
                    </a>
                </div>
            </div>

            <section class="req-detail-hero">
                <div class="req-detail-company-mark" aria-hidden="true">🏢</div>
                <div class="req-detail-hero-copy">
                    <span class="req-detail-label">COMPANY</span>
                    <h2><?= $value('company_name'); ?></h2>
                    <p><?= $value('job_profile'); ?></p>
                </div>
                <div class="req-detail-id-pill">Requirement #<?= (int) $id; ?></div>
            </section>

            <div class="req-detail-grid">
                <section class="req-detail-card req-detail-overview">
                    <div class="req-detail-card-heading">
                        <span class="req-detail-card-icon" aria-hidden="true">✦</span>
                        <div><h2>Role overview</h2><p>Position and candidate profile</p></div>
                    </div>
                    <dl class="req-detail-facts">
                        <div><dt>Location</dt><dd><?= $value('location'); ?></dd></div>
                        <div><dt>Open positions</dt><dd><?= $value('no_of_positions'); ?></dd></div>
                        <div><dt>Position level</dt><dd><?= $value('position_level'); ?></dd></div>
                        <div><dt>Experience</dt><dd><?= $value('years_of_experience'); ?></dd></div>
                        <div><dt>Education</dt><dd><?= $value('education'); ?></dd></div>
                        <div><dt>Selected candidate</dt><dd><?= $value('select_candidate'); ?></dd></div>
                    </dl>
                </section>

                <section class="req-detail-card req-detail-timeline">
                    <div class="req-detail-card-heading">
                        <span class="req-detail-card-icon req-detail-calendar-icon" aria-hidden="true">◷</span>
                        <div><h2>Hiring timeline</h2><p>Requirement availability dates</p></div>
                    </div>
                    <div class="req-detail-date-list">
                        <div class="req-detail-date-item">
                            <span class="req-detail-date-dot"></span>
                            <div><span>Open date</span><strong><?= $value('open_date'); ?></strong></div>
                        </div>
                        <div class="req-detail-date-item req-detail-date-end">
                            <span class="req-detail-date-dot"></span>
                            <div><span>Close date</span><strong><?= $value('close_date'); ?></strong></div>
                        </div>
                    </div>
                </section>

                <section class="req-detail-card req-detail-wide-card">
                    <div class="req-detail-card-heading">
                        <span class="req-detail-card-icon" aria-hidden="true">▤</span>
                        <div><h2>Job description</h2><p>Responsibilities and role context</p></div>
                    </div>
                    <div class="req-detail-rich-text"><?= nl2br($value('job_description')); ?></div>
                </section>

                <section class="req-detail-card req-detail-wide-card req-detail-skills-card">
                    <div class="req-detail-card-heading">
                        <span class="req-detail-card-icon" aria-hidden="true">✧</span>
                        <div><h2>Skills required</h2><p>Experience and capabilities requested</p></div>
                    </div>
                    <div class="req-detail-rich-text"><?= nl2br($value('skills_required')); ?></div>
                </section>
            </div>
        </div>
    </section>
</main>

<script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/jquery.scrollTo.js"></script>
</body>
</html>
