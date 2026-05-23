CREATE DATABASE Physical_Theraphy;
USE Physical_Theraphy;

CREATE TABLE Schedule_patients(
	Id_patient INT PRIMARY KEY AUTO_INCREMENT,
    Name_of_patient VARCHAR(120),
    Phone_number VARCHAR(30),
    Patient_appointment_date DATE,
	Patient_apointment_time TIME
);

CREATE TABLE Login(
	Id_user INT PRIMARY KEY AUTO_INCREMENT,
    User VARCHAR(255),
    Password VARCHAR(255)
);

SELECT * FROM Schedule_patients;

ALTER TABLE Schedule_patients CHANGE Patient_apointment_time Patient_appointment_time TIME;


CREATE TABLE Contact(
	Id_contact INT PRIMARY KEY AUTO_INCREMENT,
    Name_of_patient VARCHAR(100),
    Email VARCHAR(60),
    Phone_number INT,
    Comments VARCHAR(255)
);

SHOW TABLES;

ALTER TABLE Contact MODIFY Phone_number VARCHAR(20);

DESCRIBE Contact;

ALTER TABLE Login ADD Name VARCHAR(150);

DESCRIBE Login;

INSERT INTO Login(User, Password, Name) VALUES ("orlan30_cr", "d56#BC90", "Orlando Cibrián Reynoso");

SELECT * FROM Login;

SELECT * FROM Contact;
DELETE FROM Contact WHERE Id_contact=1;