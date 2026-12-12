-- Existing installations: back up first; resolve duplicate emails before running.
ALTER TABLE users MODIFY password VARCHAR(255) NOT NULL;
ALTER TABLE users ADD UNIQUE KEY users_email_unique (email);
ALTER TABLE expenses MODIFY expense DECIMAL(10,2) NOT NULL;
ALTER TABLE expenses MODIFY expensedate DATE NOT NULL;
