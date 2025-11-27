<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sales View</title>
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
        
        /* Dashboard Cards - Consistent with User Tracking */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin-bottom: 40px;
            max-width: 900px;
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
            color: #ffd93d;
        }
        
        .dashboard-card:nth-child(2) .dashboard-icon {
            color: #6bcf7f;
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
        
        .danger {
            color: #ffd93d !important;
        }
        
        .success {
            color: #6bcf7f !important;
        }
        
        /* Report Section */
        .report-section {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 40px;
            max-width: 1000px;
            width: 100%;
            text-align: center;
        }
        
        .report-section h2 {
            margin-top: 0;
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 25px;
        }
        
        .report-controls {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        
        .report-controls label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }
        
        .report-controls input {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            padding: 10px;
            color: white;
            font-size: 1rem;
        }
        
        .report-controls input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        
        .download-btn {
            background: rgba(59, 130, 246, 0.3);
            border: 1px solid rgba(59, 130, 246, 0.5);
        }
        
        .download-btn:hover {
            background: rgba(59, 130, 246, 0.4);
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
        
        .delete-btn {
            background: rgba(239, 68, 68, 0.3);
            color: white;
            border: 1px solid rgba(239, 68, 68, 0.5);
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .delete-btn:hover {
            background: rgba(239, 68, 68, 0.5);
            transform: translateY(-2px);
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
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }
            
            .main-content {
                margin-left: 200px;
                padding: 20px;
            }
            
            .action-buttons, .report-controls {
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="admin-user-tracking.php"><i class="fas fa-user-chart"></i> User Tracking</a></li>
            <li><a href="admin-dashboard.php"><i class="fas fa-tachometer-alt"></i> Admin Dashboard</a></li>
            <li><a href="admin-sales-view.php" class="active"><i class="fas fa-chart-line"></i> View Sales</a></li>
            <li><a href="admin-add-medicine.php"><i class="fas fa-pills"></i> Add Medicine</a></li>
            <li><a href="admin-stock-view.php"><i class="fas fa-boxes"></i> View Inventory</a></li>
            <li><a href="admin-notifications.php"><i class="fas fa-bell"></i> Notifications</a></li>
            <li><a href="index.php"><i class="fas fa-arrow-left"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1 class="page-title">Sales Overview</h1>

        <div class="dashboard-cards">
            <div class="dashboard-card">
                <div class="dashboard-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <h2>Today's Sales</h2>
                <div id="todaySales" class="dashboard-value danger">0.00</div>
            </div>
            <div class="dashboard-card">
                <div class="dashboard-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h2>Total Items Sold Today</h2>
                <div id="todayItemCount" class="dashboard-value success">0</div>
            </div>
        </div>
        
        <div class="report-section">
            <h2>Generate Sales Report</h2>
            <div class="report-controls">
                <label>From: <input type="date" id="reportFrom"></label>
                <label>To: <input type="date" id="reportTo"></label>
                <button id="generateReportBtn" class="action-button">
                    <i class="fas fa-chart-bar"></i> Generate Report
                </button>
                <a id="downloadReportBtn" class="action-button download-btn" style="display:none;">
                    <i class="fas fa-download"></i> Download CSV
                </a>
            </div>
            <div id="reportResult" style="font-size:1.2rem;font-weight:bold;margin-top:1rem;"></div>
        </div>
        
        <div class="table-container">
            <h2 style="color: #333;">Recent Sales History</h2>
            <table id="salesHistoryTable" class="medicine-table">
                <thead>
                    <tr>
                        <th>Name & Strength</th>
                        <th>Batch/Lot</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Date Sold</th>
                        <th>Time</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="salesHistoryTableBody"></tbody>
            </table>
        </div>
    </div>

    <script>
    async function fetchSales() {
        try {
            const response = await fetch('controllers/get_sales.php');
            if (!response.ok) {
                const text = await response.text();
                throw new Error(`HTTP ${response.status}: ${text}`);
            }
            const json = await response.json();
            return Array.isArray(json.data) ? json.data : [];
        } catch (err) {
            console.error('Failed to fetch sales:', err);
            return [];
        }
    }

    async function renderSalesHistory() {
        const sales = await fetchSales();
        const today = new Date().toISOString().split('T')[0];
        const tbody = document.getElementById('salesHistoryTableBody');
        tbody.innerHTML = '';

        let todaySalesTotal = 0;
        let todayItemCount = 0;

        if (!Array.isArray(sales) || sales.length === 0) {
            tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;color:rgba(255,255,255,0.7);">No sales found.</td></tr>';
            document.getElementById('todaySales').textContent = '0.00';
            document.getElementById('todayItemCount').textContent = '0';
            return;
        }

        sales.forEach((sale) => {
            const qty = parseInt(sale.quantity, 10) || 0;
            const unitPrice = (sale.price != null ? parseFloat(sale.price) : (sale.unit_price != null ? parseFloat(sale.unit_price) : (sale.total_amount && qty ? parseFloat(sale.total_amount) / qty : 0))) || 0;
            const total = (sale.total_amount != null ? parseFloat(sale.total_amount) : unitPrice * qty) || 0;
            const ts = (sale.time_sold || sale.date_sold || sale.created_at || '') + '';
            const datePart = ts.slice(0, 10);
            const timePart = ts ? (ts.includes(' ') ? ts.split(' ')[1] : (new Date(ts)).toLocaleTimeString()) : '';

            if (datePart === today) {
                todaySalesTotal += total;
                todayItemCount += qty;
            }

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${sale.name || sale.medicine_name || ('#' + (sale.medicine_id || ''))}</td>
                <td>${sale.batch || 'N/A'}</td>
                <td>${unitPrice.toFixed(2)}</td>
                <td>${qty}</td>
                <td>${datePart}</td>
                <td>${timePart || 'N/A'}</td>
                <td>${total.toFixed(2)}</td>
                <td><button class="delete-btn" onclick="deleteSale(${sale.id})">
                    <i class="fas fa-trash"></i> Delete
                </button></td>
            `;
            tbody.appendChild(tr);
        });

        document.getElementById('todaySales').textContent = todaySalesTotal.toFixed(2);
        document.getElementById('todayItemCount').textContent = todayItemCount;
    }

    async function deleteSale(id) {
        const confirmed = await Swal.fire({
            title: 'Delete this sale?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it',
            cancelButtonText: 'Cancel'
        }).then(r => r.isConfirmed);
        
        if (!confirmed) return;

        const formData = new FormData();
        formData.append('id', id);

        try {
            const response = await fetch('controllers/delete_sale.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            if (result.success) {
                await Swal.fire({ icon: 'success', title: 'Deleted', timer: 1200, showConfirmButton: false });
                renderSalesHistory();
            } else {
                Swal.fire({ icon: 'error', title: 'Failed to delete', text: result.message || 'Unknown error' });
            }
        } catch (e) {
            Swal.fire({ icon: 'error', title: 'Request failed', text: e.message });
        }
    }

    document.getElementById('generateReportBtn').onclick = async function() {
        const from = document.getElementById('reportFrom').value;
        const to = document.getElementById('reportTo').value;
        if (!from || !to) {
            document.getElementById('reportResult').textContent = 'Please select both dates.';
            return;
        }

        const sales = await fetchSales();
        let total = 0;
        let count = 0;
        sales.forEach(sale => {
            if (sale.dateSold >= from && sale.dateSold <= to) {
                total += (parseFloat(sale.price) * parseInt(sale.quantity, 10)) || 0;
                count += parseInt(sale.quantity, 10);
            }
        });

        document.getElementById('reportResult').textContent =
            `Total sales from ${from} to ${to}: Tsh ${total.toFixed(2)} (${count} items sold)`;
    };

    // Initial render
    renderSalesHistory();

    // Refresh every 10 seconds
    setInterval(renderSalesHistory, 10000);
    </script>

        <script src="responsive-nav.js"></script>
</body>
</html>