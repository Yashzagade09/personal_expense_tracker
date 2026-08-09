<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget - Expense Tracker</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --white: #ffffff;
            --primary: #667eea;
            --primary-dark: #5a67d8;
            --secondary: #764ba2;
            --success: #48bb78;
            --danger: #f56565;
            --warning: #ed8936;
            --gray: #718096;
            --dark: #2d3748;
            --border: #e2e8f0;
            --light: #f7fafc;
            --radius: 12px;
            --radius-lg: 16px;
            --shadow: 0 2px 12px rgba(0,0,0,0.08);
        }

        .page-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            align-items: start;
        }

        .card {
            background: white;
            border-radius: var(--radius-lg);
            padding: 28px;
            box-shadow: var(--shadow);
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 6px;
        }

        .card-subtitle {
            font-size: 13px;
            color: var(--gray);
            margin-bottom: 24px;
        }

        /* Month Selector */
        .month-selector {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            border-radius: var(--radius-lg);
            padding: 16px 24px;
            box-shadow: var(--shadow);
            margin-bottom: 24px;
        }

        .month-selector label {
            font-weight: 600;
            color: var(--dark);
            font-size: 14px;
            white-space: nowrap;
        }

        .month-selector select {
            padding: 8px 14px;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
        }

        .month-selector select:focus {
            outline: none;
            border-color: var(--primary);
        }

        /* Status Card */
        .status-card {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border-radius: var(--radius-lg);
            padding: 28px;
            box-shadow: var(--shadow);
            margin-bottom: 24px;
        }

        .status-card .month-label {
            font-size: 13px;
            opacity: 0.85;
            margin-bottom: 6px;
        }

        .status-card .budget-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .status-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }

        .status-item {
            background: rgba(255,255,255,0.15);
            border-radius: 10px;
            padding: 14px;
            text-align: center;
        }

        .status-item .label {
            font-size: 11px;
            opacity: 0.85;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-item .value {
            font-size: 20px;
            font-weight: 700;
        }

        /* Progress Bar */
        .progress-section { margin-top: 4px; }

        .progress-label {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            opacity: 0.9;
            margin-bottom: 8px;
        }

        .progress-bar-bg {
            background: rgba(255,255,255,0.25);
            border-radius: 100px;
            height: 12px;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            border-radius: 100px;
            background: white;
            transition: width 0.6s ease;
            position: relative;
        }

        .progress-bar-fill.danger { background: #fed7d7; }
        .progress-bar-fill.warning { background: #fefcbf; }

        .no-budget-msg {
            text-align: center;
            padding: 20px 0 10px;
            opacity: 0.85;
            font-size: 14px;
        }

        /* Form */
        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 11px 16px;
            border: 2px solid var(--border);
            border-radius: var(--radius);
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            background: var(--light);
            transition: border-color 0.3s;
            box-sizing: border-box;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
        }

        .form-group .hint {
            font-size: 12px;
            color: var(--gray);
            margin-top: 5px;
        }

        .toggle-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            background: var(--light);
            border-radius: var(--radius);
            border: 2px solid var(--border);
        }

        .toggle-row .toggle-label {
            font-size: 14px;
            color: var(--dark);
            font-weight: 500;
        }

        .toggle-row .toggle-sub {
            font-size: 12px;
            color: var(--gray);
            margin-top: 2px;
        }

        /* Toggle Switch */
        .switch {
            position: relative;
            display: inline-block;
            width: 46px;
            height: 26px;
            flex-shrink: 0;
        }

        .switch input { opacity: 0; width: 0; height: 0; }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0; left: 0; right: 0; bottom: 0;
            background: #cbd5e0;
            border-radius: 34px;
            transition: 0.3s;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 20px; width: 20px;
            left: 3px; bottom: 3px;
            background: white;
            border-radius: 50%;
            transition: 0.3s;
        }

        input:checked + .slider { background: var(--primary); }
        input:checked + .slider:before { transform: translateX(20px); }

        .btn-save {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            border-radius: var(--radius);
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            margin-top: 8px;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102,126,234,0.4);
        }

        .btn-remove {
            width: 100%;
            padding: 11px;
            background: transparent;
            color: var(--danger);
            border: 2px solid var(--danger);
            border-radius: var(--radius);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-remove:hover {
            background: var(--danger);
            color: white;
        }

        /* History */
        .history-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 0;
            border-bottom: 1px solid var(--border);
        }

        .history-item:last-child { border-bottom: none; }

        .history-month {
            font-weight: 600;
            color: var(--dark);
            font-size: 14px;
        }

        .history-sub {
            font-size: 12px;
            color: var(--gray);
            margin-top: 3px;
        }

        .history-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-good { background: rgba(72,187,120,0.1); color: var(--success); }
        .badge-warn { background: rgba(237,137,54,0.1); color: var(--warning); }
        .badge-over { background: rgba(245,101,101,0.1); color: var(--danger); }

        .alert-box {
            padding: 12px 16px;
            border-radius: var(--radius);
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 16px;
            display: none;
        }

        .alert-box.success { background: rgba(72,187,120,0.1); color: #276749; border: 1px solid rgba(72,187,120,0.3); }
        .alert-box.error   { background: rgba(245,101,101,0.1); color: #c53030; border: 1px solid rgba(245,101,101,0.3); }

        @media (max-width: 900px) {
            .page-grid { grid-template-columns: 1fr; }
            .status-grid { grid-template-columns: repeat(3, 1fr); }
        }

        @media (max-width: 500px) {
            .status-grid { grid-template-columns: 1fr 1fr; }
        }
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
            <a href="expenses.php" class="nav-item">
                <span class="nav-icon">💸</span>
                <span class="nav-text">Transactions</span>
            </a>
            <a href="add_expenses.php" class="nav-item">
                <span class="nav-icon">➕</span>
                <span class="nav-text">Add Transaction</span>
            </a>
            <a href="budget.php" class="nav-item active">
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
                <h1>Budget Manager</h1>
                <p>Set and track your monthly spending limit</p>
            </div>
        </header>

        <!-- Month Selector -->
        <div class="month-selector">
            <label>📅 Viewing:</label>
            <select id="selectMonth" onchange="loadBudget()">
                <option value="1">January</option>
                <option value="2">February</option>
                <option value="3">March</option>
                <option value="4">April</option>
                <option value="5">May</option>
                <option value="6">June</option>
                <option value="7">July</option>
                <option value="8">August</option>
                <option value="9">September</option>
                <option value="10">October</option>
                <option value="11">November</option>
                <option value="12">December</option>
            </select>
            <select id="selectYear" onchange="loadBudget()">
                <option value="2024">2024</option>
                <option value="2025">2025</option>
                <option value="2026">2026</option>
                <option value="2027">2027</option>
            </select>
        </div>

        <!-- Budget Status Card -->
        <div class="status-card" id="statusCard">
            <div class="month-label" id="statusMonthLabel">Loading...</div>
            <div class="budget-title" id="statusTitle">Budget Status</div>
            <div id="statusContent">
                <div class="no-budget-msg">No budget set for this month yet.</div>
            </div>
        </div>

        <!-- Two Column Grid -->
        <div class="page-grid">

            <!-- Set Budget Form -->
            <div class="card">
                <div class="card-title">🎯 Set Monthly Budget</div>
                <div class="card-subtitle">Configure your spending limit for the selected month</div>

                <div class="alert-box" id="alertBox"></div>

                <form id="budgetForm" onsubmit="saveBudget(event)">
                    <div class="form-group">
                        <label>Budget Amount (₹) *</label>
                        <input type="number" id="budgetAmount" name="budget_amount"
                               min="1" step="0.01" placeholder="e.g. 10000" required>
                        <div class="hint">Total amount you plan to spend this month</div>
                    </div>

                    <div class="form-group">
                        <label>Alert Threshold (%)</label>
                        <select id="alertThreshold" name="alert_threshold">
                            <option value="50">50% — Halfway warning</option>
                            <option value="70">70% — Early warning</option>
                            <option value="80" selected>80% — Standard warning</option>
                            <option value="90">90% — Late warning</option>
                            <option value="100">100% — Only when exceeded</option>
                        </select>
                        <div class="hint">Get alerted when you reach this % of your budget</div>
                    </div>

                    <div class="form-group">
                        <div class="toggle-row">
                            <div>
                                <div class="toggle-label">🔔 Enable Alerts</div>
                                <div class="toggle-sub">Show warning when threshold is reached</div>
                            </div>
                            <label class="switch">
                                <input type="checkbox" id="alertEnabled" name="alert_enabled" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn-save">💾 Save Budget</button>
                    <button type="button" class="btn-remove" id="btnRemove"
                            onclick="removeBudget()" style="display:none;">
                        🗑️ Remove Budget
                    </button>
                </form>
            </div>

            <!-- Tips & Info -->
            <div class="card">
                <div class="card-title">💡 Budgeting Tips</div>
                <div class="card-subtitle">Make the most of your budget</div>

                <div style="display:flex;flex-direction:column;gap:16px;">
                    <div style="display:flex;gap:14px;align-items:flex-start;">
                        <div style="font-size:28px;">📊</div>
                        <div>
                            <div style="font-weight:600;color:#2d3748;margin-bottom:4px;">50/30/20 Rule</div>
                            <div style="font-size:13px;color:#718096;">Spend 50% on needs, 30% on wants, and save 20% of your income every month.</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:14px;align-items:flex-start;">
                        <div style="font-size:28px;">🔔</div>
                        <div>
                            <div style="font-weight:600;color:#2d3748;margin-bottom:4px;">Set Early Alerts</div>
                            <div style="font-size:13px;color:#718096;">Setting your alert at 80% gives you time to adjust spending before you go over.</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:14px;align-items:flex-start;">
                        <div style="font-size:28px;">🔄</div>
                        <div>
                            <div style="font-weight:600;color:#2d3748;margin-bottom:4px;">Review Monthly</div>
                            <div style="font-size:13px;color:#718096;">Update your budget each month based on upcoming expenses like rent, travel, or festivals.</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:14px;align-items:flex-start;">
                        <div style="font-size:28px;">🎯</div>
                        <div>
                            <div style="font-weight:600;color:#2d3748;margin-bottom:4px;">Be Realistic</div>
                            <div style="font-size:13px;color:#718096;">Set a budget that is challenging but achievable. Too strict budgets are hard to stick to.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
   const API_BUDGET = '/personal_expense_tracker/php/budget_api.php';

    // Set current month and year on load
    window.addEventListener('DOMContentLoaded', () => {
        const now = new Date();
        document.getElementById('selectMonth').value = now.getMonth() + 1;
        document.getElementById('selectYear').value  = now.getFullYear();
        loadBudget();
    });

    function getSelectedMonth() { return document.getElementById('selectMonth').value; }
    function getSelectedYear()  { return document.getElementById('selectYear').value; }

    async function loadBudget() {
        const month = getSelectedMonth();
        const year  = getSelectedYear();

        try {
            const res  = await fetch(`${API_BUDGET}?month=${month}&year=${year}`, { credentials: 'include' });
            const data = await res.json();

            if (!data.success) { showAlert('Failed to load budget data', 'error'); return; }

            const d = data.data;
            updateStatusCard(d);
            prefillForm(d);

        } catch (e) {
            console.error(e);
            showAlert('Error loading budget', 'error');
        }
    }

    function updateStatusCard(d) {
        const monthNames = ['','January','February','March','April','May','June','July','August','September','October','November','December'];
        document.getElementById('statusMonthLabel').textContent = `${monthNames[d.month]} ${d.year}`;
        document.getElementById('statusTitle').textContent = d.budget ? 'Monthly Budget Overview' : 'No Budget Set';

        const content = document.getElementById('statusContent');

        if (!d.budget) {
            content.innerHTML = `<div class="no-budget-msg">Set a budget using the form to start tracking your spending limit.</div>`;
            return;
        }

        const pct   = Math.min(d.percentage, 100);
        const color = d.percentage >= 100 ? 'danger' : d.percentage >= 80 ? 'warning' : '';

        content.innerHTML = `
            <div class="status-grid">
                <div class="status-item">
                    <div class="label">Budget</div>
                    <div class="value">₹${formatNum(d.budget.budget_amount)}</div>
                </div>
                <div class="status-item">
                    <div class="label">Spent</div>
                    <div class="value">₹${formatNum(d.spent)}</div>
                </div>
                <div class="status-item">
                    <div class="label">${d.remaining >= 0 ? 'Remaining' : 'Over by'}</div>
                    <div class="value">₹${formatNum(Math.abs(d.remaining))}</div>
                </div>
            </div>
            <div class="progress-section">
                <div class="progress-label">
                    <span>${d.percentage}% used</span>
                    <span>${d.remaining >= 0 ? '₹' + formatNum(d.remaining) + ' left' : 'Budget exceeded!'}</span>
                </div>
                <div class="progress-bar-bg">
                    <div class="progress-bar-fill ${color}" style="width:${pct}%"></div>
                </div>
            </div>
        `;
    }

    function prefillForm(d) {
        const removeBtn = document.getElementById('btnRemove');
        if (d.budget) {
            document.getElementById('budgetAmount').value    = d.budget.budget_amount;
            document.getElementById('alertThreshold').value  = d.budget.alert_threshold;
            document.getElementById('alertEnabled').checked  = d.budget.alert_enabled == 1;
            removeBtn.style.display = 'block';
        } else {
            document.getElementById('budgetForm').reset();
            document.getElementById('alertThreshold').value = '80';
            document.getElementById('alertEnabled').checked = true;
            removeBtn.style.display = 'none';
        }
    }

    async function saveBudget(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        formData.append('month', getSelectedMonth());
        formData.append('year',  getSelectedYear());
        if (!document.getElementById('alertEnabled').checked) {
            formData.delete('alert_enabled');
        }

        try {
            const res  = await fetch(API_BUDGET, { method: 'POST', credentials: 'include', body: formData });
            const data = await res.json();

            if (data.success) {
                showAlert('✅ ' + data.message, 'success');
                loadBudget();
            } else {
                showAlert('❌ ' + data.message, 'error');
            }
        } catch (e) {
            showAlert('Error saving budget', 'error');
        }
    }

    async function removeBudget() {
        if (!confirm('Remove budget for this month?')) return;
        const month = getSelectedMonth();
        const year  = getSelectedYear();

        try {
            const res  = await fetch(API_BUDGET, {
                method: 'DELETE',
                credentials: 'include',
                body: `month=${month}&year=${year}`,
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
            });
            const data = await res.json();

            if (data.success) {
                showAlert('✅ ' + data.message, 'success');
                loadBudget();
            } else {
                showAlert('❌ ' + data.message, 'error');
            }
        } catch (e) {
            showAlert('Error removing budget', 'error');
        }
    }

    function showAlert(msg, type) {
        const box = document.getElementById('alertBox');
        box.textContent = msg;
        box.className   = `alert-box ${type}`;
        box.style.display = 'block';
        setTimeout(() => { box.style.display = 'none'; }, 4000);
    }

    function formatNum(n) {
        return parseFloat(n).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function logout() {
        if (confirm('Are you sure you want to logout?')) {
            fetch('../logout.php', { credentials: 'include' })
                .then(() => { window.location.href = '/personal_expense_tracker/login.html'; });
        }
    }
</script>
</body>
</html>