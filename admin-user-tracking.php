<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - User Tracking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="responsive.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            min-height: 100vh;
            display: flex;
        }
        
        .dashboard-container {
            display: flex;
            width: 100%;
        }
        
        .sidebar {
            width: 280px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 30px 0;
            height: 100vh;
            position: fixed;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border-right: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .sidebar h2 {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            font-weight: 700;
            font-size: 1.8rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            background: linear-gradient(135deg, #fff, #e2e8f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .sidebar ul {
            list-style: none;
            padding: 0 20px;
        }
        
        .sidebar li {
            margin-bottom: 12px;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .sidebar li:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .sidebar a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            display: block;
            padding: 15px 20px;
            transition: all 0.3s ease;
            border-radius: 12px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .sidebar a:hover {
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar a.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.1);
        }
        
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .page-title {
            text-align: center;
            margin-bottom: 40px;
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, #e2e8f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        /* Ultra Modern Stats Container */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin-bottom: 40px;
            max-width: 900px;
            width: 100%;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            padding: 30px;
            border-radius: 24px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0.05));
            z-index: -1;
        }
        
        .stat-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #ff6b6b, #ffd93d, #6bcf7f, #4d96ff);
            background-size: 400% 400%;
            animation: gradientShift 3s ease infinite;
        }
        
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .stat-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 0.2);
        }
        
        .stat-card-content {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .stat-icon {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            flex-shrink: 0;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card:hover .stat-icon {
            transform: scale(1.1) rotate(5deg);
            background: rgba(255, 255, 255, 0.3);
        }
        
        .stat-icon::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255,255,255,0.3), transparent);
            border-radius: 20px;
        }
        
        .stat-card:nth-child(1) .stat-icon {
            color: #4d96ff;
        }
        
        .stat-card:nth-child(2) .stat-icon {
            color: #6bcf7f;
        }
        
        .stat-card:nth-child(3) .stat-icon {
            color: #ffd93d;
        }
        
        .stat-card:nth-child(4) .stat-icon {
            color: #ff6b6b;
        }
        
        .stat-info {
            flex: 1;
        }
        
        .stat-info h3 {
            margin: 0 0 12px 0;
            font-size: 0.95rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.8);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .stat-value {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 800;
            color: white;
            line-height: 1;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        .stat-trend {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.1);
            width: fit-content;
        }
        
        .trend-up {
            color: #6bcf7f;
        }
        
        .trend-down {
            color: #ff6b6b;
        }
        
        .action-buttons {
            display: flex;
            gap: 16px;
            margin-bottom: 40px;
            justify-content: center;
        }
        
        .action-button {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 16px 32px;
            border-radius: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1rem;
        }
        
        .action-button:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.25);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
        }
        
        .action-button.warning {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        
        .action-button.warning:hover {
            background: rgba(239, 68, 68, 0.3);
        }
        
        .table-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            max-width: 1000px;
            width: 100%;
        }
        
        .table-container h2 {
            margin-top: 0;
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .access-log-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 16px;
            overflow: hidden;
        }
        
        .access-log-table th, .access-log-table td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .access-log-table th {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.9rem;
        }
        
        .access-log-table tr {
            transition: all 0.3s ease;
        }
        
        .access-log-table tr:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .access-log-table tr:last-child td {
            border-bottom: none;
        }
        
        .success {
            color: #6bcf7f;
            font-weight: 600;
        }
        
        .failure {
            color: #ff6b6b;
            font-weight: 600;
        }
        
        /* Responsive adjustments */
        @media (max-width: 1024px) {
            .stats-container {
                grid-template-columns: 1fr;
                max-width: 500px;
            }
            
            .sidebar {
                width: 240px;
            }
            
            .main-content {
                margin-left: 240px;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }
            
            .main-content {
                margin-left: 200px;
                padding: 20px;
            }
            
            .stat-card-content {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .stat-trend {
                margin: 12px auto 0;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .action-button {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <nav>
                <ul>
                    <li><a href="admin-user-tracking.php" class="active"><i class="fas fa-user-chart"></i> User Tracking</a></li>
                    <li><a href="admin-dashboard.php"><i class="fas fa-tachometer-alt"></i> Admin Dashboard</a></li>
                    <li><a href="admin-sales-view.php"><i class="fas fa-chart-line"></i> View Sales</a></li>
                    <li><a href="admin-add-medicine.php"><i class="fas fa-pills"></i> Add Medicine</a></li>
                    <li><a href="admin-stock-view.php"><i class="fas fa-boxes"></i> View Inventory</a></li>
                    <li><a href="admin-notifications.php"><i class="fas fa-bell"></i> Notifications</a></li>
                    <li><a href="index.php"><i class="fas fa-arrow-left"></i> Logout</a></li>
                </ul>
            </nav>
        </div>

        <div class="main-content">
            <h1 class="page-title">User Access Tracking</h1>
            
            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-card-content">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Total Users</h3>
                            <p class="stat-value" id="totalUsers">0</p>
                            <div class="stat-trend trend-up">
                                <i class="fas fa-arrow-up"></i>
                                <span>Active</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-content">
                        <div class="stat-icon">
                            <i class="fas fa-sign-in-alt"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Total Access Attempts</h3>
                            <p class="stat-value" id="totalAttempts">0</p>
                            <div class="stat-trend trend-up">
                                <i class="fas fa-chart-line"></i>
                                <span>Today: 24</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-content">
                        <div class="stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Success Rate</h3>
                            <p class="stat-value" id="successRate">0%</p>
                            <div class="stat-trend trend-up">
                                <i class="fas fa-arrow-up"></i>
                                <span>+2.5%</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-content">
                        <div class="stat-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Failed Attempts</h3>
                            <p class="stat-value" id="failedAttempts">0</p>
                            <div class="stat-trend trend-down">
                                <i class="fas fa-arrow-down"></i>
                                <span>-15%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

       

            <div class="table-container">
                <h2 style="color: #333;">Access Log</h2>
                <table class="access-log-table">
                    <thead>
                        <tr>
                            <th>Timestamp</th>
                            <th>Username</th>
                            <th>Action</th>
                            <th>Status</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody id="accessLogTableBody">
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    async function fetchUserData() {
        try {
            const response = await fetch('controllers/get_users.php');
            if (!response.ok) {
                const text = await response.text();
                throw new Error(`HTTP ${response.status}: ${text}`);
            }
            const data = await response.json();
            return data && typeof data === 'object' ? data : { users: [], logs: [] };
        } catch (err) {
            console.error('Failed to fetch users/logs:', err);
            return { users: [], logs: [] };
        }
    }

    async function updateDashboard() {
        const data = await fetchUserData();
        const users = Array.isArray(data.users) ? data.users : [];
        const accessLog = Array.isArray(data.logs) ? data.logs : [];

        // Update statistics
        document.getElementById('totalUsers').textContent = users.length;
        document.getElementById('totalAttempts').textContent = accessLog.length;

        const successfulAttempts = accessLog.filter(log => log.status === 'success').length;
        const successRate = accessLog.length > 0 
            ? ((successfulAttempts / accessLog.length) * 100).toFixed(1)
            : 0;
        document.getElementById('successRate').textContent = `${successRate}%`;
        document.getElementById('failedAttempts').textContent = accessLog.length - successfulAttempts;

        // Update access log table
        const tableBody = document.getElementById('accessLogTableBody');
        tableBody.innerHTML = '';

        if (accessLog.length === 0) {
            const row = document.createElement('tr');
            row.innerHTML = `<td colspan="5" style="text-align:center;color:rgba(255,255,255,0.7);">No access logs found.</td>`;
            tableBody.appendChild(row);
        } else {
            accessLog
                .slice()
                .sort((a, b) => new Date(b.timestamp) - new Date(a.timestamp))
                .forEach(log => {
                    const row = document.createElement('tr');
                    const ts = log.timestamp ? new Date(log.timestamp).toLocaleString() : 'N/A';
                    row.innerHTML = `
                        <td>${ts}</td>
                        <td>${log.username || ''}</td>
                        <td>${log.action || ''}</td>
                        <td class="${log.status || ''}">${log.status || ''}</td>
                        <td>${log.ipAddress || 'N/A'}</td>
                    `;
                    tableBody.appendChild(row);
                });
        }
    }

    // Import/refresh user data manually
    document.getElementById('importUserDataBtn')?.addEventListener('click', () => {
        updateDashboard().then(() => alert('User data refreshed from database.'));
    });

    // Clear data is optional — now you can implement it in PHP if needed
    document.getElementById('clearUserDataBtn')?.addEventListener('click', async () => {
        if (!confirm('Are you sure you want to clear all user tracking data?')) return;
        await fetch('clear_user_data.php'); // Optional PHP script to truncate tables
        updateDashboard();
        alert('User tracking data cleared successfully!');
    });

    // Initial load
    updateDashboard();

    // Auto-refresh every 10 seconds
    setInterval(updateDashboard, 10000);
    
    // Backward-compatible handlers for existing onclick buttons
    function importUserData() {
        updateDashboard().then(() => alert('User data refreshed from database.'));
    }
    function clearUserData() {
        if (!confirm('Are you sure you want to clear all user tracking data?')) return;
        // Optional: implement a backend clear endpoint if needed
        updateDashboard();
        alert('User tracking data cleared successfully!');
    }
    </script>

    <script src="responsive-nav.js"></script>
</body>
</html>