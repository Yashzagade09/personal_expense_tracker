-- ============================================
-- PERSONAL EXPENSE TRACKER - DATABASE SCHEMA
-- ============================================

-- Drop existing tables if they exist (for fresh start)
DROP TABLE IF EXISTS recurring_expenses CASCADE;
DROP TABLE IF EXISTS transactions CASCADE;
DROP TABLE IF EXISTS budgets CASCADE;
DROP TABLE IF EXISTS categories CASCADE;
DROP TABLE IF EXISTS users CASCADE;

-- ============================================
-- TABLE 1: USERS
-- ============================================
CREATE TABLE users (
    user_id SERIAL PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- TABLE 2: CATEGORIES
-- ============================================
CREATE TABLE categories (
    category_id SERIAL PRIMARY KEY,
    user_id INTEGER REFERENCES users(user_id) ON DELETE CASCADE,
    category_name VARCHAR(50) NOT NULL,
    category_type VARCHAR(10) CHECK (category_type IN ('income', 'expense')) NOT NULL,
    is_default BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- TABLE 3: TRANSACTIONS (Income & Expenses)
-- ============================================
CREATE TABLE transactions (
    transaction_id SERIAL PRIMARY KEY,
    user_id INTEGER REFERENCES users(user_id) ON DELETE CASCADE NOT NULL,
    category_id INTEGER REFERENCES categories(category_id) ON DELETE SET NULL,
    amount DECIMAL(10, 2) NOT NULL CHECK (amount > 0),
    transaction_type VARCHAR(10) CHECK (transaction_type IN ('income', 'expense')) NOT NULL,
    description TEXT,
    transaction_date DATE NOT NULL,
    payment_method VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- TABLE 4: BUDGETS (Total Monthly Budget)
-- ============================================
CREATE TABLE budgets (
    budget_id SERIAL PRIMARY KEY,
    user_id INTEGER REFERENCES users(user_id) ON DELETE CASCADE NOT NULL,
    budget_amount DECIMAL(10, 2) NOT NULL CHECK (budget_amount > 0),
    month INTEGER CHECK (month BETWEEN 1 AND 12) NOT NULL,
    year INTEGER NOT NULL,
    alert_enabled BOOLEAN DEFAULT TRUE,
    alert_threshold INTEGER DEFAULT 80, -- Alert when 80% of budget used
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(user_id, month, year)
);

-- ============================================
-- TABLE 5: RECURRING EXPENSES
-- ============================================
CREATE TABLE recurring_expenses (
    recurring_id SERIAL PRIMARY KEY,
    user_id INTEGER REFERENCES users(user_id) ON DELETE CASCADE NOT NULL,
    category_id INTEGER REFERENCES categories(category_id) ON DELETE SET NULL,
    amount DECIMAL(10, 2) NOT NULL CHECK (amount > 0),
    description TEXT,
    frequency VARCHAR(20) CHECK (frequency IN ('daily', 'weekly', 'monthly', 'yearly')) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE,
    is_active BOOLEAN DEFAULT TRUE,
    last_generated_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- INSERT DEFAULT CATEGORIES
-- ============================================

-- Default Expense Categories
INSERT INTO categories (user_id, category_name, category_type, is_default) VALUES
(NULL, 'Food & Dining', 'expense', TRUE),
(NULL, 'Transportation', 'expense', TRUE),
(NULL, 'Bills & Utilities', 'expense', TRUE),
(NULL, 'Shopping', 'expense', TRUE),
(NULL, 'Entertainment', 'expense', TRUE),
(NULL, 'Healthcare', 'expense', TRUE),
(NULL, 'Education', 'expense', TRUE),
(NULL, 'Rent', 'expense', TRUE),
(NULL, 'Others', 'expense', TRUE);

-- Default Income Categories
INSERT INTO categories (user_id, category_name, category_type, is_default) VALUES
(NULL, 'Salary', 'income', TRUE),
(NULL, 'Freelance', 'income', TRUE),
(NULL, 'Business', 'income', TRUE),
(NULL, 'Investment', 'income', TRUE),
(NULL, 'Gift', 'income', TRUE),
(NULL, 'Others', 'income', TRUE);

-- ============================================
-- CREATE INDEXES FOR BETTER PERFORMANCE
-- ============================================

-- Index on user_id for faster queries
CREATE INDEX idx_transactions_user_id ON transactions(user_id);
CREATE INDEX idx_transactions_date ON transactions(transaction_date);
CREATE INDEX idx_transactions_type ON transactions(transaction_type);
CREATE INDEX idx_categories_user_id ON categories(user_id);
CREATE INDEX idx_budgets_user_id ON budgets(user_id);
CREATE INDEX idx_recurring_user_id ON recurring_expenses(user_id);

-- ============================================
-- CREATE VIEWS FOR COMMON QUERIES
-- ============================================

-- View: Monthly Summary per User
CREATE VIEW monthly_summary AS
SELECT 
    t.user_id,
    EXTRACT(YEAR FROM t.transaction_date) AS year,
    EXTRACT(MONTH FROM t.transaction_date) AS month,
    SUM(CASE WHEN t.transaction_type = 'income' THEN t.amount ELSE 0 END) AS total_income,
    SUM(CASE WHEN t.transaction_type = 'expense' THEN t.amount ELSE 0 END) AS total_expense,
    SUM(CASE WHEN t.transaction_type = 'income' THEN t.amount ELSE -t.amount END) AS balance
FROM transactions t
GROUP BY t.user_id, EXTRACT(YEAR FROM t.transaction_date), EXTRACT(MONTH FROM t.transaction_date);

-- View: Category-wise Expense Summary
CREATE VIEW category_expense_summary AS
SELECT 
    t.user_id,
    c.category_name,
    EXTRACT(YEAR FROM t.transaction_date) AS year,
    EXTRACT(MONTH FROM t.transaction_date) AS month,
    SUM(t.amount) AS total_amount,
    COUNT(*) AS transaction_count
FROM transactions t
JOIN categories c ON t.category_id = c.category_id
WHERE t.transaction_type = 'expense'
GROUP BY t.user_id, c.category_name, EXTRACT(YEAR FROM t.transaction_date), EXTRACT(MONTH FROM t.transaction_date);

-- ============================================
-- USEFUL FUNCTIONS
-- ============================================

-- Function to check if budget exceeded
CREATE OR REPLACE FUNCTION check_budget_alert(p_user_id INTEGER, p_month INTEGER, p_year INTEGER)
RETURNS TABLE(budget_amount DECIMAL, spent_amount DECIMAL, percentage_used DECIMAL, alert_triggered BOOLEAN) AS $$
BEGIN
    RETURN QUERY
    SELECT 
        b.budget_amount,
        COALESCE(SUM(t.amount), 0) AS spent_amount,
        ROUND((COALESCE(SUM(t.amount), 0) / b.budget_amount * 100), 2) AS percentage_used,
        CASE 
            WHEN (COALESCE(SUM(t.amount), 0) / b.budget_amount * 100) >= b.alert_threshold 
            THEN TRUE 
            ELSE FALSE 
        END AS alert_triggered
    FROM budgets b
    LEFT JOIN transactions t ON t.user_id = b.user_id 
        AND EXTRACT(MONTH FROM t.transaction_date) = b.month
        AND EXTRACT(YEAR FROM t.transaction_date) = b.year
        AND t.transaction_type = 'expense'
    WHERE b.user_id = p_user_id 
        AND b.month = p_month 
        AND b.year = p_year
    GROUP BY b.budget_amount, b.alert_threshold;
END;
$$ LANGUAGE plpgsql;

-- ============================================
-- SAMPLE DATA FOR TESTING (Optional)
-- ============================================

-- Insert a test user
INSERT INTO users (username, email, password_hash, full_name) VALUES
('testuser', 'test@example.com', '$2y$10$abcdefghijklmnopqrstuvwxyz123456789', 'Test User');

-- Get the user_id of test user
DO $$
DECLARE
    v_user_id INTEGER;
BEGIN
    SELECT user_id INTO v_user_id FROM users WHERE username = 'testuser';
    
    -- Insert some test transactions
    INSERT INTO transactions (user_id, category_id, amount, transaction_type, description, transaction_date) VALUES
    (v_user_id, 1, 50.00, 'expense', 'Lunch at restaurant', CURRENT_DATE),
    (v_user_id, 2, 20.00, 'expense', 'Uber ride', CURRENT_DATE - 1),
    (v_user_id, 10, 3000.00, 'income', 'Monthly salary', CURRENT_DATE - 2);
    
    -- Insert a test budget
    INSERT INTO budgets (user_id, budget_amount, month, year) VALUES
    (v_user_id, 5000.00, EXTRACT(MONTH FROM CURRENT_DATE), EXTRACT(YEAR FROM CURRENT_DATE));
    
    -- Insert a recurring expense
    INSERT INTO recurring_expenses (user_id, category_id, amount, description, frequency, start_date) VALUES
    (v_user_id, 8, 1500.00, 'Monthly rent', 'monthly', CURRENT_DATE);
END $$;

-- ============================================
-- GRANT PERMISSIONS (if needed)
-- ============================================

-- Grant all privileges to your user
GRANT ALL PRIVILEGES ON ALL TABLES IN SCHEMA public TO expense_user;
GRANT ALL PRIVILEGES ON ALL SEQUENCES IN SCHEMA public TO expense_user;
GRANT ALL PRIVILEGES ON ALL FUNCTIONS IN SCHEMA public TO expense_user;

-- ============================================
-- VERIFICATION QUERIES
-- ============================================

-- Check all tables
SELECT table_name FROM information_schema.tables WHERE table_schema = 'public' ORDER BY table_name;

-- Check sample data
SELECT * FROM users;
SELECT * FROM categories WHERE is_default = TRUE;
SELECT * FROM transactions;
SELECT * FROM budgets;

-- ============================================
-- END OF SCHEMA
-- ============================================
