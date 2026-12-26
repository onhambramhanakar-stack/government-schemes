CREATE DATABASE IF NOT EXISTS gov_schemes;
USE gov_schemes;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS applications;
DROP TABLE IF EXISTS admin;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS schemes;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(100),
    age INT,
    income VARCHAR(50),
    state VARCHAR(50)
);

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100),
    password VARCHAR(100)
);

CREATE TABLE schemes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150),
    category VARCHAR(50),
    min_age INT,
    max_age INT,
    income VARCHAR(50),
    state VARCHAR(100),
    description TEXT,
    benefits TEXT,
    eligibility TEXT,
    documents TEXT
);

CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    scheme_id INT,
    status VARCHAR(50),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (scheme_id) REFERENCES schemes(id)
);

INSERT INTO admin (email, password) VALUES
('admin@gmail.com', 'admin123');

INSERT INTO schemes
(name, category, min_age, max_age, income, state, description, benefits, eligibility, documents)
VALUES
('PM Kisan Samman Nidhi', 'Agriculture', 18, 60, 'BPL', 'All India',
 'Provides financial support to farmers across India.',
 'Rs. 6000 per year directly transferred to the bank account.',
 'Must be a small or marginal farmer owning cultivable land.',
 'Aadhaar Card, Land Documents, Bank Passbook'),
('Ayushman Bharat Yojana', 'Health', 18, 70, 'BPL', 'All India',
 'Health insurance scheme for economically weaker sections.',
 'Free treatment up to Rs. 5 lakh per family per year.',
 'Families listed in the SECC database.',
 'Aadhaar Card, Ration Card'),
('PM Awas Yojana', 'Housing', 21, 60, 'BPL', 'All India',
 'Provides affordable housing to urban and rural poor.',
 'Subsidy on home loans and financial assistance.',
 'Applicants should not own a pucca house.',
 'Income Certificate, Aadhaar Card'),
('National Scholarship Portal', 'Education', 18, 25, 'Middle', 'All India',
 'Scholarships for students pursuing higher education.',
 'Financial assistance for tuition fees.',
 'Must be a student with valid academic records.',
 'Student ID, Marksheet'),
('PM Rozgar Yojana', 'Employment', 18, 35, 'Middle', 'All India',
 'Provides self-employment opportunities to youth.',
 'Loan subsidy and training support.',
 'Unemployed youth.',
 'Aadhaar Card, Business Plan');

INSERT INTO users (name, email, password, age, income, state) VALUES
('Test User', 'test@gmail.com', '123', 25, 'Middle', 'Maharashtra');

INSERT INTO applications (user_id, scheme_id, status) VALUES
(1, 1, 'Approved'),
(1, 2, 'Submitted'),
(1, 3, 'Rejected');
