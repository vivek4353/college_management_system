<div class="sidebar">
    <div class="sidebar-menu">
        <a href="dashboard.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
        <a href="student.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'student.php' ? 'active' : ''; ?>">
            <i class="fas fa-user-graduate"></i>
            <span>Students</span>
        </a>
        <a href="faculty.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'faculty.php' ? 'active' : ''; ?>">
            <i class="fas fa-chalkboard-teacher"></i>
            <span>Faculty</span>
        </a>
        <a href="courses.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'courses.php' ? 'active' : ''; ?>">
            <i class="fas fa-book"></i>
            <span>Courses</span>
        </a>
        <a href="exam.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'exam.php' ? 'active' : ''; ?>">
            <i class="fas fa-file-alt"></i>
            <span>Exams</span>
        </a>
        <a href="fees.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'fees.php' ? 'active' : ''; ?>">
            <i class="fas fa-money-bill-wave"></i>
            <span>Fees</span>
        </a>
        <a href="library.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'library.php' ? 'active' : ''; ?>">
            <i class="fas fa-book-open"></i>
            <span>Library</span>
        </a>
        <a href="reports.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>">
            <i class="fas fa-chart-bar"></i>
            <span>Reports</span>
        </a>
    </div>
</div>
