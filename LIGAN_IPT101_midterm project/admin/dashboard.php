<?php
session_start();
include '../includes/db.php';
$messages = include '../languages/en.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Fetch messages
$sql = "SELECT * FROM email ORDER BY sent_at DESC";
$result = $conn->query($sql);

// Delete message
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM email WHERE id = $delete_id");
    echo "<script>alert('Message deleted successfully!'); window.location='dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | Message Center</title>

  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    /* ---------- GLOBAL STYLES ---------- */
    :root {
      --primary: #4361ee;
      --primary-dark: #3a56d4;
      --secondary: #7209b7;
      --accent: #f72585;
      --light: #f8f9fa;
      --dark: #212529;
      --gray: #6c757d;
      --light-gray: #e9ecef;
      --success: #4cc9f0;
      --danger: #f94144;
      --warning: #f8961e;
      --border-radius: 12px;
      --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      --transition: all 0.3s ease;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
      display: flex;
      min-height: 100vh;
      color: var(--dark);
      line-height: 1.6;
    }

    /* ---------- SIDEBAR ---------- */
    .sidebar {
      width: 280px;
      background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
      color: white;
      padding: 25px 20px;
      position: fixed;
      top: 0;
      left: 0;
      bottom: 0;
      transition: transform 0.3s ease-in-out;
      z-index: 100;
      box-shadow: var(--shadow);
      display: flex;
      flex-direction: column;
    }

    .sidebar-header {
      display: flex;
      align-items: center;
      margin-bottom: 40px;
      padding-bottom: 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar-header h2 {
      font-size: 1.5rem;
      font-weight: 700;
      margin-left: 10px;
    }

    .logo {
      width: 40px;
      height: 40px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .logo i {
      font-size: 1.2rem;
    }

    .sidebar-nav {
      flex: 1;
    }

    .sidebar a {
      display: flex;
      align-items: center;
      text-decoration: none;
      color: rgba(255, 255, 255, 0.85);
      padding: 14px 16px;
      margin-bottom: 8px;
      border-radius: var(--border-radius);
      transition: var(--transition);
      font-size: 1rem;
      font-weight: 500;
    }

    .sidebar a i {
      margin-right: 12px;
      font-size: 1.1rem;
      width: 20px;
      text-align: center;
    }

    .sidebar a:hover, .sidebar a.active {
      background: rgba(255, 255, 255, 0.15);
      color: white;
      transform: translateX(5px);
    }

    .sidebar-footer {
      margin-top: auto;
      padding-top: 20px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar.hidden {
      transform: translateX(-100%);
    }

    /* ---------- MAIN CONTENT ---------- */
    .main-content {
      flex: 1;
      padding: 30px;
      margin-left: 280px;
      transition: margin-left 0.3s ease-in-out;
      width: 100%;
    }

    .sidebar.hidden + .main-content {
      margin-left: 0;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }

    .header h1 {
      font-size: 2.2rem;
      font-weight: 700;
      color: var(--dark);
      position: relative;
    }

    .header h1:after {
      content: '';
      position: absolute;
      bottom: -8px;
      left: 0;
      width: 60px;
      height: 4px;
      background: var(--primary);
      border-radius: 2px;
    }

    .user-info {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .user-avatar {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      background: var(--primary);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: 600;
    }

    /* ---------- STATS CARDS ---------- */
    .stats-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .stat-card {
      background: white;
      border-radius: var(--border-radius);
      padding: 25px;
      box-shadow: var(--shadow);
      display: flex;
      align-items: center;
      transition: var(--transition);
    }

    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .stat-icon {
      width: 60px;
      height: 60px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 15px;
      font-size: 1.5rem;
    }

    .stat-1 .stat-icon {
      background: rgba(67, 97, 238, 0.15);
      color: var(--primary);
    }

    .stat-2 .stat-icon {
      background: rgba(114, 9, 183, 0.15);
      color: var(--secondary);
    }

    .stat-3 .stat-icon {
      background: rgba(247, 37, 133, 0.15);
      color: var(--accent);
    }

    .stat-info h3 {
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 5px;
    }

    .stat-info p {
      color: var(--gray);
      font-size: 0.9rem;
    }

    /* ---------- TABLE ---------- */
    .table-container {
      background: white;
      border-radius: var(--border-radius);
      padding: 25px;
      box-shadow: var(--shadow);
      overflow: hidden;
    }

    .table-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .table-header h2 {
      font-size: 1.4rem;
      font-weight: 600;
    }

    .search-box {
      position: relative;
      width: 250px;
    }

    .search-box input {
      width: 100%;
      padding: 10px 15px 10px 40px;
      border: 1px solid var(--light-gray);
      border-radius: 8px;
      font-size: 0.9rem;
      transition: var(--transition);
    }

    .search-box input:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
    }

    .search-box i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 650px;
    }

    table thead {
      background: var(--light);
    }

    table th {
      padding: 15px 12px;
      text-align: left;
      font-weight: 600;
      color: var(--dark);
      border-bottom: 2px solid var(--light-gray);
      font-size: 0.9rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    table td {
      padding: 15px 12px;
      border-bottom: 1px solid var(--light-gray);
      font-size: 0.95rem;
    }

    table tr:last-child td {
      border-bottom: none;
    }

    table tr {
      transition: var(--transition);
    }

    table tr:hover {
      background: rgba(67, 97, 238, 0.03);
    }

    /* ---------- ACTION BUTTONS ---------- */
    .actions {
      display: flex;
      gap: 8px;
      justify-content: center;
    }

    .action-btn {
      border: none;
      cursor: pointer;
      padding: 8px 12px;
      font-size: 14px;
      border-radius: 8px;
      transition: var(--transition);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .view-btn {
      background: rgba(67, 97, 238, 0.1);
      color: var(--primary);
    }

    .view-btn:hover {
      background: var(--primary);
      color: white;
      transform: scale(1.05);
    }

    .delete-btn {
      background: rgba(249, 65, 68, 0.1);
      color: var(--danger);
    }

    .delete-btn:hover {
      background: var(--danger);
      color: white;
      transform: scale(1.05);
    }

    /* ---------- HAMBURGER BUTTON ---------- */
    .hamburger {
      display: none;
      position: fixed;
      top: 20px;
      left: 20px;
      background: var(--primary);
      color: white;
      border: none;
      padding: 10px 12px;
      font-size: 18px;
      cursor: pointer;
      border-radius: 8px;
      z-index: 101;
      box-shadow: var(--shadow);
      transition: var(--transition);
    }

    .hamburger:hover {
      background: var(--primary-dark);
    }

    /* ---------- MODAL ---------- */
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      z-index: 1000;
      align-items: center;
      justify-content: center;
    }

    .modal-content {
      background: white;
      border-radius: var(--border-radius);
      width: 90%;
      max-width: 600px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      overflow: hidden;
      animation: modalFadeIn 0.3s ease;
    }

    @keyframes modalFadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .modal-header {
      padding: 20px 25px;
      background: var(--primary);
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .modal-header h3 {
      font-size: 1.3rem;
      font-weight: 600;
    }

    .close-btn {
      background: none;
      border: none;
      color: white;
      font-size: 1.5rem;
      cursor: pointer;
      transition: var(--transition);
    }

    .close-btn:hover {
      transform: scale(1.1);
    }

    .modal-body {
      padding: 25px;
    }

    .message-detail {
      margin-bottom: 15px;
    }

    .message-detail label {
      font-weight: 600;
      color: var(--gray);
      display: block;
      margin-bottom: 5px;
      font-size: 0.9rem;
    }

    .message-detail p {
      padding: 10px 15px;
      background: var(--light);
      border-radius: 8px;
      margin-bottom: 0;
    }

    .message-body {
      min-height: 120px;
    }

    /* ---------- RESPONSIVE DESIGN ---------- */
    @media (max-width: 1024px) {
      .sidebar {
        width: 240px;
      }
      
      .main-content {
        margin-left: 240px;
      }
    }

    @media (max-width: 768px) {
      .hamburger {
        display: block;
      }

      .sidebar {
        transform: translateX(-100%);
      }
      
      .sidebar.active {
        transform: translateX(0);
      }

      .main-content {
        margin-left: 0;
        padding: 20px 15px;
      }

      .header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
      }

      .user-info {
        align-self: flex-end;
      }

      .stats-container {
        grid-template-columns: 1fr;
      }

      .table-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
      }

      .search-box {
        width: 100%;
      }
    }

    @media (max-width: 480px) {
      .header h1 {
        font-size: 1.8rem;
      }

      .stat-card {
        padding: 20px;
      }

      .stat-icon {
        width: 50px;
        height: 50px;
        font-size: 1.3rem;
      }

      table th, table td {
        font-size: 0.85rem;
        padding: 12px 8px;
      }

      .action-btn {
        padding: 6px 10px;
        font-size: 13px;
      }
    }
  </style>
</head>
<body>
  <!-- Hamburger Button -->
  <button class="hamburger" onclick="toggleSidebar()">☰</button>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <div class="logo">
        <i class="fa-solid fa-message"></i>
      </div>
      <h2>Message Center</h2>
    </div>
    
    <div class="sidebar-nav">
      <a href="dashboard.php" class="active"><i class="fa-solid fa-envelope"></i> Emails</a>
    </div>
    
    <div class="sidebar-footer">
      <a href="../index.php"><i class="fa-solid fa-house"></i> Back to Website</a>
      <a href="../admin/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <div class="header">
      <h1>Message Dashboard</h1>
      <div class="user-info">
        <div class="user-avatar">A</div>
        <span>Admin User</span>
      </div>
    </div>

    <!-- Stats Cards -->
    <div class="stats-container">
      <div class="stat-card stat-1">
        <div class="stat-icon">
          <i class="fa-solid fa-envelope-open-text"></i>
        </div>
        <div class="stat-info">
          <h3><?php echo $result->num_rows; ?></h3>
          <p>Total Messages</p>
        </div>
      </div>
      <div class="stat-card stat-2">
        <div class="stat-icon">
          <i class="fa-solid fa-clock"></i>
        </div>
        <div class="stat-info">
          <h3>24</h3>
          <p>Last 24 Hours</p>
        </div>
      </div>
      <div class="stat-card stat-3">
        <div class="stat-icon">
          <i class="fa-solid fa-reply"></i>
        </div>
        <div class="stat-info">
          <h3>18</h3>
          <p>Replied</p>
        </div>
      </div>
    </div>

    <!-- Messages Table -->
    <div class="table-container">
      <div class="table-header">
        <h2>Recent Messages</h2>
        <div class="search-box">
          <i class="fa-solid fa-search"></i>
          <input type="text" placeholder="Search messages...">
        </div>
      </div>
      
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Date Submitted</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['recipient_email']); ?></td>
              <td><?= htmlspecialchars($row['subject']); ?></td>
              <td><?= htmlspecialchars(substr($row['messages'], 0, 30)); ?>...</td>
              <td><?= htmlspecialchars($row['created_at']); ?></td>
              <td class="actions">
                <!-- View Button -->
                <button class="action-btn view-btn"
                  onclick="viewMessage(
                    '<?= htmlspecialchars($row['recipient_email']); ?>',
                    '<?= htmlspecialchars($row['subject']); ?>',
                    `<?= htmlspecialchars($row['messages']); ?>`,
                    '<?= htmlspecialchars($row['created_at']); ?>'
                  )">
                  <i class="fa-solid fa-eye"></i>
                </button>

                <!-- Delete Button -->
                <a class="action-btn delete-btn" 
                  href="../delete_message.php?id=<?= $row['id']; ?>"
                  onclick="return confirm('Are you sure you want to delete this message?');">
                  <i class="fa-solid fa-trash"></i>
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Message Detail Modal -->
  <div class="modal" id="messageModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Message Details</h3>
        <button class="close-btn" onclick="closeModal()">&times;</button>
      </div>
      <div class="modal-body">
        <div class="message-detail">
          <label>From:</label>
          <p id="modal-name"></p>
        </div>
        <div class="message-detail">
          <label>Subject:</label>
          <p id="modal-subject"></p>
        </div>
        <div class="message-detail">
          <label>Date:</label>
          <p id="modal-date"></p>
        </div>
        <div class="message-detail">
          <label>Message:</label>
          <p id="modal-message" class="message-body"></p>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Toggle sidebar for mobile
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('active');
    }

    // View message in modal
    function viewMessage(name, subject, message, date) {
      document.getElementById('modal-name').textContent = name;
      document.getElementById('modal-subject').textContent = subject;
      document.getElementById('modal-message').textContent = message;
      document.getElementById('modal-date').textContent = date;
      document.getElementById('messageModal').style.display = 'flex';
    }

    // Close modal
    function closeModal() {
      document.getElementById('messageModal').style.display = 'none';
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
      const modal = document.getElementById('messageModal');
      if (event.target === modal) {
        closeModal();
      }
    }

    // Search functionality
    document.querySelector('.search-box input').addEventListener('input', function(e) {
      const searchTerm = e.target.value.toLowerCase();
      const rows = document.querySelectorAll('tbody tr');
      
      rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
      });
    });
  </script>
</body>
</html>