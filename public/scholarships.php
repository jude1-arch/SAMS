<?php

include('includes/lock.php');
include('includes/config.php');
// Only fetch active scholarships
$sql = mysqli_query($conn, "SELECT * FROM scholarships WHERE status='Active'");

// User info
$user_id = $_SESSION['userid'] ?? 0;
$user_email = $_SESSION['email'] ?? '';

$campus_res = mysqli_query($conn, "SELECT Campus_ID FROM accounts WHERE ID = $user_id LIMIT 1");
$campus_row = mysqli_fetch_assoc($campus_res);
$user_campus_id = $campus_row['Campus_ID'] ?? 0;

// Fetch only active scholarships available for the user's campus or uni-wide
$sql = mysqli_query($conn, "SELECT 
                                a.* 
                            FROM 
                                scholarships a
                            WHERE 
                                a.status='Active' AND
                                (
                                    a.Campus_ID = $user_campus_id
                                    OR a.Campus_ID IS NULL
                                    OR a.Campus_ID = 0
                                ) AND
                                a.ID NOT IN (SELECT a.Scholarship_id FROM applications a INNER JOIN applicants b ON a.Applicant_id = b.ID WHERE b.Account_id = $user_id AND a.Scholarship_id IS NOT NULL)
                            ORDER BY
                                a.ID DESC
                                
");

// Get active setting ID
$setting_res = mysqli_query($conn, "SELECT id FROM settings WHERE status='Active' LIMIT 1");
$setting = mysqli_fetch_assoc($setting_res);
$setting_id = $setting['id'] ?? 0;

// Get campuses 
$campuses = mysqli_query($conn, "SELECT ID, Campus FROM campuses ORDER BY Campus");

// Get departments 
$departments = mysqli_query($conn, "SELECT ID, Department_description, Campus_id FROM departments ORDER BY Department_description");

// Get programs 
$programs = mysqli_query($conn, "SELECT ID, Program_description, Department_id FROM programs ORDER BY Program_description");
// Required documents
$documents = [];
if (!empty($row['required_document'])) {
    $documents = array_map('trim', explode('|', $row['required_document']));
}
partials("layouts/public-head", ["title" => "Available Scholarships"]);
?>

<body>
    <?php
    include('includes/user-header.php');
    ?>


    <div class="container p-5">
        <h3 class="mb-3 fw-bolder text-light rounded p-2" style="background-color: brown;">Available Scholarships:</h3>
        <div class="row mb-4">
            <div class="col-md-2">
                <label for="categoryFilter" class="form-label">Category:</label>
                <select id="categoryFilter" class="form-select">
                    <option value="all" selected>All</option>
                    <option value="Academic">Academic</option>
                    <option value="Non-Academic">Non-Academic</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="typeFilter" class="form-label">Type:</label>
                <select id="typeFilter" class="form-select">
                    <option value="all" selected>All</option>
                    <option value="Public">Public</option>
                    <option value="Private">Private</option>
                </select>
            </div>
        </div>

        <div class="row">
            <?php while ($row = mysqli_fetch_array($sql)) {
                $scholarship_id = $row['ID'];
                $category = $row['Type'] ?? 'Academic';
                $type = $row['Offer_Type'] ?? 'Public';
            ?>
                <div class="col-md-4 mb-4 scholarship-card"
                    data-category="<?= $category ?>"
                    data-type="<?= $type ?>">
                    <div class="card shadow h-100 d-flex flex-column">
                        <div class="card-body d-flex flex-column">
                            <h4 class="card-title" style="color: brown;"><?= htmlspecialchars($row['Scholarship_type']) ?></h4>
                            <p class="card-text text-muted"><?= htmlspecialchars($row['Scholarship_description']) ?></p>
                            <h6>Eligibility</h6>
                            <p class="text-muted"><?= htmlspecialchars($row['Details']) ?></p>
                            <p><small class="text-muted"><span class="fw-medium">Deadline:</span> <?= htmlspecialchars($row['Deadline']) ?></small></p>
                            <a href="scholarship_detail?scholarship_id=<?= $scholarship_id ?>"
                                class="btn w-100 text-light mt-auto" style="background-color: brown;">
                                More Details
                            </a>
                        </div>
                    </div>
                </div>
            <?php } ?>

            <div class="col-12 text-center mt-3">
                <button class="btn text-light" data-bs-toggle="modal" data-bs-target="#scholarshipModal" style="background-color: brown;">Apply Now</button>
            </div>
        </div>
    </div>

    <?php
    include('includes/footer.php');
    ?>
    <div class="modal fade" id="scholarshipModal" tabindex="-1" aria-labelledby="scholarshipModalLabel" aria-hidden="true" enctype="multipart/form-data">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Scholarship Application</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="alert alert-info p-2">
                    <small>Fields marked with <span class="text-danger">*</span> are required.</small>
                </div>
                <div class="modal-body">
                    <form id="scholarshipForm" action="includes/apply.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="scholarship_id" value="<?= htmlspecialchars($scholarship_id); ?>">
                        <input type="hidden" name="user_id" value="<?= htmlspecialchars($user_id); ?>">
                        <input type="hidden" name="email" value="<?= htmlspecialchars($user_email); ?>">
                        <input type="hidden" name="setting_id" value="<?= htmlspecialchars($setting_id); ?>">
                        <!-- Personal Information -->
                        <h5>Personal Information</h5>
                        <?php
                        $account_id = $_SESSION['userid'] ?? 0;

                        if ($account_id == 0) {
                            die("Session expired or account not found. Please log in again.");
                        }

                        // Fetch the applicant record
                        $applicant_q = mysqli_query($conn, "SELECT * FROM applicants WHERE Account_id = $account_id LIMIT 1");
                        $applicant = mysqli_fetch_assoc($applicant_q) ?? [];
                        ?>

                        <div class="mb-3">
                            <label for="id_number" class="form-label">ID Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="id_number" name="id_number" required maxlength="13"
                                value="<?= htmlspecialchars($applicant['ID_Number'] ?? '') ?>">
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="first_name" name="first_name" required maxlength="15"
                                    value="<?= htmlspecialchars($applicant['First_name'] ?? '') ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="middle_name" class="form-label">Middle Name</label>
                                <input type="text" class="form-control" id="middle_name" name="middle_name" maxlength="13"
                                    value="<?= htmlspecialchars($applicant['Middle_name'] ?? '') ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="last_name" name="last_name" required maxlength="13"
                                    value="<?= htmlspecialchars($applicant['Last_name'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="year_level" class="form-label">Year Level <span class="text-danger">*</span></label>
                                <select class="form-select" id="year_level" name="year_level" required>
                                    <option value="" disabled>Select Year Level</option>
                                    <?php
                                    $year_levels = [1 => "1st Year", 2 => "2nd Year", 3 => "3rd Year", 4 => "4th Year"];
                                    foreach ($year_levels as $num => $text) {
                                        $selected = ($applicant['Year_Level'] ?? '') == $num ? 'selected' : '';
                                        echo "<option value='$num' $selected>$text</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="sex" class="form-label">Sex <span class="text-danger">*</span></label>
                                <select class="form-select" id="sex" name="sex" required>
                                    <option value="" disabled>--Select Sex--</option>
                                    <?php
                                    $sex_options = ['Male', 'Female'];
                                    foreach ($sex_options as $sex) {
                                        $selected = ($applicant['Sex'] ?? '') == $sex ? 'selected' : '';
                                        echo "<option value='$sex' $selected>$sex</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="birthdate" class="form-label">Birthdate <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="birthdate" name="birthdate" max="<?= date("Y-m-d") ?>" required
                                    value="<?= htmlspecialchars($applicant['Birthdate'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="age" class="form-label">Age <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="age" name="age" min="10" max="100" required readonly
                                    value="<?= htmlspecialchars($applicant['Age'] ?? '') ?>">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="marital_status" class="form-label">Marital Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="marital_status" name="marital_status" required>
                                    <option value="" Disabled selected>--Select Status--</option>
                                    <option value="Single">Single</option>
                                    <option value="Married">Married</option>
                                    <option value="Divorced">Divorced</option>
                                    <option value="Widowed">Widowed</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="religion" class="form-label">
                                    Religion <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="religion" name="religion" required>
                                    <option value="" disabled selected>--Select Religion--</option>
                                    <option value="Roman Catholic">Roman Catholic</option>
                                    <option value="Protestant">Protestant</option>
                                    <option value="Iglesia ni Cristo">Iglesia ni Cristo</option>
                                    <option value="Seventh-day Adventist">Seventh-day Adventist</option>
                                    <option value="Jehovah's Witnesses">Jehovah's Witnesses</option>
                                    <option value="Baptist">Baptist</option>
                                    <option value="Islam">Islam</option>
                                    <option value="Buddhism">Buddhism</option>
                                    <option value="Hinduism">Hinduism</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="contact_number" class="form-label">Contact Number <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" id="contact_number" name="contact_number" required maxlength="11" pattern="[0-9]{11}">
                            <div class="form-text">Format: 11 digits only</div>
                        </div>
                        <div class="mb-3">
                            <label for="citizenship" class="form-label">
                                Citizenship <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="citizenship" name="citizenship" required>
                                <option value="" disabled selected>--Select Citizenship--</option>
                                <option value="Filipino">Filipino</option>
                                <option value="Dual Citizenship">Dual Citizenship</option>
                                <option value="Foreigner">Foreigner</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="sibling_order" class="form-label">
                                Sibling Order <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="sibling_order" name="sibling_order" required>
                                <option value="" disabled selected>--Select Sibling Order--</option>
                                <option value="1st">1st</option>
                                <option value="2nd">2nd</option>
                                <option value="3rd">3rd</option>
                                <option value="4th">4th</option>
                                <option value="5th">5th</option>
                                <option value="6th">6th</option>
                                <option value="7th">7th</option>
                                <option value="8th">8th</option>
                                <option value="9th">9th</option>
                                <option value="10th">10th</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="indigenous_affiliation" class="form-label">Indigenous Affiliation <span class="text-danger">*</span></label>
                            <select class="form-select" id="indigenous_affiliation" name="indigenous_affiliation" required>
                                <option value="" disabled selected>--Select Affiliation--</option>
                                <option value="Tagalog">Tagalog</option>
                                <option value="Itawes">Itawes</option>
                                <option value="Ilocano">Ilocano</option>
                                <option value="Ibanag">Ibanag</option>
                                <option value="Igorot">Igorot</option>
                                <option value="Aeta">Aeta</option>
                                <option value="Lumad">Lumad</option>
                                <option value="Mangyan">Mangyan</option>
                                <option value="Badjao">Badjao</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="monthlyincome_parents" class="form-label">
                                Monthly Income of Parents <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="monthlyincome_parents" name="monthlyincome_parents" required>
                                <option value="" disabled selected>-- Select Monthly Income Range --</option>
                                <option value="25000.00 up">₱25,000.00 up</option>
                                <option value="20001.00 - 24999.00">₱20,001.00 - ₱24,999.00</option>
                                <option value="15001.00 - 20000.00">₱15,001.00 - ₱20,000.00</option>
                                <option value="10001.00 - 15000.00">₱10,001.00 - ₱15,000.00</option>
                                <option value="5001.00 - 10000.00">₱5,001.00 - ₱10,000.00</option>
                                <option value="5000.00 and below">₱5,000.00 and below</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                            <textarea
                                class="form-control"
                                id="address"
                                name="address"
                                rows="2"
                                required
                                placeholder="House No., Street, Barangay, City, Province"></textarea>
                        </div>
                        <!-- Campus, Department, Program -->
                        <h5>Academic Information</h5>
                        <?php
                        $account_id = $_SESSION['account_id'];
                        $campus_q = mysqli_query($conn, "SELECT c.ID, c.Campus FROM accounts a JOIN campuses c ON a.Campus_ID = c.ID WHERE a.ID = $account_id");
                        $campus_info = mysqli_fetch_assoc($campus_q);
                        ?>
                        <input type="hidden" name="campus_id" value="<?= $campus_info['ID'] ?>">
                        <div class="mb-3">
                            <label class="form-label">Campus</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($campus_info['Campus']) ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="department_id" class="form-label">Department <span class="text-danger">*</span></label>
                            <select class="form-select" id="department_id" name="department_id" required>
                                <option value="" disabled selected>--Select Department--</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="program_id" class="form-label">Program <span class="text-danger">*</span></label>
                            <select class="form-select" id="program_id" name="program_id" required>
                                <option value="">Select Program</option>
                            </select>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="scholarship_category" class="form-label">Category <span class="text-danger">*</span></label>
                                <select class="form-select" id="scholarship_category" required>
                                    <option value="" disabled selected>-- Select Category --</option>
                                    <option value="Academic">Academic</option>
                                    <option value="Non-Academic">Non-Academic</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="scholarship_type" class="form-label">Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="scholarship_type" required>
                                    <option value="" disabled selected>-- Select Type --</option>
                                    <option value="Public">Public</option>
                                    <option value="Private">Private</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="scholarship_select" class="form-label">Select Scholarship <span class="text-danger">*</span></label>
                            <select class="form-select" id="scholarship_select" name="scholarship_id" required disabled>
                                <option value="" disabled selected>-- Select Scholarship --</option>
                                <?php
                                // Fetch active scholarships again
                                $scholarships_res = mysqli_query($conn, "SELECT * FROM scholarships WHERE status='Active'");
                                while ($sch = mysqli_fetch_assoc($scholarships_res)) {
                                    $sch_id = $sch['ID'];
                                    $sch_name = htmlspecialchars($sch['Scholarship_type']);
                                    $sch_category = $sch['Type']; // Academic / Non-Academic
                                    $sch_type = $sch['Offer_Type']; // Public / Private
                                    echo "<option value='$sch_id' data-category='$sch_category' data-type='$sch_type'>$sch_name</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Dynamic Document Uploads -->
                        <h5>Required Documents</h5>
                        <div id="required_documents">
                            <p>Select a scholarship to see required documents.</p>
                        </div>

                        <button name="btnApply" type="submit" class="btn btn-success">Submit Application</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const departments = <?php
                            $deptArray = [];
                            mysqli_data_seek($departments, 0); // reset pointer
                            while ($dept = mysqli_fetch_assoc($departments)) {
                                $deptArray[] = $dept;
                            }
                            echo json_encode($deptArray);
                            ?>;

        const programs = <?php
                            $progArray = [];
                            mysqli_data_seek($programs, 0); // reset pointer
                            while ($prog = mysqli_fetch_assoc($programs)) {
                                $progArray[] = $prog;
                            }
                            echo json_encode($progArray);
                            ?>;

        const departmentSelect = document.getElementById('department_id');
        const programSelect = document.getElementById('program_id');

        document.addEventListener('DOMContentLoaded', function() {
            // Get campus ID from hidden input
            const campusIdInput = document.querySelector('input[name="campus_id"]');
            if (!campusIdInput) return;

            const campusId = campusIdInput.value;

            if (campusId) {
                const filteredDepartments = departments.filter(d => d.Campus_id == campusId);

                departmentSelect.innerHTML = '<option value="" disabled selected>Select Department</option>';
                filteredDepartments.forEach(d => {
                    const option = document.createElement('option');
                    option.value = d.ID;
                    option.textContent = d.Department_description;
                    departmentSelect.appendChild(option);
                });

                departmentSelect.disabled = filteredDepartments.length === 0;
                programSelect.innerHTML = '<option value="">Select Program</option>';
                programSelect.disabled = true;
            }
        });

        departmentSelect.addEventListener('change', function() {
            const departmentId = this.value;

            const filteredPrograms = programs.filter(p => p.Department_id == departmentId);

            programSelect.innerHTML = '<option value="" disabled selected>Select Program</option>';
            filteredPrograms.forEach(p => {
                const option = document.createElement('option');
                option.value = p.ID;
                option.textContent = p.Program_description;
                programSelect.appendChild(option);
            });

            programSelect.disabled = filteredPrograms.length === 0;
        });
    </script>
    <script>
        const categoryFilter = document.getElementById('categoryFilter');
        const typeFilter = document.getElementById('typeFilter');
        const scholarshipCards = document.querySelectorAll('.scholarship-card');

        function filterScholarships() {
            const category = categoryFilter.value;
            const type = typeFilter.value;

            scholarshipCards.forEach(card => {
                const cardCategory = card.getAttribute('data-category');
                const cardType = card.getAttribute('data-type');

                const categoryMatch = category === 'all' || cardCategory === category;
                const typeMatch = type === 'all' || cardType === type;

                if (categoryMatch && typeMatch) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        categoryFilter.addEventListener('change', filterScholarships);
        typeFilter.addEventListener('change', filterScholarships);
    </script>

    <script>
        const scholarshipSelect = document.getElementById('scholarship_select');
        const requiredDocumentsDiv = document.getElementById('required_documents');

        // Create a JS object of scholarships with their required documents
        const scholarships = {};
        <?php
        mysqli_data_seek($sql, 0); // Reset pointer
        while ($sch = mysqli_fetch_assoc($sql)) {
            $sch_id = $sch['ID'];
            $req_docs = !empty($sch['required_document']) ? explode('|', $sch['required_document']) : [];
            $req_docs_js = json_encode(array_map('trim', $req_docs));
            echo "scholarships['$sch_id'] = $req_docs_js;\n";
        }
        ?>

        scholarshipSelect.addEventListener('change', function() {
            const selectedId = this.value;
            const docs = scholarships[selectedId] || [];
            console.log(docs)
            if (docs.length === 0) {
                requiredDocumentsDiv.innerHTML = "<p>No required documents for this scholarship.</p>";
                return;
            }

            let html = '';
            docs.forEach(doc => {
                html += `<div class="mb-3">
                    <label class="form-label">${doc} <span class="text-danger">*</span></label>
                    <input type="file" name="documents[${doc}]" class="form-control" required>
                 </div>`;
            });

            requiredDocumentsDiv.innerHTML = html;
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const categorySelect = document.getElementById('scholarship_category');
            const typeSelect = document.getElementById('scholarship_type');
            const scholarshipSelect = document.getElementById('scholarship_select');

            if (!categorySelect || !typeSelect || !scholarshipSelect) return;

            function filterScholarships() {
                const selectedCategory = categorySelect.value;
                const selectedType = typeSelect.value;

                // Enable only if both selected
                scholarshipSelect.disabled = !(selectedCategory && selectedType);

                for (let option of scholarshipSelect.options) {
                    if (!option.dataset.category || !option.dataset.type) continue; // skip placeholder
                    const matchesCategory = option.dataset.category === selectedCategory;
                    const matchesType = option.dataset.type === selectedType;
                    option.style.display = (matchesCategory && matchesType) ? 'block' : 'none';
                }

                // Reset selection if current option is hidden
                if (!scholarshipSelect.selectedOptions[0] || scholarshipSelect.selectedOptions[0].style.display === 'none') {
                    scholarshipSelect.value = "";
                }
            }

            // Trigger filter on change
            categorySelect.addEventListener('change', filterScholarships);
            typeSelect.addEventListener('change', filterScholarships);

            // Initial filter on page load
            filterScholarships();
        });
    </script>





</body>

</html>