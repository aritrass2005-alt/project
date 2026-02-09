<?php
session_start();

if (!isset($_SESSION['user_role'])) {
    header('Location: index.php#login');
    exit;
}

$user_email = $_SESSION['user_email'] ?? 'admin@123.com';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard | Developer Collaboration Hub</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <header class="dashboard-header">
    <div>
      <h1>Admin Control Center</h1>
      <p><?php echo htmlspecialchars($user_email); ?> · Role: Admin</p>
    </div>
    <div class="nav-actions">
      <a class="button ghost" href="index.php">Back to SRS</a>
      <a class="button" href="logout.php">Logout</a>
    </div>
  </header>

  <main class="dashboard">
    <div class="grid three">
      <div class="card">
        <span class="badge">Projects</span>
        <h3>12 Active Projects</h3>
        <p>Centralized visibility across product, QA, and infrastructure teams.</p>
      </div>
      <div class="card">
        <span class="badge">Tasks</span>
        <h3>184 Total Tasks</h3>
        <p>48 tasks completed this week with a 92% on-time delivery rate.</p>
      </div>
      <div class="card">
        <span class="badge">Notifications</span>
        <h3>7 Alerts</h3>
        <p>3 deadlines approaching, 2 assignments pending acceptance.</p>
      </div>
    </div>

    <div class="grid two">
      <div class="card">
        <h3>Kanban Snapshot</h3>
        <p>Track workflow movement across teams.</p>
        <div class="grid three">
          <div>
            <p class="badge">To Do</p>
            <h4>38</h4>
          </div>
          <div>
            <p class="badge">In Progress</p>
            <h4>27</h4>
          </div>
          <div>
            <p class="badge">Completed</p>
            <h4>119</h4>
          </div>
        </div>
      </div>
      <div class="card">
        <h3>Upcoming Deadlines</h3>
        <p>Projects needing attention in the next 7 days.</p>
        <ul>
          <li>API Integration - Feb 18</li>
          <li>UX Review - Feb 21</li>
          <li>Release Candidate - Feb 24</li>
        </ul>
      </div>
    </div>

    <table class="table">
      <thead>
        <tr>
          <th>Project</th>
          <th>Manager</th>
          <th>Status</th>
          <th>Completion</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Developer Collaboration Hub</td>
          <td>Priya S.</td>
          <td>In Progress</td>
          <td>78%</td>
        </tr>
        <tr>
          <td>Mobile Companion App</td>
          <td>Jamal R.</td>
          <td>Planning</td>
          <td>34%</td>
        </tr>
        <tr>
          <td>Analytics Revamp</td>
          <td>Alicia M.</td>
          <td>QA Review</td>
          <td>91%</td>
        </tr>
      </tbody>
    </table>
  </main>
</body>
</html>
