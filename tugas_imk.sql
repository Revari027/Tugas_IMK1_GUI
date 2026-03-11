CREATE DATABASE tugas_imk;

USE tugas_imk;

CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_name VARCHAR(200),
    due_date DATE,
    status VARCHAR(50)
);