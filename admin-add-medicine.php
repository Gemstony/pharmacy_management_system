<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Medicine - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="responsive.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        
        /* Form Styling */
        .medicine-form {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 40px;
            max-width: 900px;
            width: 100%;
            position: relative;
            overflow: hidden;
        }
        
        .medicine-form::after {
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
        
        .medicine-form-row {
            display: flex;
            gap: 30px;
            margin-bottom: 25px;
        }
        
        .medicine-form-group {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .medicine-form-group label {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: rgba(255, 255, 255, 0.9);
        }
        
        .medicine-form-group input {
            font-size: 1.1rem;
            padding: 14px 16px;
            border-radius: 12px;
            border: 1.5px solid rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transition: all 0.3s ease;
        }
        
        .medicine-form-group input:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.6);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
        }
        
        .medicine-form-group input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 16px;
            margin-top: 20px;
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
            font-size: 1.1rem;
        }
        
        .action-button:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.25);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
        }
        
        /* Success Message */
        .success-message {
            background: rgba(107, 207, 127, 0.2);
            border: 1px solid rgba(107, 207, 127, 0.4);
            color: #6bcf7f;
            padding: 16px 24px;
            border-radius: 12px;
            font-weight: 600;
            margin-top: 20px;
            text-align: center;
            display: none;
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
        
        .action-btn {
            padding: 8px 16px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            margin-right: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .action-btn.delete {
            background: rgba(239, 68, 68, 0.3);
            color: white;
            border: 1px solid rgba(239, 68, 68, 0.5);
        }
        
        .action-btn.update {
            background: rgba(59, 130, 246, 0.3);
            color: white;
            border: 1px solid rgba(59, 130, 246, 0.5);
        }
        
        .action-btn.delete:hover {
            background: rgba(239, 68, 68, 0.5);
            transform: translateY(-2px);
        }
        
        .action-btn.update:hover {
            background: rgba(59, 130, 246, 0.5);
            transform: translateY(-2px);
        }
        
        /* Responsive adjustments */
        @media (max-width: 1024px) {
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
            
            .medicine-form-row {
                flex-direction: column;
                gap: 20px;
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
        /* Modal */
        .modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        .modal-content {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 24px;
            width: 90%;
            max-width: 600px;
            color: #fff;
        }
        .modal h2 {
            margin-bottom: 16px;
            text-align: center;
        }
        .modal-actions {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 16px;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <nav class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="admin-user-tracking.php"><i class="fas fa-user-chart"></i> User Tracking</a></li>
                <li><a href="admin-dashboard.php"><i class="fas fa-tachometer-alt"></i> Admin Dashboard</a></li>
                <li><a href="admin-sales-view.php"><i class="fas fa-chart-line"></i> View Sales</a></li>
                <li><a class="active" href="admin-add-medicine.php"><i class="fas fa-pills"></i> Add Medicine</a></li>
                <li><a href="admin-stock-view.php"><i class="fas fa-boxes"></i> View Inventory</a></li>
                <li><a href="admin-notifications.php"><i class="fas fa-bell"></i> Notifications</a></li>
                <li><a href="index.php"><i class="fas fa-arrow-left"></i> Logout</a></li>
            </ul>
        </nav>
        <main class="main-content">
            <h1 class="page-title">Add New Medicine</h1>
            
            <form id="addMedicineForm" class="medicine-form">
                <div class="medicine-form-row">
                        <div class="medicine-form-group">
                            <label for="medicineName"><i class="fas fa-capsules"></i> Medicine Name (and optional strength)</label>
                            <input type="text" id="medicineName" name="medicineName" placeholder="Enter medicine name (e.g. Paracetamol 500mg)" required>
                        </div>
                        <div class="medicine-form-group">
                            <label for="medicineStrength"><i class="fas fa-barcode"></i> Batch / Lot Number</label>
                            <input type="text" id="medicineStrength" name="medicineStrength" placeholder="Enter batch/lot number" required>
                        </div>
                    </div>
                <div class="medicine-form-row">
                    <div class="medicine-form-group">
                        <label for="medicineQuantity"><i class="fas fa-box"></i> Quantity</label>
                        <input type="number" id="medicineQuantity" name="medicineQuantity" min="1" placeholder="Enter quantity" required>
                    </div>
                    <div class="medicine-form-group">
                        <label for="medicineExpiry"><i class="fas fa-calendar-alt"></i> Expiry Date</label>
                        <input type="date" id="medicineExpiry" name="medicineExpiry" required>
                    </div>
                </div>
                <div class="medicine-form-row">
                    <div class="medicine-form-group">
                        <label for="medicinePrice"><i class="fas fa-tag"></i> Price</label>
                        <input type="number" id="medicinePrice" name="medicinePrice" min="0" step="0.01" placeholder="Enter price" required>
                    </div>
                    <div class="medicine-form-group">
                        <label for="medicineSupplier"><i class="fas fa-truck"></i> Supplier</label>
                        <input type="text" id="medicineSupplier" name="medicineSupplier" placeholder="Enter supplier name" required>
                    </div>
                </div>
                <div class="action-buttons">
                    <button type="submit" class="action-button">
                        <i class="fas fa-plus-circle"></i> Add Medicine
                    </button>
                </div>
            </form>
            
            <div id="addMedicineSuccess" class="success-message">
                <i class="fas fa-check-circle"></i> Medicine added successfully!
            </div>

            <div class="table-container">
                <h2 style="color:#333;">Current Inventory</h2>
                <table class="medicine-table" id="medicineTable">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Batch</th>
                            <th>Quantity</th>
                            <th>Expiry</th>
                            <th>Price</th>
                            <th>Supplier</th>
                            <th>Time Added</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Medicine rows will be inserted here -->
                    </tbody>
                </table>
            </div>
            
            <!-- Update Modal -->
            <div id="updateModal" class="modal">
                <div class="modal-content">
                    <h2>Update Medicine</h2>
                    <form id="updateMedicineForm" class="medicine-form" style="margin:0;">
                        <div class="medicine-form-row">
                            <div class="medicine-form-group">
                                <label for="updateName"><i class="fas fa-capsules"></i> Medicine Name</label>
                                <input type="text" id="updateName" required>
                            </div>
                            <div class="medicine-form-group">
                                <label for="updateBatch"><i class="fas fa-barcode"></i> Batch / Lot Number</label>
                                <input type="text" id="updateBatch" required>
                            </div>
                        </div>
                        <div class="medicine-form-row">
                            <div class="medicine-form-group">
                                <label for="updateQuantity"><i class="fas fa-box"></i> Quantity</label>
                                <input type="number" id="updateQuantity" min="1" required>
                            </div>
                            <div class="medicine-form-group">
                                <label for="updateExpiry"><i class="fas fa-calendar-alt"></i> Expiry Date</label>
                                <input type="date" id="updateExpiry" required>
                            </div>
                        </div>
                        <div class="medicine-form-row">
                            <div class="medicine-form-group">
                                <label for="updatePrice"><i class="fas fa-tag"></i> Price</label>
                                <input type="number" id="updatePrice" min="0" step="0.01" required>
                            </div>
                            <div class="medicine-form-group">
                                <label for="updateSupplier"><i class="fas fa-truck"></i> Supplier</label>
                                <input type="text" id="updateSupplier" required>
                            </div>
                        </div>
                        <div class="modal-actions">
                            <button type="button" id="cancelUpdateBtn" class="action-button">Cancel</button>
                            <button type="submit" class="action-button update">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

  <script>
    const form = document.getElementById('addMedicineForm');
    const successMsg = document.getElementById('addMedicineSuccess');
    const tableBody = document.querySelector('#medicineTable tbody');
    // Update modal elements
    const updateModal = document.getElementById('updateModal');
    const updateForm = document.getElementById('updateMedicineForm');
    const cancelUpdateBtn = document.getElementById('cancelUpdateBtn');
    let currentUpdateId = null;
    const upName = document.getElementById('updateName');
    const upBatch = document.getElementById('updateBatch');
    const upQuantity = document.getElementById('updateQuantity');
    const upExpiry = document.getElementById('updateExpiry');
    const upPrice = document.getElementById('updatePrice');
    const upSupplier = document.getElementById('updateSupplier');

    // Format date/time nicely
    function formatTime(ts) {
        const d = new Date(ts);
        return d.toLocaleString();
    }

    // Fetch medicines from DB and render them
    async function renderTable() {
        try {
            const res = await fetch('controllers/get_medicines.php');
            if (!res.ok) {
                const text = await res.text();
                throw new Error(`HTTP ${res.status}: ${text}`);
            }
            const data = await res.json();
            tableBody.innerHTML = '';

            if (!data.success || data.data.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="8" style="text-align:center;color:rgba(255,255,255,0.7);">No medicines in inventory.</td></tr>';
                return;
            }

            data.data.forEach(med => {
                tableBody.innerHTML += `
                    <tr>
                        <td>${med.name}</td>
                        <td>${med.batch}</td>
                        <td>${med.quantity}</td>
                        <td>${med.expiry}</td>
                        <td>${parseFloat(med.price).toFixed(2)}</td>
                        <td>${med.supplier}</td>
                        <td>${formatTime(med.time_added)}</td>
                        <td>
                            <button class="action-btn update" onclick="startUpdateMedicine(${med.id})">
                                <i class="fas fa-edit"></i> Update
                            </button>
                            <button class="action-btn delete" onclick="deleteMedicine(${med.id})">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </td>
                    </tr>
                `;
            });
        } catch (err) {
            console.error('Failed to load medicines:', err);
            tableBody.innerHTML = '<tr><td colspan="8" style="text-align:center;color:#ffb3b3;">Failed to load medicines.</td></tr>';
        }
    }

    // Add new medicine
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        const name = document.getElementById('medicineName').value.trim();
        const batch = document.getElementById('medicineStrength').value.trim();
        const quantity = parseInt(document.getElementById('medicineQuantity').value);
        const expiry = document.getElementById('medicineExpiry').value;
        const price = parseFloat(document.getElementById('medicinePrice').value);
        const supplier = document.getElementById('medicineSupplier').value.trim();

        if (!name || !batch || !quantity || !expiry || !price || !supplier) {
            Swal.fire({ icon: 'warning', title: 'Incomplete', text: 'Please fill in all fields correctly.' });
            return;
        }

        try {
            const response = await fetch('controllers/add_medicine.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ name, batch, quantity, expiry, price, supplier })
            });
            if (!response.ok) {
                const text = await response.text();
                throw new Error(`HTTP ${response.status}: ${text}`);
            }
            const result = await response.json();

            if (result.success) {
                successMsg.style.display = 'block';
                form.reset();
                renderTable();
                setTimeout(() => successMsg.style.display = 'none', 3000);
            } else {
                Swal.fire({ icon: 'error', title: 'Failed to add', text: result.message || 'Please try again.' });
            }
        } catch (err) {
            console.error('Add medicine failed:', err);
            Swal.fire({ icon: 'error', title: 'Server error', text: 'Try again later.' });
        }
    });

    // Delete medicine
    async function deleteMedicine(id) {
        const { isConfirmed } = await Swal.fire({
            title: 'Delete medicine?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete',
            cancelButtonText: 'Cancel'
        });
        if (!isConfirmed) return;
        try {
            const response = await fetch('controllers/delete_medicine.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id })
            });
            if (!response.ok) {
                const text = await response.text();
                throw new Error(`HTTP ${response.status}: ${text}`);
            }
            const result = await response.json();
            if (result.success) {
                Swal.fire({ icon: 'success', title: 'Deleted', timer: 1200, showConfirmButton: false });
                renderTable();
            } else {
                Swal.fire({ icon: 'error', title: 'Delete failed', text: result.message || 'Please try again.' });
            }
        } catch (err) {
            console.error('Delete medicine failed:', err);
            Swal.fire({ icon: 'error', title: 'Server error', text: 'Try again later.' });
        }
    }

    // Start updating medicine -> open modal and prefill
    async function startUpdateMedicine(id) {
        const res = await fetch('controllers/get_medicines.php');
        if (!res.ok) {
            const text = await res.text();
            console.error('Fetch medicine for update failed:', `HTTP ${res.status}: ${text}`);
            return;
        }
        const data = await res.json();
        const med = data.data.find(m => m.id == id);
        if (!med) return;

        currentUpdateId = id;
        upName.value = med.name;
        upBatch.value = med.batch;
        upQuantity.value = med.quantity;
        upExpiry.value = med.expiry;
        upPrice.value = med.price;
        upSupplier.value = med.supplier;

        updateModal.style.display = 'flex';
    }

    // Modal close handlers
    cancelUpdateBtn.addEventListener('click', () => {
        updateModal.style.display = 'none';
        currentUpdateId = null;
    });
    updateModal.addEventListener('click', (e) => {
        if (e.target === updateModal) {
            updateModal.style.display = 'none';
            currentUpdateId = null;
        }
    });

    // Submit update form
    updateForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            const response = await fetch('controllers/update_medicine.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    id: currentUpdateId,
                    name: upName.value.trim(),
                    batch: upBatch.value.trim(),
                    quantity: parseInt(upQuantity.value),
                    expiry: upExpiry.value,
                    price: parseFloat(upPrice.value),
                    supplier: upSupplier.value.trim()
                })
            });
            if (!response.ok) {
                const text = await response.text();
                throw new Error(`HTTP ${response.status}: ${text}`);
            }
            const result = await response.json();
            if (result.success) {
                Swal.fire({ icon: 'success', title: 'Updated', timer: 1200, showConfirmButton: false });
                updateModal.style.display = 'none';
                currentUpdateId = null;
                renderTable();
            } else {
                Swal.fire({ icon: 'error', title: 'Update failed', text: result.message || 'Please try again.' });
            }
        } catch (err) {
            console.error('Update medicine failed:', err);
            Swal.fire({ icon: 'error', title: 'Server error', text: 'Try again later.' });
        }
    });

    // Initial render
    renderTable();
    </script>

        <script src="responsive-nav.js"></script>
</body>
</html>