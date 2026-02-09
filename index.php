<?php
session_start();
$logged_in = isset($_SESSION['user_role']);
$login_error = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Developer Collaboration Hub</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <header class="site-header">
    <nav class="nav">
      <div class="logo">DevCollab Hub</div>
      <div class="nav-links">
        <a href="#overview">Overview</a>
        <a href="#features">Features</a>
        <a href="#roles">User Classes</a>
        <a href="#requirements">Requirements</a>
        <a href="#future">Future</a>
      </div>
      <div class="nav-actions">
        <?php if ($logged_in): ?>
          <a class="button ghost" href="dashboard.php">Dashboard</a>
          <a class="button" href="logout.php">Logout</a>
        <?php else: ?>
          <a class="button" href="#login">Admin Login</a>
        <?php endif; ?>
      </div>
    </nav>
    <div class="hero">
      <div class="hero-text">
        <p class="eyebrow">Software Requirement Specification</p>
        <h1>Developer Collaboration Hub</h1>
        <p class="subtitle">
          A web-based platform for planning projects, assigning tasks, tracking progress, and
          collaborating with clarity.
        </p>
        <div class="hero-actions">
          <a class="button" href="#login">Get Started</a>
          <a class="button ghost" href="#features">Explore Features</a>
        </div>
      </div>
      <div class="hero-panel">
        <div class="metric">
          <span class="metric-label">Project Visibility</span>
          <div class="metric-bar">
            <span class="metric-fill" data-progress="86"></span>
          </div>
          <span class="metric-value">86%</span>
        </div>
        <div class="metric">
          <span class="metric-label">Tasks Completed</span>
          <div class="metric-bar">
            <span class="metric-fill" data-progress="72"></span>
          </div>
          <span class="metric-value">72%</span>
        </div>
        <div class="metric">
          <span class="metric-label">Active Contributors</span>
          <div class="metric-bar">
            <span class="metric-fill" data-progress="64"></span>
          </div>
          <span class="metric-value">64%</span>
        </div>
      </div>
    </div>
  </header>

  <main>
    <section id="overview" class="section">
      <div class="section-title">
        <h2>Purpose &amp; Scope</h2>
        <p>Build an environment that streamlines collaboration with transparent workflows.</p>
      </div>
      <div class="grid two">
        <div class="card">
          <h3>Purpose</h3>
          <p>
            Deliver a unified workspace where teams can manage projects, assign work, and stay
            aligned through comments and progress analytics.
          </p>
        </div>
        <div class="card">
          <h3>Scope</h3>
          <ul>
            <li>Create and manage projects.</li>
            <li>Assign tasks and monitor deadlines.</li>
            <li>Track progress using Kanban and analytics.</li>
            <li>Collaborate with comments and notifications.</li>
          </ul>
        </div>
      </div>
    </section>

    <section id="features" class="section alt">
      <div class="section-title">
        <h2>Functional Requirements</h2>
        <p>Everything the platform delivers for productive developer teams.</p>
      </div>
      <div class="grid three">
        <div class="card">
          <h3>User Authentication</h3>
          <p>Secure registration, role-based access, encrypted passwords, and session control.</p>
        </div>
        <div class="card">
          <h3>Project &amp; Task Management</h3>
          <p>Create projects, assign tasks, set priorities, and track statuses.</p>
        </div>
        <div class="card">
          <h3>Kanban Workflow</h3>
          <p>Move tasks between To Do, In Progress, and Completed columns.</p>
        </div>
        <div class="card">
          <h3>Comments &amp; Collaboration</h3>
          <p>Discuss tasks, track updates, and maintain history.</p>
        </div>
        <div class="card">
          <h3>Notifications</h3>
          <p>Alerts for assignments, upcoming deadlines, and overdue tasks.</p>
        </div>
        <div class="card">
          <h3>Analytics Dashboard</h3>
          <p>Visualize completion rates, workload balance, and contributions.</p>
        </div>
      </div>
    </section>

    <section id="roles" class="section">
      <div class="section-title">
        <h2>User Classes</h2>
        <p>Defined roles ensure each collaborator has the right visibility and control.</p>
      </div>
      <div class="grid three">
        <div class="card">
          <h3>Admin</h3>
          <ul>
            <li>Manage users and permissions.</li>
            <li>Oversee every project.</li>
            <li>Maintain full system control.</li>
          </ul>
        </div>
        <div class="card">
          <h3>Project Manager</h3>
          <ul>
            <li>Create projects and assign work.</li>
            <li>Set deadlines and priorities.</li>
            <li>Monitor task progress.</li>
          </ul>
        </div>
        <div class="card">
          <h3>Team Member</h3>
          <ul>
            <li>View assigned tasks.</li>
            <li>Update task status.</li>
            <li>Add collaboration comments.</li>
          </ul>
        </div>
      </div>
    </section>

    <section id="requirements" class="section alt">
      <div class="section-title">
        <h2>Non-Functional Requirements</h2>
        <p>Performance, security, usability, and scalability baked into the design.</p>
      </div>
      <div class="grid two">
        <div class="card">
          <h3>Performance &amp; Reliability</h3>
          <ul>
            <li>Fast page loads (2–3 seconds).</li>
            <li>Supports multiple concurrent users.</li>
            <li>Daily database backup recommended.</li>
          </ul>
        </div>
        <div class="card">
          <h3>Security &amp; Usability</h3>
          <ul>
            <li>Password hashing and session management.</li>
            <li>Input validation and SQL injection prevention.</li>
            <li>Responsive, intuitive interface.</li>
          </ul>
        </div>
      </div>
      <div class="requirements-footer">
        <div>
          <h4>System Requirements</h4>
          <p>Apache, MySQL, PHP 7+, and modern browsers on Windows, macOS, or Linux.</p>
        </div>
        <div>
          <h4>Constraints</h4>
          <p>Web-only deployment with internet access and database availability.</p>
        </div>
      </div>
    </section>

    <section id="future" class="section">
      <div class="section-title">
        <h2>Future Enhancements</h2>
        <p>High-impact upgrades interviewers love to see.</p>
      </div>
      <div class="grid three">
        <div class="card">
          <h3>Real-time Notifications</h3>
          <p>WebSocket-driven alerts for instant task updates.</p>
        </div>
        <div class="card">
          <h3>Mobile Companion App</h3>
          <p>On-the-go access to tasks, comments, and dashboards.</p>
        </div>
        <div class="card">
          <h3>AI-based Task Prediction</h3>
          <p>Predict bottlenecks and recommend workload balancing.</p>
        </div>
        <div class="card">
          <h3>Time Tracking</h3>
          <p>Measure effort, velocity, and sprint reporting.</p>
        </div>
        <div class="card">
          <h3>GitHub Integration</h3>
          <p>Link pull requests, commits, and automated status updates.</p>
        </div>
      </div>
    </section>

    <section id="login" class="section alt">
      <div class="section-title">
        <h2>Admin Access</h2>
        <p>Use the default admin credentials to preview the dashboard.</p>
      </div>
      <div class="login-card">
        <form method="POST" action="login.php" class="form">
          <label>
            Email
            <input type="email" name="email" value="admin@123.com" required />
          </label>
          <label>
            Password
            <input type="password" name="password" value="admin123" required />
          </label>
          <button type="submit" class="button">Sign In</button>
          <?php if ($login_error): ?>
            <p class="helper error"><?php echo htmlspecialchars($login_error); ?></p>
          <?php endif; ?>
          <p class="helper">
            Demo credentials are prefilled. Update the database and password hashing in production.
          </p>
        </form>
      </div>
    </section>
  </main>

  <footer class="footer">
    <p>Developer Collaboration Hub • Built with HTML, CSS, JavaScript, PHP, and MySQL.</p>
  </footer>

  <script src="script.js"></script>
</body>
</html>
