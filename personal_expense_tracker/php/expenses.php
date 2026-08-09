<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions - Expense Tracker</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --white: #ffffff;
            --gray-200: #e2e8f0;
            --gray-600: #718096;
            --radius: 10px;
            --radius-lg: 15px;
            --shadow-sm: 0 2px 10px rgba(0,0,0,0.08);
            --primary: #667eea;
            --primary-dark: #5a67d8;
            --secondary: #764ba2;
            --success: #48bb78;
            --danger: #f56565;
        }

        .filters {
            background: var(--white);
            padding: 20px;
            border-radius: var(--radius-lg);
            margin-bottom: 24px;
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            box-shadow: var(--shadow-sm);
        }

        .filter-group {
            flex: 1;
            min-width: 200px;
        }

        .filter-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 500;
            color: var(--gray-600);
        }

        .filter-group select {
            width: 100%;
            padding: 10px 14px;
            border: 2px solid var(--gray-200);
            border-radius: var(--radius);
            font-size: 14px;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
        }

        .transactions-container {
            background: var(--white);
            padding: 24px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
        }

        .btn-primary {
            padding: 10px 20px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            border-radius: var(--radius);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .modal.show {
            display: flex;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            width: 90%;
            max-width: 550px;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideUp 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }

        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .modal-header {
            padding: 25px 30px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h2 {
            font-size: 22px;
            font-weight: 700;
            color: #2d3748;
        }

        .close-modal {
            width: 35px; height: 35px;
            border: none;
            background: #f7fafc;
            border-radius: 50%;
            font-size: 22px;
            cursor: pointer;
            color: #718096;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .close-modal:hover {
            background: var(--danger);
            color: white;
        }

        .modal-body {
            padding: 25px 30px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 11px 16px;
            border: 2px solid #e2e8f0;
            border-radius: var(--radius);
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            transition: border-color 0.3s ease;
            background: #f7fafc;
            box-sizing: border-box;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .modal-footer {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            margin-top: 10px;
        }

        .btn-save {
            padding: 11px 28px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            border-radius: var(--radius);
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102,126,234,0.5);
        }

        .btn-cancel {
            padding: 11px 28px;
            background: #f7fafc;
            color: #2d3748;
            border: none;
            border-radius: var(--radius);
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
        }

        .btn-cancel:hover { background: #e2e8f0; }
    </style>
</head>
<body class="app-page">
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <span class="logo-icon">💰</span>
                    <span class="logo-text">ExpenseTracker</span>
                </div>
            </div>

            <nav class="sidebar-nav">
                <a href="../dashboard.html" class="nav-item">
                    <span class="nav-icon">📊</span>
                    <span class="nav-text">Dashboard</span>
                </a>
                <a href="expenses.php" class="nav-item active">
                    <span class="nav-icon">💸</span>
                    <span class="nav-text">Transactions</span>
                </a>
                <a href="add_expenses.php" class="nav-item">
                    <span class="nav-icon">➕</span>
                    <span class="nav-text">Add Transaction</span>
                </a>
                <a href="budget.php" class="nav-item">
    <span class="nav-icon">🎯</span>
    <span class="nav-text">Budget</span>
</a>

                <a href="#" class="nav-item" onclick="logout()">
                    <span class="nav-icon">🚪</span>
                    <span class="nav-text">Logout</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="page-header">
                <div class="header-left">
                    <h1>All Transactions</h1>
                    <p>View and manage your transactions</p>
                </div>
                <div class="header-right">
                    <a href="add_expenses.php" class="btn-primary">+ Add New</a>
                </div>
            </header>

            <!-- Filters -->
            <div class="filters">
                <div class="filter-group">
                    <label>Transaction Type</label>
                    <select id="filterType" onchange="loadTransactions()">
                        <option value="all">All Transactions</option>
                        <option value="income">Income Only</option>
                        <option value="expense">Expense Only</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Category</label>
                    <select id="filterCategory" onchange="loadTransactions()">
                        <option value="all">All Categories</option>
                    </select>
                </div>
            </div>

            <!-- Transactions List -->
            <div class="transactions-container">
                <div id="transactionsTableBody">
                    <div style="text-align:center;padding:40px;color:#718096;">Loading transactions...</div>
                </div>
            </div>
        </main>
    </div>

    <!-- Edit Transaction Modal -->
    <div class="modal" id="expenseModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Edit Transaction</h2>
                <button class="close-modal" onclick="closeModal()">×</button>
            </div>
            <form id="expenseForm" onsubmit="handleFormSubmit(event)">
                <div class="modal-body">
                    <input type="hidden" id="transactionId" name="transaction_id">

                    <div class="form-group">
                        <label>Transaction Type</label>
                        <select id="transactionType" name="transaction_type" onchange="populateCategoryDropdown(this.value)">
                            <option value="expense">Expense</option>
                            <option value="income">Income</option>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Amount (₹) *</label>
                            <input type="number" id="amount" name="amount" step="0.01" min="0.01" required placeholder="0.00">
                        </div>
                        <div class="form-group">
                            <label>Date *</label>
                            <input type="date" id="transactionDate" name="transaction_date" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Category</label>
                        <select id="category" name="category_id">
                            <option value="">Select Category</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Payment Method</label>
                        <select id="paymentMethod" name="payment_method">
                            <option value="cash">Cash</option>
                            <option value="card">Debit/Credit Card</option>
                            <option value="upi">UPI</option>
                            <option value="netbanking">Net Banking</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea id="description" name="description" placeholder="Add a note..."></textarea>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                        <button type="submit" class="btn-save">Update Transaction</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="../js/dashboard.js"></script>
    <script>
        // Load page data
        loadTransactions();
        loadCategoryFilter();

        function loadCategoryFilter() {
            fetch('/personal_expense_tracker/php/get_categories.php', {
                credentials: 'include'
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) return;
                const select = document.getElementById('filterCategory');
                select.innerHTML = '<option value="all">All Categories</option>';
                data.data.categories.forEach(cat => {
                    select.innerHTML += `<option value="${cat.category_id}">${cat.category_name}</option>`;
                });
            })
            .catch(error => console.error('Error loading categories:', error));
        }

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                fetch('../logout.php', { credentials: 'include' })
                    .then(() => {
                        window.location.href = '/personal_expense_tracker/login.html';
                    });
            }
        }
    </script>
</body>
</html>