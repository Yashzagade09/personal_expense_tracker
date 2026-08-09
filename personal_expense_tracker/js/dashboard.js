// ==========================================
// DASHBOARD JAVASCRIPT - FIXED WITH CREDENTIALS
// ==========================================

let currentEditId = null;
let categories = [];

// API endpoints
const API = {
    createTransaction: '/personal_expense_tracker/php/create_transaction.php',
    readTransactions: '/personal_expense_tracker/php/read_transactions.php',
    readTransaction: '/personal_expense_tracker/php/read_transaction.php',
    updateTransaction: '/personal_expense_tracker/php/update_transaction.php',
    deleteTransaction: '/personal_expense_tracker/php/delete_transaction.php',
    getSummary: '/personal_expense_tracker/php/get_summary.php',
    getCategories: '/personal_expense_tracker/php/get_categories.php',
    getUser: '/personal_expense_tracker/php/get_user.php'
};

// Initialize dashboard on page load
document.addEventListener('DOMContentLoaded', () => {
    loadUserInfo();
    loadCategories();
    loadSummary();
    loadTransactions();
    setupEventListeners();
    setDefaultDate();
});

// Load user information
async function loadUserInfo() {
    try {
        const response = await fetch(API.getUser, {
            credentials: 'include'
        });
        const data = await response.json();

        if (data.success) {
            const userName = document.getElementById('userName');
            const userInitial = document.getElementById('userInitial');

            if (userName) userName.textContent = data.user.full_name || data.user.username;
            if (userInitial) userInitial.textContent = (data.user.full_name || data.user.username).charAt(0).toUpperCase();
        }
    } catch (error) {
        console.error('Error loading user info:', error);
    }
}

// Load categories
async function loadCategories(type = null) {
    try {
        let url = API.getCategories;
        if (type) url += `?type=${type}`;

        const response = await fetch(url, {
            credentials: 'include'
        });
        const data = await response.json();

        if (data.success) {
            categories = data.data.categories;
            populateCategoryDropdown(type || 'expense');
        }
    } catch (error) {
        console.error('Error loading categories:', error);
    }
}

// Populate category dropdown based on transaction type
function populateCategoryDropdown(type = 'expense') {
    const categorySelect = document.getElementById('category');
    if (!categorySelect) return;

    categorySelect.innerHTML = '<option value="">Select Category</option>';

    const filteredCategories = categories.filter(cat => cat.category_type === type);

    filteredCategories.forEach(category => {
        const option = document.createElement('option');
        option.value = category.category_id;
        option.textContent = category.category_name;
        categorySelect.appendChild(option);
    });
}

// Load summary statistics
async function loadSummary() {
    try {
        const response = await fetch(API.getSummary, {
            credentials: 'include'
        });
        const data = await response.json();

        if (data.success) {
            const summary = data.data.summary;
            const budget = data.data.budget;

            // Update stat cards - handle both possible ID names
            const totalIncome = document.getElementById('totalIncome');
            const totalExpense = document.getElementById('totalExpense');
            const balance = document.getElementById('balance') || document.getElementById('totalBalance');
            const budgetStatus = document.getElementById('budgetStatus') || document.getElementById('budgetLeft');
            const budgetFooter = document.getElementById('budgetFooter');

            if (totalIncome) totalIncome.textContent = `₹${formatNumber(summary.total_income)}`;
            if (totalExpense) totalExpense.textContent = `₹${formatNumber(summary.total_expense)}`;
            if (balance) balance.textContent = `₹${formatNumber(summary.balance)}`;

            if (budgetStatus) {
                if (budget.amount > 0) {
                    budgetStatus.textContent = `${budget.percentage_used}%`;
                    if (budgetFooter) budgetFooter.textContent = `₹${formatNumber(budget.remaining)} remaining`;
                } else {
                    budgetStatus.textContent = '--';
                    if (budgetFooter) budgetFooter.textContent = 'Set a budget';
                }
            }

            // Show alert if budget exceeded
            if (budget.alert_triggered) {
                showNotification(`Warning: You've used ${budget.percentage_used}% of your budget!`, 'warning');
            }
        }
    } catch (error) {
        console.error('Error loading summary:', error);
    }
}

// Load transactions
async function loadTransactions(limit = 50, filters = {}) {
    try {
        // Get filter values from page if they exist
        const filterType = document.getElementById('filterType');
        const filterCategory = document.getElementById('filterCategory');

        const params = new URLSearchParams({ limit: limit });

        if (filterType && filterType.value !== 'all') {
            params.append('type', filterType.value);
        }
        if (filterCategory && filterCategory.value !== 'all') {
            params.append('category_id', filterCategory.value);
        }

        // Merge any passed filters
        Object.keys(filters).forEach(key => params.append(key, filters[key]));

        const response = await fetch(`${API.readTransactions}?${params}`, {
            credentials: 'include'
        });
        const data = await response.json();

        if (data.success) {
            displayTransactions(data.data.transactions);
        }
    } catch (error) {
        console.error('Error loading transactions:', error);
    }
}

// Display transactions in table
function displayTransactions(transactions) {
    const tbody = document.getElementById('transactionsTableBody');
    if (!tbody) return;

    if (transactions.length === 0) {
        tbody.innerHTML = '<div class="no-data" style="text-align:center;padding:40px;color:#718096;">No transactions found.</div>';
        return;
    }

    tbody.innerHTML = transactions.map(t => `
        <div class="transaction-item" style="display:flex;align-items:center;justify-content:space-between;padding:16px 0;border-bottom:1px solid #e2e8f0;">
            <div style="display:flex;align-items:center;gap:16px;flex:1;">
                <div style="width:42px;height:42px;border-radius:10px;background:${t.transaction_type === 'income' ? 'rgba(72,187,120,0.1)' : 'rgba(245,101,101,0.1)'};display:flex;align-items:center;justify-content:center;font-size:20px;">
                    ${t.transaction_type === 'income' ? '💰' : '💸'}
                </div>
                <div>
                    <div style="font-weight:500;color:#2d3748;">${escapeHtml(t.description || 'No description')}</div>
                    <div style="font-size:13px;color:#718096;">${escapeHtml(t.category_name || 'Uncategorized')} • ${formatDate(t.transaction_date)}</div>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:16px;">
                <div style="font-weight:600;font-size:16px;color:${t.transaction_type === 'income' ? '#48bb78' : '#f56565'};">
                    ${t.transaction_type === 'income' ? '+' : '-'}₹${formatNumber(t.amount)}
                </div>
                <span style="padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;background:${t.transaction_type === 'income' ? 'rgba(72,187,120,0.1)' : 'rgba(245,101,101,0.1)'};color:${t.transaction_type === 'income' ? '#48bb78' : '#f56565'};">
                    ${t.transaction_type.charAt(0).toUpperCase() + t.transaction_type.slice(1)}
                </span>
                <button class="action-btn edit" onclick="editTransaction(${t.transaction_id})" title="Edit" style="padding:6px 10px;border:none;background:transparent;cursor:pointer;border-radius:5px;color:#4299e1;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                </button>
                <button class="action-btn delete" onclick="deleteTransaction(${t.transaction_id})" title="Delete" style="padding:6px 10px;border:none;background:transparent;cursor:pointer;border-radius:5px;color:#f56565;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                </button>
            </div>
        </div>
    `).join('');
}

// Setup event listeners
function setupEventListeners() {
    const addExpenseBtn = document.getElementById('addExpenseBtn');
    if (addExpenseBtn) addExpenseBtn.addEventListener('click', openAddModal);

    const closeBtn = document.querySelector('.close-modal');
    const cancelBtn = document.getElementById('cancelBtn');

    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (cancelBtn) cancelBtn.addEventListener('click', closeModal);

    const modal = document.getElementById('expenseModal');
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
    }

    const typeSelect = document.getElementById('transactionType');
    if (typeSelect) {
        typeSelect.addEventListener('change', (e) => {
            populateCategoryDropdown(e.target.value);
        });
    }

    const expenseForm = document.getElementById('expenseForm');
    if (expenseForm) expenseForm.addEventListener('submit', handleFormSubmit);
}

// Open add modal
function openAddModal() {
    currentEditId = null;
    const modalTitle = document.getElementById('modalTitle');
    const expenseForm = document.getElementById('expenseForm');
    const transactionId = document.getElementById('transactionId');

    if (modalTitle) modalTitle.textContent = 'Add Transaction';
    if (expenseForm) expenseForm.reset();
    if (transactionId) transactionId.value = '';
    populateCategoryDropdown('expense');
    setDefaultDate();
    showModal();
}

// Edit transaction
async function editTransaction(id) {
    try {
        const response = await fetch(`${API.readTransaction}?id=${id}`, {
            credentials: 'include'
        });
        const data = await response.json();

        if (data.success) {
            const transaction = data.data.transaction;
            currentEditId = id;

            document.getElementById('modalTitle').textContent = 'Edit Transaction';
            document.getElementById('transactionId').value = id;
            document.getElementById('transactionType').value = transaction.transaction_type;
            document.getElementById('amount').value = transaction.amount;
            document.getElementById('transactionDate').value = transaction.transaction_date;
            document.getElementById('description').value = transaction.description || '';
            document.getElementById('paymentMethod').value = transaction.payment_method || 'cash';

            // Load categories first then set selected value
            await loadCategories(transaction.transaction_type);
            document.getElementById('category').value = transaction.category_id || '';

            showModal();
        } else {
            showNotification(data.message || 'Failed to load transaction', 'error');
        }
    } catch (error) {
        console.error('Error loading transaction:', error);
        showNotification('An error occurred while loading transaction', 'error');
    }
}

// Delete transaction
async function deleteTransaction(id) {
    if (!confirm('Are you sure you want to delete this transaction?')) return;

    try {
        const response = await fetch(`${API.deleteTransaction}?id=${id}`, {
            method: 'POST',
            credentials: 'include'
        });

        const data = await response.json();

        if (data.success) {
            showNotification(data.message, 'success');
            loadSummary();
            loadTransactions();
        } else {
            showNotification(data.message || 'Failed to delete transaction', 'error');
        }
    } catch (error) {
        console.error('Error deleting transaction:', error);
        showNotification('An error occurred while deleting', 'error');
    }
}

// Handle form submission (CREATE or UPDATE)
async function handleFormSubmit(e) {
    e.preventDefault();

    const formData = new FormData(e.target);
    const transactionId = document.getElementById('transactionId').value;

    let url = API.createTransaction;

    if (transactionId) {
        url = API.updateTransaction;
        formData.append('transaction_id', transactionId);
    }

    try {
        const response = await fetch(url, {
            method: 'POST',
            credentials: 'include',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            showNotification(data.message, 'success');
            closeModal();
            loadSummary();
            loadTransactions();
        } else {
            showNotification(data.message || 'Failed to save transaction', 'error');
        }
    } catch (error) {
        console.error('Error saving transaction:', error);
        showNotification('An error occurred while saving', 'error');
    }
}

// Show modal
function showModal() {
    const modal = document.getElementById('expenseModal');
    if (modal) modal.classList.add('show');
}

// Close modal
function closeModal() {
    const modal = document.getElementById('expenseModal');
    if (modal) modal.classList.remove('show');
    const expenseForm = document.getElementById('expenseForm');
    if (expenseForm) expenseForm.reset();
    currentEditId = null;
}

// Set default date to today
function setDefaultDate() {
    const dateInput = document.getElementById('transactionDate');
    if (dateInput && !dateInput.value) {
        dateInput.value = new Date().toISOString().split('T')[0];
    }
}

// Check authentication
function checkAuth() {
    fetch(API.getUser, { credentials: 'include' })
        .then(res => res.json())
        .then(data => {
            if (!data.success) {
                window.location.href = '/personal_expense_tracker/login.html';
            }
        })
        .catch(() => {
            window.location.href = '/personal_expense_tracker/login.html';
        });
}

// Utility functions
function formatNumber(num) {
    return parseFloat(num).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

function formatDate(dateString) {
    const date = new Date(dateString);
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    return date.toLocaleDateString('en-IN', options);
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;

    let bgColor = '#4299e1';
    if (type === 'success') bgColor = '#48bb78';
    if (type === 'error') bgColor = '#f56565';
    if (type === 'warning') bgColor = '#ed8936';

    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: ${bgColor};
        color: white;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        z-index: 10000;
        animation: slideInRight 0.3s ease;
        max-width: 350px;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
    `;
    notification.textContent = message;

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
    .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center; }
    .modal.show { display: flex; }
    .modal-content { background: white; border-radius: 20px; width: 90%; max-width: 550px; max-height: 90vh; overflow-y: auto; }
    .modal-header { padding: 25px 30px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; }
    .modal-header h2 { font-size: 22px; font-weight: 700; color: #2d3748; }
    .close-modal { width: 35px; height: 35px; border: none; background: #f7fafc; border-radius: 50%; font-size: 20px; cursor: pointer; color: #718096; }
    .close-modal:hover { background: #f56565; color: white; }
    .modal-content form { padding: 25px 30px; }
    .modal-footer { display: flex; gap: 12px; justify-content: flex-end; padding-top: 20px; border-top: 1px solid #e2e8f0; margin-top: 10px; }
`;
document.head.appendChild(style);