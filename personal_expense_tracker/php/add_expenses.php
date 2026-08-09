<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Transaction - Expense Tracker</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: var(--white);
            padding: 32px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
        }
        
        .form-title {
            font-size: 24px;
            margin-bottom: 24px;
            color: var(--gray-900);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--gray-700);
            font-size: 14px;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--gray-200);
            border-radius: var(--radius);
            font-size: 15px;
            font-family: inherit;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .type-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .type-option {
            padding: 16px;
            border: 2px solid var(--gray-200);
            border-radius: var(--radius);
            cursor: pointer;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .type-option.active {
            border-color: var(--primary);
            background: rgba(99, 102, 241, 0.1);
        }
        
        .type-option.income.active {
            border-color: var(--success);
            background: rgba(16, 185, 129, 0.1);
        }
        
        .type-option.expense.active {
            border-color: var(--danger);
            background: rgba(239, 68, 68, 0.1);
        }
        
        .type-option:hover {
            background: var(--gray-50);
        }
        
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            color: var(--white);
            border: none;
            border-radius: var(--radius);
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-submit:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        
        .success-message, .error-message {
            padding: 12px 16px;
            border-radius: var(--radius);
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .success-message {
            background: #efe;
            border: 1px solid var(--success);
            color: var(--success);
        }
        
        .error-message {
            background: #fee;
            border: 1px solid var(--danger);
            color: var(--danger);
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
                <a href="add_expenses.php" class="nav-item active">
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
                    <h1>Add Transaction</h1>
                    <p>Record your income or expense</p>
                </div>
            </header>

            <div class="form-container">
                <div id="message"></div>
                
                <form id="transactionForm" onsubmit="return handleSubmit(event)">
                    <div class="type-selector">
                        <div class="type-option income" onclick="selectType('income')">
                            <div style="font-size: 32px;">💰</div>
                            <div style="font-weight: 600; margin-top: 8px;">Income</div>
                        </div>
                        <div class="type-option expense active" onclick="selectType('expense')">
                            <div style="font-size: 32px;">💸</div>
                            <div style="font-weight: 600; margin-top: 8px;">Expense</div>
                        </div>
                    </div>
                    <input type="hidden" id="transaction_type" name="transaction_type" value="expense">
                    
                    <div class="form-group">
                        <label for="amount">Amount *</label>
                        <input type="number" id="amount" name="amount" step="0.01" min="0" placeholder="₹ 0.00" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select id="category" name="category" required>
                            <option value="">Select Category</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" placeholder="Add a note about this transaction..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="transaction_date">Date *</label>
                        <input type="date" id="transaction_date" name="transaction_date" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="payment_method">Payment Method</label>
                        <select id="payment_method" name="payment_method">
                            <option value="">Select Method</option>
                            <option value="cash">Cash</option>
                            <option value="card">Debit/Credit Card</option>
                            <option value="upi">UPI</option>
                            <option value="netbanking">Net Banking</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn-submit">Add Transaction</button>
                </form>
            </div>
        </main>
    </div>
     <script src="../js/dashboard.js"></script>
    <script>
       
        
       document.getElementById('transaction_date').valueAsDate = new Date();
loadCategories('expense');

let currentType = 'expense';

function selectType(type) {
    currentType = type;
    document.getElementById('transaction_type').value = type;
    document.querySelectorAll('.type-option').forEach(el => el.classList.remove('active'));
    document.querySelector(`.type-option.${type}`).classList.add('active');
    loadCategories(type);
}

function handleSubmit(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    fetch('create_transaction.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('success', data.message);
            e.target.reset();
            document.getElementById('transaction_date').valueAsDate = new Date();
            document.getElementById('transaction_type').value = currentType;
            loadCategories(currentType);
        } else {
            showMessage('error', data.message);
        }
    })
    .catch(error => {
        showMessage('error', 'An error occurred. Please try again.');
    });
}

function showMessage(type, message) {
    const messageDiv = document.getElementById('message');
    messageDiv.className = type === 'success' ? 'success-message' : 'error-message';
    messageDiv.textContent = message;
    messageDiv.style.display = 'block';
    setTimeout(() => { messageDiv.style.display = 'none'; }, 5000);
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