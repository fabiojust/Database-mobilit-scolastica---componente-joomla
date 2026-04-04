-- Database schema with tables for mobilita_studenti, mobilita_genitori, mobilita_esperienze, mobilita_configurazione
CREATE TABLE mobilita_studenti (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    date_of_birth DATE NOT NULL
);

CREATE TABLE mobilita_genitori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    FOREIGN KEY(student_id) REFERENCES mobilita_studenti(id) ON DELETE CASCADE,
    name VARCHAR(255) NOT NULL
);

CREATE TABLE mobilita_esperienze (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    FOREIGN KEY(student_id) REFERENCES mobilita_studenti(id) ON DELETE CASCADE,
    experience VARCHAR(255) NOT NULL,
    date DATE NOT NULL
);

CREATE TABLE mobilita_configurazione (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_name VARCHAR(255) NOT NULL,
    setting_value TEXT NOT NULL
);