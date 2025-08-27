<?php
config("database");
repository("scholarship");
repository("campus");

$account_id    = $_SESSION['account_id'] ?? 0;
$is_head_admin = $_SESSION['is_head_admin'] ?? false;
$campus_id     = $_SESSION['campus_id'] ?? null;

// Fetch Scholarships with optional filters
$type_filter   = $_GET['type_filter'] ?? '';
$offer_filter  = $_GET['offer_filter'] ?? '';
$campus_filter = $is_head_admin ? ($_GET['campus_filter'] ?? '') : $campus_id;
$filters = [];

if (!$is_head_admin) {
    // Campus Admin: show Academic (read-only) + Non-Academic for their campus
    // Also include Uniwide (Campus_ID = 0)
    $filters[] = [
        "condition" => "(Type='Academic' OR (Type='Non-Academic' AND (Campus_ID = ? OR Campus_ID is NULL)))",
        "params" => [$campus_id],
        "types" => "i"
    ];
}

if (!empty($campus_filter)) {
    // Head Admin: selected campus should also show Uniwide (Campus_ID = 0)
    $filters[] = [
        "condition" => "(Campus_ID = ? OR Campus_ID is NULL)",
        "params" => [intval($campus_filter)],
        "types" => "i"
    ];
}

if ($type_filter) {
    $filters[] = [
        "condition" => "Type = ?",
        "params" => [$type_filter],
        "types" => "s"
    ];
}

if ($offer_filter) {
    $filters[] = [
        "condition" => "Offer_Type = ?",
        "params" => [$offer_filter],
        "types" => "s"
    ];
}

$scholarships = getAllScholarships(conn, $filters);
$campuses = getAllCampuses(conn);

partials("layouts/private-head");
partials("layouts/admin/nav");
partials("layouts/admin/sidebar");
?>
<div id="layoutSidenav_content" class="main-content">
    <main class="container-fluid px-4 mt-4">
        <div class="card mb-4">
            <?php partials("card-header", ["icon" => "<i class='fas fa-graduation-cap me-1'></i>", "card_header_title" => "Manage Scholarships"]) ?>
            <div class="card-body">
                <?php
                // Filters
                partials("filters/scholarships", [
                    "type_filter" => $type_filter,
                    "offer_filter" => $offer_filter,
                    "is_head_admin" => $is_head_admin,
                    "campuses" => $campuses,
                    "campus_filter" => $campus_filter,
                ]);
                // Table
                partials("tables/scholarships", [
                    "scholarships" => $scholarships,
                    "is_head_admin" => $is_head_admin,
                ]);
                ?>
            </div>
        </div>
    </main>
</div>
<?php
// Add Scholarship Modal
partials("modals/scholarships/add-scholarship");

// Edit Scholarship Modal
partials("modals/scholarships/edit-scholarship");

// View Scholarship Modal
partials("modals/scholarships/view-scholarship");

partials("layouts/admin/footer");
?>
<script src="<?= BASE_URL ?>/admin/js/scholarships.js" type="text/javascript"></script>