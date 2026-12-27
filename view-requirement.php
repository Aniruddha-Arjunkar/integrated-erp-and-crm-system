<?php
session_start();

if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit();
}

require_once 'db_connect.php';
include 'header.php';


/* =========================================================
   FETCH REQUIREMENTS
========================================================= */

$sql = "SELECT * FROM tbl_requirement ORDER BY Id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}

$total_records = mysqli_num_rows($result);

?>


<!-- =========================================================
     MAIN CONTENT
========================================================= -->

<section id="main-consultancy-content">

    <section class="out-wrapper">

        <div class="cons-view-data-page">


            <!-- =================================================
                 PAGE HEADER
            ================================================== -->

            <div class="cons-view-data-page-header">

                <div class="cons-view-title-wrap">

                    <h1 class="cons-table-title">

                        <span class="cons-table-title-icon">
                            📋
                        </span>

                        View Current Requirements

                    </h1>

                    <p class="cons-table-subtitle">
                        View and manage all current job requirements
                    </p>

                </div>


                <!-- RECORD COUNT -->

                <span class="cons-record-count">

                    <?= $total_records; ?>

                    <?= ($total_records == 1)
                        ? 'record'
                        : 'records';
                    ?>

                </span>

            </div>


            <!-- =================================================
                 CARD
            ================================================== -->

            <div class="cons-table-card">


                <!-- =================================================
                     SEARCH
                ================================================== -->

                <div class="table-data-filter-section">

                    <div class="view-record-search-wrap">

                        <span class="view-records-search-icon">
                            🔍
                        </span>

                        <input
                            type="text"
                            id="txt_searchall"
                            class="table-record-search"
                            placeholder="Search company, job profile, skills..."
                            autocomplete="off"
                        >

                    </div>

                </div>


                <!-- =================================================
                     TABLE
                ================================================== -->

                <div
                    class="cons-table-wrapper"
                    id="scrollable-content"
                >

                    <table
                        class="cons-actual-table"
                        id="requirementTable"
                    >

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Company Name</th>
                                <th>Job Profile</th>
                                <th>Position Level</th>
                                <th>Years of Experience</th>
                                <th>Skills Required</th>
                                <th>Open Date</th>
                                <th>Close Date</th>
                                <th>Select Candidate</th>
                                <th>Action</th>

                            </tr>

                        </thead>


                        <tbody>

                        <?php

                        if ($total_records > 0) {

                            $i = 1;

                            while ($row = mysqli_fetch_assoc($result)) {

                                $id = $row['Id'];

                        ?>

                            <tr>


                                <!-- SR NO -->

                                <td class="view-client-sr">

                                    <?= $i++; ?>

                                </td>


                                <!-- COMPANY -->

                                <td class="view-client-name">

                                    <?= htmlspecialchars(
                                        $row['company_name'] ?? '',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>

                                </td>


                                <!-- JOB PROFILE -->

                                <td>

                                    <?= htmlspecialchars(
                                        $row['job_profile'] ?? '',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>

                                </td>


                                <!-- POSITION LEVEL -->

                                <td>

                                    <?= htmlspecialchars(
                                        $row['position_level'] ?? '',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>

                                </td>



                                <!-- EXPERIENCE -->

                                <td>

                                    <?= htmlspecialchars(
                                        $row['years_of_experience'] ?? '',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>

                                </td>

                          <!-- SKILLS -->

                                <td  style="min-width: 150px !important;">

                                    <?= htmlspecialchars(
                                        $row['skills_required'] ?? '',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>

                                </td>
                                


                                <!-- OPEN DATE -->

                                <td>

                                    <?= htmlspecialchars(
                                        $row['open_date'] ?? '',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>

                                </td>


                                <!-- CLOSE DATE -->

                                <td>

                                    <?= htmlspecialchars(
                                        $row['close_date'] ?? '',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>

                                </td>


                                <!-- SELECT CANDIDATE -->

                                <td>

                                    <?= htmlspecialchars(
                                        $row['select_candidate'] ?? '',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>

                                </td>


                                <!-- ACTION -->

                                <td class="req-action-cell">

                                    <button
                                        type="button"
                                        class="table-record-action-btn req-action-trigger"
                                        aria-haspopup="true"
                                        aria-expanded="false"
                                        onclick="toggleRequirementActions(this)"
                                    >
                                        Actions
                                    </button>

                                    <div class="req-action-menu" style="display:none;">
                                        <a
                                            class="req-action-menu-item req-action-view"
                                            href="view-requirement-detail.php?id=<?= urlencode((string) $id); ?>"
                                        >View</a>
                                        <a
                                            class="req-action-menu-item req-action-close"
                                            href="delete2.php?id=<?= urlencode((string) $id); ?>"
                                        >Close</a>
                                    </div>
                                </td>
                            </tr>

                        <?php

                            }

                        } else {

                        ?>

                            <tr>

                                <td
                                    colspan="10"
                                    class="view-client-no-data"
                                >
                                    No current requirements found.

                                </td>

                            </tr>

                        <?php

                        }

                        ?>

                        </tbody>

                    </table>

                </div>


                <!-- =================================================
                     BOTTOM HORIZONTAL SCROLLBAR
                ================================================== -->

                <div
                    class="view-client-bottom-scroll"
                    id="viewClientBottomScroll"
                >

                    <div
                        class="view-client-bottom-scroll-inner"
                        id="viewClientBottomScrollInner"
                    ></div>

                </div>


            </div>

        </div>

    </section>

</section>


<!-- =========================================================
     SEARCH JAVASCRIPT
========================================================= -->

<script>

document.addEventListener(
    "DOMContentLoaded",
    function () {

        const searchInput =
            document.getElementById(
                "txt_searchall"
            );

        const table =
            document.getElementById(
                "requirementTable"
            );


        if (!searchInput || !table) {
            return;
        }


        const tbody =
            table.querySelector("tbody");


        /* ================================================
           FILTER TABLE
        ================================================ */

        function filterRows() {

            const filter =
                searchInput.value
                    .toLowerCase()
                    .trim();


            const rows =
                tbody.querySelectorAll("tr");


            rows.forEach(
                function (row) {

                    const noData =
                        row.querySelector(
                            ".view-client-no-data"
                        );


                    if (noData) {
                        return;
                    }


                    const rowText =
                        row.innerText
                            .toLowerCase();


                    if (
                        filter === "" ||
                        rowText.includes(filter)
                    ) {

                        row.style.display = "";

                    } else {

                        row.style.display = "none";

                    }

                }
            );

        }


        searchInput.addEventListener(
            "input",
            filterRows
        );

    }
);


/* =========================================================
   BOTTOM SCROLLBAR SYNC
========================================================= */

document.addEventListener(
    "DOMContentLoaded",
    function () {

        const bottomScroll =
            document.getElementById(
                "viewClientBottomScroll"
            );

        const bottomInner =
            document.getElementById(
                "viewClientBottomScrollInner"
            );

        const tableWrapper =
            document.querySelector(
                ".view-clients-table-wrapper"
            );


        if (
            !bottomScroll ||
            !bottomInner ||
            !tableWrapper
        ) {
            return;
        }


        function updateScrollWidth() {

            bottomInner.style.width =
                tableWrapper.scrollWidth + "px";

        }


        updateScrollWidth();


        window.addEventListener(
            "resize",
            updateScrollWidth
        );


        bottomScroll.addEventListener(
            "scroll",
            function () {

                tableWrapper.scrollLeft =
                    bottomScroll.scrollLeft;

            }
        );


        tableWrapper.addEventListener(
            "scroll",
            function () {

                bottomScroll.scrollLeft =
                    tableWrapper.scrollLeft;

            }
        );

    }
);

</script>

<script>
/* Requirement row actions use the same floating dropdown behavior as
   solar-view-inquiry.php while keeping requirement-specific class names. */
let activeRequirementMenu = null;

function closeRequirementActions() {
    if (!activeRequirementMenu) return;

    const menu = activeRequirementMenu;
    const trigger = menu._reqTrigger;
    if (menu._reqParent) menu._reqParent.appendChild(menu);
    menu.style.display = 'none';
    menu.style.visibility = '';
    menu.style.position = '';
    menu.style.left = '';
    menu.style.top = '';
    menu.style.maxHeight = '';
    if (trigger) trigger.setAttribute('aria-expanded', 'false');
    activeRequirementMenu = null;
}

function toggleRequirementActions(button) {
    const menu = button._reqMenu || button.parentElement.querySelector('.req-action-menu');
    if (!menu) return;
    button._reqMenu = menu;

    const wasActive = activeRequirementMenu === menu;
    closeRequirementActions();
    if (wasActive) return;

    menu._reqParent = menu.parentElement;
    menu._reqTrigger = button;
    document.body.appendChild(menu);
    menu.style.position = 'fixed';
    menu.style.display = 'flex';
    menu.style.visibility = 'hidden';
    menu.style.maxHeight = Math.max(100, window.innerHeight - button.getBoundingClientRect().bottom - 24) + 'px';
    activeRequirementMenu = menu;

    const rect = button.getBoundingClientRect();
    const left = Math.max(10, Math.min(rect.right - menu.offsetWidth, window.innerWidth - menu.offsetWidth - 10));
    const top = Math.min(rect.bottom + 7, window.innerHeight - menu.offsetHeight - 10);
    menu.style.left = left + 'px';
    menu.style.top = Math.max(10, top) + 'px';
    menu.style.visibility = 'visible';
    button.setAttribute('aria-expanded', 'true');
}

document.addEventListener('click', function (event) {
    if (activeRequirementMenu &&
        !activeRequirementMenu.contains(event.target) &&
        !event.target.closest('.req-action-trigger')) {
        closeRequirementActions();
    }
});

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') closeRequirementActions();
});

window.addEventListener('scroll', closeRequirementActions, true);
window.addEventListener('resize', closeRequirementActions);
</script>


<!-- =========================================================
     EXISTING JS
========================================================= -->

<script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/jquery.scrollTo.js"></script>
<script src="js/search.js"></script>

</body>
</html>

