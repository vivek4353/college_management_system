<?php
$page_title = "Notifications";
include 'header.php';
include 'sidebar.php';

// Get notifications data
$notifications = [];

// Fee payment reminders (due in next 7 days)
$fee_reminders = $conn->query("
    SELECT f.id, f.fee_type, f.amount, f.due_date, s.first_name, s.last_name, s.student_id
    FROM fees f
    JOIN students s ON f.student_id = s.id
    WHERE f.status = 'Pending'
    AND f.due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
    ORDER BY f.due_date
");

while ($row = $fee_reminders->fetch_assoc()) {
    $notifications[] = [
        'type' => 'fee_reminder',
        'title' => 'Fee Payment Due Soon',
        'message' => "Fee payment of ₹{$row['amount']} for {$row['fee_type']} is due on " . date('M d, Y', strtotime($row['due_date'])),
        'student' => $row['first_name'] . ' ' . $row['last_name'] . ' (' . $row['student_id'] . ')',
        'date' => $row['due_date'],
        'priority' => 'high',
        'action_url' => "fees_view.php?id={$row['id']}"
    ];
}

// Overdue fees
$overdue_fees = $conn->query("
    SELECT f.id, f.fee_type, f.amount, f.due_date, s.first_name, s.last_name, s.student_id
    FROM fees f
    JOIN students s ON f.student_id = s.id
    WHERE f.status = 'Pending'
    AND f.due_date < CURDATE()
    ORDER BY f.due_date
");

while ($row = $overdue_fees->fetch_assoc()) {
    $days_overdue = floor((strtotime(date('Y-m-d')) - strtotime($row['due_date'])) / (60*60*24));
    $notifications[] = [
        'type' => 'overdue_fee',
        'title' => 'Overdue Fee Payment',
        'message' => "Fee payment of ₹{$row['amount']} for {$row['fee_type']} was due on " . date('M d, Y', strtotime($row['due_date'])) . " ({$days_overdue} days overdue)",
        'student' => $row['first_name'] . ' ' . $row['last_name'] . ' (' . $row['student_id'] . ')',
        'date' => $row['due_date'],
        'priority' => 'urgent',
        'action_url' => "fees_view.php?id={$row['id']}"
    ];
}

// Upcoming exams (next 3 days)
$upcoming_exams = $conn->query("
    SELECT id, exam_name, exam_date, exam_time, course
    FROM examinations
    WHERE exam_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 3 DAY)
    ORDER BY exam_date, exam_time
");

while ($row = $upcoming_exams->fetch_assoc()) {
    $exam_date = date('M d, Y', strtotime($row['exam_date']));
    $exam_time = date('H:i', strtotime($row['exam_time']));
    $notifications[] = [
        'type' => 'exam_reminder',
        'title' => 'Upcoming Examination',
        'message' => "Exam '{$row['exam_name']}' for {$row['course']} is scheduled on {$exam_date} at {$exam_time}",
        'student' => 'All Students',
        'date' => $row['exam_date'],
        'priority' => 'medium',
        'action_url' => "exam_view.php?id={$row['id']}"
    ];
}

// Low library stock (less than 20% available)
$low_stock_books = $conn->query("
    SELECT id, book_title, author, available_copies, total_copies
    FROM library_books
    WHERE available_copies > 0
    AND (available_copies * 100 / total_copies) < 20
    ORDER BY (available_copies * 100 / total_copies)
");

while ($row = $low_stock_books->fetch_assoc()) {
    $percentage = round(($row['available_copies'] / $row['total_copies']) * 100);
    $notifications[] = [
        'type' => 'low_stock',
        'title' => 'Low Library Stock',
        'message' => "Book '{$row['book_title']}' by {$row['author']} has only {$row['available_copies']} copies available ({$percentage}% of total)",
        'student' => 'Library Management',
        'date' => date('Y-m-d'),
        'priority' => 'medium',
        'action_url' => "library_view.php?id={$row['id']}"
    ];
}

// Sort notifications by priority and date
usort($notifications, function($a, $b) {
    $priority_order = ['urgent' => 3, 'high' => 2, 'medium' => 1, 'low' => 0];
    $priority_diff = $priority_order[$b['priority']] - $priority_order[$a['priority']];
    if ($priority_diff != 0) return $priority_diff;
    return strtotime($a['date']) - strtotime($b['date']);
});

// Get notification counts
$notification_counts = [
    'total' => count($notifications),
    'urgent' => count(array_filter($notifications, fn($n) => $n['priority'] == 'urgent')),
    'high' => count(array_filter($notifications, fn($n) => $n['priority'] == 'high')),
    'medium' => count(array_filter($notifications, fn($n) => $n['priority'] == 'medium')),
    'low' => count(array_filter($notifications, fn($n) => $n['priority'] == 'low'))
];
?>

<main class="main-content">
    <div class="page-header">
        <div class="header-content">
            <div>
                <h2>Notifications</h2>
                <p>Stay updated with important alerts and reminders</p>
            </div>
            <div class="header-actions">
                <button class="btn btn-outline" onclick="markAllAsRead()">
                    <i class="fas fa-check-double"></i> Mark All Read
                </button>
                <button class="btn btn-primary" onclick="refreshNotifications()">
                    <i class="fas fa-sync"></i> Refresh
                </button>
            </div>
        </div>
    </div>

    <!-- Notification Stats -->
    <div class="notification-stats">
        <div class="stat-card">
            <div class="stat-icon total">
                <i class="fas fa-bell"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $notification_counts['total']; ?></h3>
                <p>Total Notifications</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon urgent">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $notification_counts['urgent']; ?></h3>
                <p>Urgent</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon high">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $notification_counts['high']; ?></h3>
                <p>High Priority</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon medium">
                <i class="fas fa-info-circle"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $notification_counts['medium']; ?></h3>
                <p>Medium Priority</p>
            </div>
        </div>
    </div>

    <!-- Notification Filters -->
    <div class="notification-filters">
        <div class="filter-tabs">
            <button class="filter-tab active" onclick="filterNotifications('all')">
                <i class="fas fa-list"></i> All (<?php echo $notification_counts['total']; ?>)
            </button>
            <button class="filter-tab" onclick="filterNotifications('urgent')">
                <i class="fas fa-exclamation-triangle"></i> Urgent (<?php echo $notification_counts['urgent']; ?>)
            </button>
            <button class="filter-tab" onclick="filterNotifications('high')">
                <i class="fas fa-exclamation-circle"></i> High (<?php echo $notification_counts['high']; ?>)
            </button>
            <button class="filter-tab" onclick="filterNotifications('medium')">
                <i class="fas fa-info-circle"></i> Medium (<?php echo $notification_counts['medium']; ?>)
            </button>
        </div>
    </div>

    <!-- Notifications List -->
    <div class="notifications-container">
        <?php if (empty($notifications)): ?>
            <div class="no-notifications">
                <div class="no-notifications-icon">
                    <i class="fas fa-bell-slash"></i>
                </div>
                <h3>No Notifications</h3>
                <p>All caught up! There are no pending notifications at the moment.</p>
            </div>
        <?php else: ?>
            <div class="notifications-list">
                <?php foreach ($notifications as $notification): ?>
                    <div class="notification-item <?php echo $notification['priority']; ?>" data-priority="<?php echo $notification['priority']; ?>">
                        <div class="notification-icon">
                            <?php
                            $icon_class = 'fas fa-bell';
                            if ($notification['type'] == 'fee_reminder') $icon_class = 'fas fa-money-bill-wave';
                            elseif ($notification['type'] == 'overdue_fee') $icon_class = 'fas fa-exclamation-triangle';
                            elseif ($notification['type'] == 'exam_reminder') $icon_class = 'fas fa-calendar-alt';
                            elseif ($notification['type'] == 'low_stock') $icon_class = 'fas fa-book';
                            ?>
                            <i class="<?php echo $icon_class; ?>"></i>
                        </div>
                        <div class="notification-content">
                            <div class="notification-header">
                                <h4><?php echo htmlspecialchars($notification['title']); ?></h4>
                                <span class="notification-priority <?php echo $notification['priority']; ?>">
                                    <?php echo ucfirst($notification['priority']); ?>
                                </span>
                            </div>
                            <p class="notification-message"><?php echo htmlspecialchars($notification['message']); ?></p>
                            <div class="notification-meta">
                                <span class="notification-student">
                                    <i class="fas fa-user"></i> <?php echo htmlspecialchars($notification['student']); ?>
                                </span>
                                <span class="notification-date">
                                    <i class="fas fa-calendar"></i>
                                    <?php echo date('M d, Y', strtotime($notification['date'])); ?>
                                </span>
                            </div>
                        </div>
                        <div class="notification-actions">
                            <a href="<?php echo $notification['action_url']; ?>" class="btn-action">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <button class="btn-action dismiss" onclick="dismissNotification(this)">
                                <i class="fas fa-times"></i> Dismiss
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
function filterNotifications(priority) {
    const items = document.querySelectorAll('.notification-item');
    const tabs = document.querySelectorAll('.filter-tab');

    // Update active tab
    tabs.forEach(tab => tab.classList.remove('active'));
    event.target.classList.add('active');

    // Filter notifications
    items.forEach(item => {
        if (priority === 'all' || item.dataset.priority === priority) {
            item.style.display = 'flex';
        } else {
            item.style.display = 'none';
        }
    });
}

function markAllAsRead() {
    if (confirm('Are you sure you want to mark all notifications as read?')) {
        // In a real application, this would make an AJAX call to update the database
        alert('All notifications marked as read!');
        location.reload();
    }
}

function refreshNotifications() {
    location.reload();
}

function dismissNotification(button) {
    const notificationItem = button.closest('.notification-item');
    notificationItem.style.opacity = '0';
    setTimeout(() => {
        notificationItem.remove();
        updateNotificationCounts();
    }, 300);
}

function updateNotificationCounts() {
    const items = document.querySelectorAll('.notification-item');
    const urgent = document.querySelectorAll('.notification-item[data-priority="urgent"]');
    const high = document.querySelectorAll('.notification-item[data-priority="high"]');
    const medium = document.querySelectorAll('.notification-item[data-priority="medium"]');

    // Update counts in tabs (this would be more sophisticated in a real app)
    console.log('Notifications updated');
}
</script>

<style>
.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.header-actions {
    display: flex;
    gap: 10px;
}

.notification-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    gap: 15px;
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
}

.stat-icon.total {
    background: linear-gradient(135deg, #4a6bdf, #6c8ce6);
}

.stat-icon.urgent {
    background: linear-gradient(135deg, #dc3545, #e85d75);
}

.stat-icon.high {
    background: linear-gradient(135deg, #fd7e14, #ff922b);
}

.stat-icon.medium {
    background: linear-gradient(135deg, #20c997, #51cf66);
}

.stat-content h3 {
    font-size: 24px;
    font-weight: 700;
    color: #2c3e50;
    margin: 0 0 5px 0;
}

.stat-content p {
    color: #7f8c8d;
    margin: 0;
    font-weight: 500;
}

.notification-filters {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    margin-bottom: 25px;
}

.filter-tabs {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.filter-tab {
    padding: 10px 20px;
    border: 1px solid #e9ecef;
    background: #f8f9fa;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}

.filter-tab:hover,
.filter-tab.active {
    background: #4a6bdf;
    color: white;
    border-color: #4a6bdf;
}

.notifications-container {
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    overflow: hidden;
}

.no-notifications {
    text-align: center;
    padding: 60px 20px;
}

.no-notifications-icon {
    font-size: 64px;
    color: #dee2e6;
    margin-bottom: 20px;
}

.no-notifications h3 {
    color: #6c757d;
    margin: 0 0 10px 0;
}

.no-notifications p {
    color: #adb5bd;
    margin: 0;
}

.notifications-list {
    max-height: 600px;
    overflow-y: auto;
}

.notification-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
    border-bottom: 1px solid #f1f2f6;
    transition: all 0.3s ease;
}

.notification-item:hover {
    background-color: #f8f9fa;
}

.notification-item:last-child {
    border-bottom: none;
}

.notification-item.urgent {
    border-left: 4px solid #dc3545;
}

.notification-item.high {
    border-left: 4px solid #fd7e14;
}

.notification-item.medium {
    border-left: 4px solid #20c997;
}

.notification-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #4a6bdf;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
    flex-shrink: 0;
}

.notification-content {
    flex: 1;
    min-width: 0;
}

.notification-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
    flex-wrap: wrap;
    gap: 10px;
}

.notification-header h4 {
    margin: 0;
    color: #2c3e50;
    font-size: 16px;
}

.notification-priority {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: 600;
    text-transform: uppercase;
}

.notification-priority.urgent {
    background: #f8d7da;
    color: #721c24;
}

.notification-priority.high {
    background: #fff3cd;
    color: #856404;
}

.notification-priority.medium {
    background: #d1ecf1;
    color: #0c5460;
}

.notification-message {
    color: #495057;
    margin: 0 0 10px 0;
    line-height: 1.5;
}

.notification-meta {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.notification-student,
.notification-date {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    color: #6c757d;
}

.notification-actions {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.btn-action {
    padding: 8px 12px;
    border: 1px solid #4a6bdf;
    background: transparent;
    color: #4a6bdf;
    border-radius: 6px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 500;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 5px;
    transition: all 0.3s ease;
}

.btn-action:hover {
    background: #4a6bdf;
    color: white;
}

.btn-action.dismiss:hover {
    background: #dc3545;
    border-color: #dc3545;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.btn-primary {
    background: #4a6bdf;
    color: white;
}

.btn-primary:hover {
    background: #3a5bd9;
    transform: translateY(-1px);
}

.btn-outline {
    background: transparent;
    border: 1px solid #4a6bdf;
    color: #4a6bdf;
}

.btn-outline:hover {
    background: #4a6bdf;
    color: white;
}

@media (max-width: 768px) {
    .notification-stats {
        grid-template-columns: repeat(2, 1fr);
    }

    .filter-tabs {
        justify-content: center;
    }

    .notification-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

    .notification-actions {
        flex-direction: row;
        width: 100%;
        justify-content: flex-end;
    }
}
</style>

