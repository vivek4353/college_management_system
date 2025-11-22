<?php
$page_title = "Courses Management";
include 'header.php';
include 'sidebar.php';

// Handle search and filters
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$department = isset($_GET['department']) ? $conn->real_escape_string($_GET['department']) : '';

// Build query with filters
$sql = "SELECT * FROM courses WHERE 1=1";

if ($search) {
    $search_escaped = $conn->real_escape_string($search);
    $sql .= " AND (course_code LIKE '%$search_escaped%' OR course_name LIKE '%$search_escaped%')";
}
if ($department) {
    $sql .= " AND department = '$department'";
}

$sql .= " ORDER BY id DESC";

$result = $conn->query($sql);
$courses = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
}
?>

<main class="main-content">
    <div class="page-header">
        <h2>Courses Management</h2>
        <p>Manage course information, curriculum, and academic programs.</p>
    </div>

    <div class="action-bar">
        <div class="action-buttons">
            <a href="course_add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Course
            </a>
        </div>

        <form method="GET" class="search-filter" style="gap: 15px; align-items: center;">
            <input type="text" name="search" placeholder="Search by course code, name..." value="<?php echo htmlspecialchars($search); ?>" class="search-box" style="padding: 10px 15px; border-radius: 5px; border: 1px solid #ddd; width: 300px;">
            <select name="department" class="filter-dropdown" style="padding: 10px 15px; border-radius: 5px; border: 1px solid #ddd;">
                <option value="">All Departments</option>
                <?php
                $departments = ['Science', 'Commerce', 'Arts', 'Computer Science', 'Business Administration', 'Engineering','Pharmacy','Mathematics'];
                foreach ($departments as $dept) {
                    $selected = ($department == $dept) ? 'selected' : '';
                    echo "<option value=\"$dept\" $selected>$dept</option>";
                }
                ?>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>
    </div>

     <!-- Tabs -->
        <div class="tabs">
            <div class="tab active" data-tab="courses">
                Courses
            </div>
            <div class="tab" data-tab="subjects">
                Subject
            </div>
        </div>

        <div class="tab-content active" id="tab-courses">
            <div class="data-table">
                <div class="table-wrapper">
                    <table id="coursesTable">
                        <thead>
                            <tr>
                                <th>Course Code</th>
                                <th>Course Name</th>
                                <th>Department</th>
                                <th>Duration</th>
                                <th>Semesters</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($courses) === 0): ?>
                                <tr><td colspan="7" style="text-align:center;">No courses found.</td></tr>
                            <?php else: ?>
                                <?php foreach ($courses as $course): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($course['course_code']); ?></td>
                                        <td><?php echo htmlspecialchars($course['course_name']); ?></td>
                                        <td><?php echo htmlspecialchars($course['department']); ?></td>
                                        <td><?php echo htmlspecialchars($course['duration_years']); ?> Years</td>
                                        <td><?php echo htmlspecialchars($course['total_semesters']); ?> Semesters</td>
                                        <td>
                                            <span class="status-badge <?php echo strtolower($course['status']); ?>">
                                                <?php echo htmlspecialchars($course['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="course_view.php?id=<?php echo $course['id']; ?>" class="btn btn-sm btn-outline" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="course_edit.php?id=<?php echo $course['id']; ?>" class="btn btn-sm btn-primary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="course_delete.php?id=<?php echo $course['id']; ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this course?');">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-content" id="tab-subjects">
        <div>
            <label for="courseSelect">Select Course:</label>
            <a id="addSubjectBtn" href="subject_add.php" class="btn btn-primary" style="float: right; margin-bottom: 10px; pointer-events: none; opacity: 0.5;">
                <i class="fas fa-plus"></i> Add New Subject
            </a>
            <select id="courseSelect" class="filter-dropdown" style="margin-bottom: 15px; padding: 8px 12px; border-radius: 4px; border: 1px solid #ddd;">
                <option value="">-- Select Course --</option>
                <?php foreach ($courses as $course): ?>
                    <option value="<?php echo $course['id']; ?>"><?php echo htmlspecialchars($course['course_name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
            <div class="data-table">
                <div class="table-wrapper">
                    <table id="subjectsTable">
                        <thead>
                            <tr>
                                <th>Subject Code</th>
                                <th>Subject Name</th>
                                <th>Assigned Course</th>
                                <th>Assigned Faculty</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td colspan="5" style="text-align:center;">Select a course to view subjects.</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
</main>

<style>
    .action-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 15px;
    }
    .action-buttons {
        display: flex;
        gap: 10px;
    }
    .btn {
        padding: 8px 12px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none;
        text-align: center;
    }
    .btn-primary {
        background-color: var(--primary-color);
        color: white;
    }
    .btn-primary:hover {
        background-color: #3a5bd9;
    }
    .btn-success {
        background-color: var(--success-color);
        color: white;
    }
    .btn-success:hover {
        background-color: #218838;
    }
    .btn-outline {
        background-color: transparent;
        border: 1px solid var(--primary-color);
        color: var(--primary-color);
    }
    .btn-outline:hover {
        background-color: var(--primary-color);
        color: white;
    }
    .btn-danger {
        background-color: var(--danger-color);
        color: white;
    }
    .btn-danger:hover {
        background-color: #c82333;
    }
    .btn-sm {
        padding: 6px 10px;
        font-size: 12px;
    }
    .data-table {
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .table-wrapper {
        overflow-x: auto;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }
    th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: var(--dark-color);
    }
    tr:hover {
        background-color: #f8f9fa;
    }
    .status-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 500;
        text-transform: uppercase;
    }
    .status-badge.active {
        background-color: #d4edda;
        color: #155724;
    }
    .status-badge.inactive {
        background-color: #f8d7da;
        color: #721c24;
    }
    .search-filter {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .search-box, .filter-dropdown {
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
    }

    /* Tabs */
        .tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .tab {
            padding: 12px 20px;
            font-weight: 500;
            color: var(--secondary-color);
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
        }
        .tab.active {
            color: var(--primary-color);
            border-bottom: 3px solid var(--primary-color);
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.tab');
    const tabContents = document.querySelectorAll('.tab-content');

    // Function to activate tab and content by name
    function activateTab(tabName) {
        tabs.forEach(t => t.classList.remove('active'));
        tabContents.forEach(tc => tc.classList.remove('active'));

        const tabToActivate = Array.from(tabs).find(t => t.getAttribute('data-tab') === tabName);
        if (tabToActivate) tabToActivate.classList.add('active');

        const contentToActivate = document.getElementById('tab-' + tabName);
        if (contentToActivate) contentToActivate.classList.add('active');
    }

    // Check URL parameters for tab and course_id
    const urlParams = new URLSearchParams(window.location.search);
    const initialTab = urlParams.get('tab') || 'courses';
    const initialCourseId = urlParams.get('course_id') || '';

    activateTab(initialTab);

    const courseSelect = document.getElementById('courseSelect');
    const subjectsTableBody = document.querySelector('#subjectsTable tbody');
    const addSubjectBtn = document.getElementById('addSubjectBtn');

    // Set initial course selection if on subjects tab
    if (initialTab === 'subjects' && initialCourseId) {
        courseSelect.value = initialCourseId;
        loadSubjects(initialCourseId);
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const target = tab.getAttribute('data-tab');
            activateTab(target);
        });
    });

    function loadSubjects(courseId) {
        if (!courseId) {
            subjectsTableBody.innerHTML = '<tr><td colspan="5" style="text-align:center;">Select a course to view subjects.</td></tr>';
            addSubjectBtn.href = 'subject_add.php';
            addSubjectBtn.style.pointerEvents = 'none';
            addSubjectBtn.style.opacity = '0.5';
            return;
        }

        addSubjectBtn.href = 'subject_add.php?course_id=' + courseId;
        addSubjectBtn.style.pointerEvents = 'auto';
        addSubjectBtn.style.opacity = '1';

        console.log('Fetching subjects for course_id:', courseId);
        fetch('get_subjects.php?course_id=' + courseId)
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Received data:', data);
                if (data.status === 'success') {
                    const subjects = data.subjects;
                    if (subjects.length === 0) {
                        subjectsTableBody.innerHTML = '<tr><td colspan="5" style="text-align:center;">No subjects found for this course.</td></tr>';
                    } else {
                        subjectsTableBody.innerHTML = '';
                        subjects.forEach(subject => {
                            const tr = document.createElement('tr');

                            const subjectCodeTd = document.createElement('td');
                            subjectCodeTd.textContent = subject.subject_code || '';
                            tr.appendChild(subjectCodeTd);

                            const subjectNameTd = document.createElement('td');
                            subjectNameTd.textContent = subject.subject_name;
                            tr.appendChild(subjectNameTd);

                            const assignedCourseTd = document.createElement('td');
                            assignedCourseTd.textContent = subject.course_name || '';
                            tr.appendChild(assignedCourseTd);

                            const assignedFacultyTd = document.createElement('td');
                            assignedFacultyTd.textContent = subject.faculty_name || '';
                            tr.appendChild(assignedFacultyTd);

                            const actionsTd = document.createElement('td');

                            const viewLink = document.createElement('a');
                            viewLink.href = 'subject_view.php?id=' + subject.id;
                            viewLink.className = 'btn btn-sm btn-outline';
                            viewLink.title = 'View';
                            viewLink.innerHTML = '<i class="fas fa-eye"></i>';
                            actionsTd.appendChild(viewLink);

                            const editLink = document.createElement('a');
                            editLink.href = 'subject_edit.php?id=' + subject.id;
                            editLink.className = 'btn btn-sm btn-primary';
                            editLink.title = 'Edit';
                            editLink.innerHTML = '<i class="fas fa-edit"></i>';
                            actionsTd.appendChild(editLink);

                            const deleteLink = document.createElement('a');
                            deleteLink.href = 'subject_delete.php?id=' + subject.id;
                            deleteLink.className = 'btn btn-sm btn-danger';
                            deleteLink.title = 'Delete';
                            deleteLink.style.marginLeft = '5px';
                            deleteLink.onclick = function() {
                                return confirm('Are you sure you want to delete this subject?');
                            };
                            deleteLink.innerHTML = '<i class="fas fa-trash"></i>';
                            actionsTd.appendChild(deleteLink);

                            tr.appendChild(actionsTd);

                            subjectsTableBody.appendChild(tr);
                        });
                    }
                } else {
                    subjectsTableBody.innerHTML = '<tr><td colspan="5" style="text-align:center;">Error loading subjects.</td></tr>';
                }
            })
            .catch(error => {
                subjectsTableBody.innerHTML = '<tr><td colspan="5" style="text-align:center;">Error loading subjects.</td></tr>';
                console.error('Error fetching subjects:', error);
            });
    }

    courseSelect.addEventListener('change', function() {
        const courseId = this.value;
        loadSubjects(courseId);
    });
});
</script>

