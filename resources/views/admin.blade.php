<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>RadioWeb Dashboard</title>

  <style>
    body {
      margin: 0;
      font-family: "Segoe UI", Tahoma, Arial, sans-serif;
      background: #f5f5f5;
      color: #2b2b2b;
    }

    .layout {
      display: flex;
      min-height: 100vh;
    }

    /* Sidebar */
    .sidebar {
      position: fixed;
      left: 0;
      top: 0;
      width: 220px;
      height: 100%;
      background: #ffffff;
      padding: 20px;
      border-right: 1px solid #ddd;
      display: flex;
      flex-direction: column;
    }



    .brand {
      font-size: 22px;
      font-weight: 600;
      margin-bottom: 30px;
    }

    .menu {
      flex:1;
    }

    .menu-item {
      display: block;
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 8px;
      color: #333;
      cursor: pointer;
      text-decoration: none;
    }

    .menu-item:hover {
      background: #e6e6e6;
    }

    .menu-item.active {
      background: #4a8cff;
      color: white;
    }

    .account {
      margin-top: auto;
      padding-top: 20px;
      border-top: 1px solid #eee;
    }

    .account-name {
      font-weight: 600;
    }

/* Main content */
.main {
  flex: 1;
  padding: 25px 35px;
  margin-left: 250px;
}

    h1 {
      margin-top: 0;
      margin-bottom: 25px;
    }

    /* Notification cards */
    .notification {
      display: flex;
      gap: 15px;
      margin-bottom: 20px;
    }

    .notif-card {
      flex: 1;
      background: #ffffff;
      padding: 20px;
      border-radius: 12px;
      border: 1px solid #ddd;
    }

    .notif-card .label {
      font-size: 14px;
      margin-bottom: 8px;
    }

    .notif-card .value {
      font-size: 26px;
      font-weight: bold;
    }

    /* Tasks */
    .tasks {
      background: #ffffff;
      padding: 18px;
      border-radius: 12px;
      border: 1px solid #ddd;
      margin-bottom: 25px;
    }

    .task {
      padding: 8px 0;
      border-bottom: 1px solid #eee;
    }

    .task:last-child {
      border-bottom: none;
    }

    /* Stats */
    .stats {
      display: flex;
      gap: 15px;
      margin-bottom: 25px;
    }

    .stat-box {
      flex: 1;
      background: #ffffff;
      padding: 20px;
      border-radius: 12px;
      text-align: center;
      border: 1px solid #ddd;
    }

    .stat-box .value {
      font-size: 28px;
      font-weight: bold;
    }

    .stat-box .label {
      font-size: 14px;
      margin-top: 5px;
    }

    /* Chart placeholder */
    .chart {
      background: #ffffff;
      padding: 20px;
      border-radius: 12px;
      border: 1px solid #ddd;
      margin-bottom: 25px;
    }

    .chart-box {
      height: 260px;
      background: #f1f1f1;
      border-radius: 8px;
      margin-top: 10px;
    }

    /* Bottom layout */
    .bottom-section {
      display: flex;
      gap: 20px;
    }

    /* Calendar */
    .calendar {
      flex: 1;
      background: #ffffff;
      padding: 20px;
      border-radius: 12px;
      border: 1px solid #ddd;
    }

    .calendar table {
      width: 100%;
      text-align: center;
      border-collapse: collapse;
    }

    .calendar th {
      font-size: 12px;
      padding-bottom: 8px;
    }

    .calendar td {
      padding: 8px 0;
      border-radius: 6px;
    }

    .calendar td.active {
      background: #4a8cff;
      color: white;
    }

    /* Recent activity */
    .activity {
      flex: 1;
      background: #ffffff;
      padding: 20px;
      border-radius: 12px;
      border: 1px solid #ddd;
    }

    .activity ul {
      padding-left: 18px;
      margin-top: 10px;
    }

    .activity li {
      margin-bottom: 10px;
    }
  </style>
</head>

<body>
  <div class="layout">
    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="brand">RadioWeb - Admin</div>

      <nav class="menu">
        <a class="menu-item active">Dashboard</a>
        <a class="menu-item">Users</a>
        <a class="menu-item">Contents</a>
        <a class="menu-item">Setting</a>
      </nav>

      <div class="account">
        <div class="account-name">Aldwin Bael</div>
        <div class="account-role">Administrator</div>
      </div>
    </aside>

    <!-- Main content -->
    <main class="main">
      <h1>Dashboard</h1>

      <section class="notification">
        <div class="notif-card">
          <p class="label">Pending Review</p>
          <p class="value">34</p>
        </div>
        <div class="notif-card">
          <p class="label">Escalated Issues</p>
          <p class="value">2</p>
        </div>
        <div class="notif-card">
          <p class="label">Completed Today</p>
          <p class="value">18</p>
        </div>
        <div class="notif-card">
          <p class="label">Average Response</p>
          <p class="value">12 min</p>
        </div>
      </section>

      <section class="tasks">
        <div class="task">Process 30 pending content tickets</div>
        <div class="task">Respond to creators within 2 hours</div>
        <div class="task">Update community guidelines</div>
      </section>

      <section class="stats">
        <div class="stat-box">
          <p class="value">423</p>
          <p class="label">Total Users</p>
        </div>
        <div class="stat-box">
          <p class="value">304</p>
          <p class="label">Active Creators</p>
        </div>
        <div class="stat-box">
          <p class="value">1524</p>
          <p class="label">Total Videos</p>
        </div>
      </section>

      <section class="chart">
        <h3>Content Reports Trend</h3>
        <div class="chart-box"></div>
      </section>

      <div class="bottom-section">
        <div class="calendar">
          <h3>September 2025</h3>
          <table>
            <thead>
              <tr>
                <th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th>
              </tr>
            </thead>
            <tbody>
              <tr><td></td><td>1</td><td>2</td><td>3</td><td>4</td><td>5</td><td>6</td></tr>
              <tr><td>7</td><td>8</td><td>9</td><td>10</td><td class="active">11</td><td>12</td><td>13</td></tr>
              <tr><td>14</td><td>15</td><td>16</td><td>17</td><td>18</td><td>19</td><td>20</td></tr>
              <tr><td>21</td><td>22</td><td>23</td><td>24</td><td>25</td><td>26</td><td>27</td></tr>
              <tr><td>28</td><td>29</td><td>30</td><td></td><td></td><td></td><td></td></tr>
            </tbody>
          </table>
        </div>

        <div class="activity">
          <h3>Recent Activity</h3>
          <ul>
            <li>New user registration — 2 minutes ago</li>
            <li>Video uploaded — 35 minutes ago</li>
            <li>New content approved — 1 hour ago</li>
            <li>New reported content — 2 hours ago</li>
            <li>New creator registration — 3 hours ago</li>
          </ul>
        </div>
      </div>
    </main>
  </div>
</body>
</html>
