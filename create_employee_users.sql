-- Run this in phpMyAdmin after selecting red_horizon_mars.
-- Employee login accounts are separate from employee profile records.
USE red_horizon_mars;

CREATE TABLE IF NOT EXISTS employee_users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    employee_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_employee_user FOREIGN KEY (employee_id)
        REFERENCES Employees(employee_id) ON DELETE CASCADE
);