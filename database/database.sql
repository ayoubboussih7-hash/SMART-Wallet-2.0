
USE money_tracker;


CREATE Table users (
    id INT AUTO_INCREMENT  PRIMARY KEY ,
    full_name VARCHAR(100) NOT null ,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE categorie (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL ,
    type ENUM('income' , 'expense') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL ,
    description TEXT ,
    type ENUM('income' , 'expense') NOT NULL,
    transaction_date DATE NOT NULL ,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (category_id) REFERENCES categorie(id)
);

INSERT INTO categorie (user_id , name , type)
VALUES
(12,'Salary' , 'income'),
(12,'food' , 'expense')


SELECT * FROM users;

SELECT * from categorie;
DESCRIBE categorie;

DESCRIBE transactions;

SHOW TABLES;


