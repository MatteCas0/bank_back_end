CREATE DATABASE IF NOT EXISTS bank;
USE bank;
CREATE TABLE accounts(
	id BIGINT PRIMARY KEY AUTO_INCREMENT,
	owner_name VARCHAR(255) NOT NULL,
	currency CHAR(3) NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE transactions(
	id BIGINT PRIMARY KEY AUTO_INCREMENT,
	account_id BIGINT NOT NULL,
	type ENUM('deposit', 'withdrawal') NOT NULL,
	amount INT NOT NULL,
	description VARCHAR(255),
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

	FOREIGN KEY (account_id) REFERENCES accounts(id) ON DELETE CASCADE
);

INSERT INTO accounts (owner_name, currency) 
VALUES 
('Mario Rossi', 'EUR'),
('Anna Bianchi', 'USD');


INSERT INTO transactions (account_id, type, amount, description) VALUES
(1, 'deposit',    1500, 'Stipendio aprile 2025'),
(1, 'withdrawal',  600, 'Affitto mensile'),
(1, 'deposit',     350, 'Vendita oggetti'),
(1, 'withdrawal',  220, 'Spesa supermercato'),
(1, 'withdrawal',   90, 'Benzina e pedaggi'),
(2, 'deposit',    2800, 'Salary April'),
(2, 'withdrawal',  950, 'Rent payment'),
(2, 'deposit',     680, 'Freelance project'),
(2, 'withdrawal',  310, 'Groceries & household'),
(2, 'withdrawal',  180, 'Car fuel and maintenance');