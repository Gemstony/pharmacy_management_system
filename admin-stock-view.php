<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Stock View</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="responsive.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'><text y='14' font-size='14'>💊</text></svg>">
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
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 16px;
            margin-bottom: 40px;
            justify-content: center;
            width: 100%;
            max-width: 1000px;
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
        
        /* Dashboard Cards - Consistent with Other Pages */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-bottom: 40px;
            max-width: 1000px;
            width: 100%;
        }
        
        .dashboard-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            padding: 30px;
            border-radius: 24px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            text-align: center;
        }
        
        .dashboard-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0.05));
            z-index: -1;
        }
        
        .dashboard-card::after {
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
        
        .dashboard-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 0.2);
        }
        
        .dashboard-icon {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 20px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        
        .dashboard-card:hover .dashboard-icon {
            transform: scale(1.1) rotate(5deg);
            background: rgba(255, 255, 255, 0.3);
        }
        
        .dashboard-icon::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255,255,255,0.3), transparent);
            border-radius: 20px;
        }
        
        .dashboard-card:nth-child(1) .dashboard-icon {
            color: #4d96ff;
        }
        
        .dashboard-card:nth-child(2) .dashboard-icon {
            color: #ff6b6b;
        }
        
        .dashboard-card:nth-child(3) .dashboard-icon {
            color: #ffd93d;
        }
        
        .dashboard-card h2 {
            margin: 0 0 15px 0;
            font-size: 1.3rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.9);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .dashboard-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: white;
            line-height: 1;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        .success {
            color: #6bcf7f !important;
        }
        
        .danger {
            color: #ff6b6b !important;
        }
        
        .warning {
            color: #ffd93d !important;
        }
        
        /* Table Container */
        .table-container {
            background: rgba(255, 255, 255, 0.15);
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
        
        /* Search and Filter Controls */
        .controls-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .search-box {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, 0.1);
            padding: 12px 20px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .search-box input {
            background: transparent;
            border: none;
            color: white;
            font-size: 1rem;
            width: 300px;
            outline: none;
        }
        
        .search-box input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }
        
        .filter-controls {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .filter-select {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            font-size: 1rem;
            outline: none;
            cursor: pointer;
        }
        
        .filter-select option {
            background: #4a5568;
            color: white;
        }
        
        /* Table Styling */
        .medicine-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 16px;
            overflow: hidden;
        }
        
        .medicine-table th, .medicine-table td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .medicine-table th {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.9rem;
        }
        
        .medicine-table tr {
            transition: all 0.3s ease;
        }
        
        .medicine-table tr:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .medicine-table tr:last-child td {
            border-bottom: none;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-in-stock {
            background: rgba(107, 207, 127, 0.2);
            color: #6bcf7f;
            border: 1px solid rgba(107, 207, 127, 0.4);
        }
        
        .status-low-stock {
            background: #ef4444;
            color: #ffffff;
            border: 1px solid rgba(239,68,68,0.9);
        }
        
        .status-expiring {
            background: #f39c12;
            color: #ffffff;
            border: 1px solid rgba(243,156,18,0.9);
        }
        
        /* Responsive adjustments */
        @media (max-width: 1024px) {
            .dashboard-cards {
                grid-template-columns: 1fr;
                max-width: 500px;
            }
            
            .sidebar {
                width: 240px;
            }
            
            .main-content {
                margin-left: 240px;
            }
            
            .controls-container {
                flex-direction: column;
                align-items: stretch;
            }
            
            .search-box {
                width: 100%;
            }
            
            .search-box input {
                width: 100%;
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
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .action-button {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }
            
            .medicine-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="admin-user-tracking.php"><i class="fas fa-user-chart"></i> User Tracking</a></li>
            <li><a href="admin-dashboard.php"><i class="fas fa-tachometer-alt"></i> Admin Dashboard</a></li>
            <li><a href="admin-sales-view.php"><i class="fas fa-chart-line"></i> View Sales</a></li>
            <li><a href="admin-add-medicine.php"><i class="fas fa-pills"></i> Add Medicine</a></li>
            <li><a href="admin-stock-view.php" class="active"><i class="fas fa-boxes"></i> View Inventory</a></li>
            <li><a href="admin-notifications.php"><i class="fas fa-bell"></i> Notifications</a></li>
            <li><a href="index.php"><i class="fas fa-arrow-left"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1 class="page-title">Stock Overview</h1>
        
        <div class="action-buttons">
            <button id="importInventoryBtn" class="action-button">
                <i class="fas fa-download"></i> Import Inventory Snapshot
            </button>
        </div>
        
        <!-- Summary Cards -->
        <div class="dashboard-cards">
            <div class="dashboard-card">
                <div class="dashboard-icon">
                    <i class="fas fa-boxes"></i>
                </div>
                <h2>Total Items</h2>
                <div id="totalItems" class="dashboard-value success">0</div>
            </div>
            <div class="dashboard-card">
                <div class="dashboard-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h2>Low Stock Items</h2>
                <div id="lowStockCount" class="dashboard-value danger">0</div>
            </div>
            <div class="dashboard-card">
                <div class="dashboard-icon">
                    <i class="fas fa-calendar-times"></i>
                </div>
                <h2>Expiring Soon</h2>
                <div id="expiringCount" class="dashboard-value warning">0</div>
            </div>
        </div>

        <!-- Inventory Table -->
        <div class="table-container">
            <h2 style="color:#333;">Complete Inventory</h2>
            
            <div class="controls-container">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Search medicines...">
                </div>
                <div class="filter-controls">
                    <select id="stockFilter" class="filter-select">
                        <option value="all">All Items</option>
                        <option value="low">Low Stock</option>
                        <option value="expiring">Expiring Soon</option>
                    </select>
                </div>
            </div>
            
            <table id="medicineTable" class="medicine-table">
                <thead>
                    <tr>
                        <th>Name & Strength</th>
                        <th>Batch/Lot</th>
                        <th>Expiry</th>
                        <th>Quantity</th>
                        <th>Supplier</th>
                        <th>Price</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="medicineTableBody"></tbody>
            </table>
        </div>
    </div>

 <script>
    async function fetchMedicines() {
        try {
            const response = await fetch('controllers/get_medicines.php');
            if (!response.ok) {
                const text = await response.text();
                throw new Error(`HTTP ${response.status}: ${text}`);
            }
            const json = await response.json();
            return Array.isArray(json.data) ? json.data : [];
        } catch (err) {
            console.error('Failed to fetch medicines:', err);
            return [];
        }
    }

    // Check if item is expiring soon (within 30 days)
    function isExpiringSoon(expiryDate) {
        const today = new Date();
        const expiry = new Date(expiryDate);
        const diffTime = expiry - today;
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        return diffDays <= 30;
    }

    // Get item status
    function getItemStatus(quantity, expiryDate) {
        if (parseInt(quantity, 10) <= 10) {
            return { text: 'LOW STOCK', class: 'status-low-stock' };
        }
        if (isExpiringSoon(expiryDate)) {
            return { text: 'EXPIRING SOON', class: 'status-expiring' };
        }
        return { text: 'IN STOCK', class: 'status-in-stock' };
    }

    // Render inventory table
    async function renderInventory(filter = 'all', searchTerm = '') {
        const medicines = await fetchMedicines();
        const tbody = document.getElementById('medicineTableBody');
        tbody.innerHTML = '';

        if (!Array.isArray(medicines)) {
            console.error('Unexpected medicines payload:', medicines);
            return;
        }

        let filteredMeds = medicines;
        let lowStockCount = 0;
        let expiringCount = 0;

        // Apply filters
        if (filter === 'low') {
            filteredMeds = medicines.filter(med => parseInt(med.quantity, 10) <= 10);
        } else if (filter === 'expiring') {
            filteredMeds = medicines.filter(med => isExpiringSoon(med.expiry));
        }

        // Apply search
        if (searchTerm) {
            const term = searchTerm.toLowerCase();
            filteredMeds = filteredMeds.filter(med =>
                med.name.toLowerCase().includes(term) ||
                (med.batch && med.batch.toLowerCase().includes(term)) ||
                (med.supplier && med.supplier.toLowerCase().includes(term))
            );
        }

        // Count stats
        medicines.forEach(med => {
            if (parseInt(med.quantity, 10) <= 10) lowStockCount++;
            if (isExpiringSoon(med.expiry)) expiringCount++;
        });

        // Update summary
        document.getElementById('totalItems').textContent = medicines.length;
        document.getElementById('lowStockCount').textContent = lowStockCount;
        document.getElementById('expiringCount').textContent = expiringCount;

        // Render rows
        filteredMeds.forEach(med => {
            const status = getItemStatus(med.quantity, med.expiry);
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${med.name}</td>
                <td>${med.batch || med.strength || 'N/A'}</td>
                <td>${med.expiry || 'N/A'}</td>
                <td>${med.quantity}</td>
                <td>${med.supplier || 'N/A'}</td>
                <td>${med.price ? parseFloat(med.price).toFixed(2) : 'N/A'}</td>
                <td><span class="status-badge ${status.class}">${status.text}</span></td>
            `;
            tbody.appendChild(tr);
        });
    }

    // --- Auto-refresh inventory every 10 seconds ---
    setInterval(() => {
        renderInventory(document.getElementById('stockFilter').value, document.getElementById('searchInput').value);
    }, 10000);

    // --- Event Listeners ---
    document.getElementById('searchInput').addEventListener('input', (e) => {
        renderInventory(document.getElementById('stockFilter').value, e.target.value);
    });

    document.getElementById('stockFilter').addEventListener('change', (e) => {
        renderInventory(e.target.value, document.getElementById('searchInput').value);
    });

    // Initial render
    renderInventory();
    </script>

        <script src="responsive-nav.js"></script>
</body>
</html>