-- CREATE COMMAND --

-- Create Database --
CREATE DATABASE db_1;

-- For Database Selection --
USE db_1;
-- Create Table --
CREATE TABLE Students (ID VARCHAR (20) NOT NULL UNIQUE, StdName VARCHAR(50) NOT NULL, Age INT CHECK(Age>=18), Email VARCHAR (100) NOT NULL, Phone_No INT NOT NULL, Address VARCHAR(200) DEFAULT  "Karachi");

-- INSERT COMMAND--

-- Insert data into the Table --
INSERT INTO Students(ID, StdName, Age, Email, Phone_No, Address)
VALUES("Std1234","Asma", 28, "asma@gmail.com", 01234567891, "Nazimabad"),
       ("Std1235","Ebad", 21, "ebad@gmail.com", 01234567892, "BufferZone"),
       ("Std1236","Jari", 18, "jari@gmail.com", 01234567893, "North Karachi"),
       ("Std1237","Abdul Hadi", 20, "abdul@gmail.com", 01234567894, "Bahdurabad"),
       ("Std1238","Saba", 27, "saba@gmail.com", 01234567895, "Nazimabad"),
       ("Std1239","Ariba", 28, "ariba@gmail.com", 01234567896, "Karachi");
