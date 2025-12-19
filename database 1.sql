-- =============================================
-- 1. DATABASE CLEANUP
-- =============================================
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS Pupil_Parents, Timetable, Pupils, Classes, Teachers, Parents, Users;
SET FOREIGN_KEY_CHECKS = 1;

-- =============================================
-- 2. TABLE STRUCTURE
-- =============================================
CREATE TABLE Users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('Admin', 'Teacher', 'Parent') NOT NULL
);

CREATE TABLE Teachers (
    teacher_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    address VARCHAR(255),
    phone VARCHAR(20),
    email VARCHAR(100),
    annual_salary DECIMAL(10, 2),
    background_check ENUM('Clear', 'Pending', 'Failed') DEFAULT 'Pending',
    user_id INT,
    FOREIGN KEY (user_id) REFERENCES Users(user_id) ON DELETE SET NULL
);

CREATE TABLE Classes (
    class_id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(50) NOT NULL,
    teacher_id INT UNIQUE,
    FOREIGN KEY (teacher_id) REFERENCES Teachers(teacher_id) ON DELETE SET NULL
);

CREATE TABLE Pupils (
    pupil_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    address VARCHAR(255),
    phone VARCHAR(20),
    email_id VARCHAR(100),
    medical_info TEXT,
    dob DATE,
    class_id INT,
    FOREIGN KEY (class_id) REFERENCES Classes(class_id) ON DELETE SET NULL
);

CREATE TABLE Parents (
    parent_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    address VARCHAR(255),
    email VARCHAR(100),
    phone VARCHAR(20),
    user_id INT,
    FOREIGN KEY (user_id) REFERENCES Users(user_id) ON DELETE SET NULL
);

CREATE TABLE Pupil_Parents (
    parent_id INT,
    pupil_id INT,
    PRIMARY KEY (parent_id, pupil_id),
    FOREIGN KEY (parent_id) REFERENCES Parents(parent_id) ON DELETE CASCADE,
    FOREIGN KEY (pupil_id) REFERENCES Pupils(pupil_id) ON DELETE CASCADE
);


-- =============================================
-- 3. TEACHERS & LOGINS (7 Teachers)
-- =============================================
INSERT INTO Users (username, password_hash, role) VALUES 
('teacher1', 'pass123', 'Teacher'), ('teacher2', 'pass123', 'Teacher'), ('teacher3', 'pass123', 'Teacher'),
('teacher4', 'pass123', 'Teacher'), ('teacher5', 'pass123', 'Teacher'), ('teacher6', 'pass123', 'Teacher'),
('teacher7', 'pass123', 'Teacher');

INSERT INTO Teachers (name, address, phone, email, annual_salary, background_check, user_id) VALUES 
('Mr. Smith', 'Manchester', '0161 001', 'smith@edu.com', 32000, 'Clear', 1),
('Ms. Patel', 'Salford', '0161 002', 'patel@edu.com', 33000, 'Clear', 2),
('Mr. Jones', 'Bolton', '0161 003', 'jones@edu.com', 31500, 'Clear', 3),
('Ms. Gupta', 'Bury', '0161 004', 'gupta@edu.com', 34000, 'Clear', 4),
('Mr. Brown', 'Oldham', '0161 005', 'brown@edu.com', 31000, 'Clear', 5),
('Ms. Singh', 'Stockport', '0161 006', 'singh@edu.com', 35000, 'Clear', 6),
('Mr. Wilson', 'Rochdale', '0161 007', 'wilson@edu.com', 32500, 'Clear', 7);

INSERT INTO Classes (class_name, teacher_id) VALUES 
('Year 1', 1), ('Year 2', 2), ('Year 3', 3), ('Year 4', 4), ('Year 5', 5), ('Year 6', 6), ('Year 7', 7);

-- =============================================
-- 4. 15 PARENTS
-- =============================================
INSERT INTO Parents (name, address, email, phone) VALUES 
('Jack Evans', '10 Maple Dr', 'jack@evans.com', '0161 101'), ('Sai Reddy', '25 Rose Gdns', 'sai@reddy.com', '0161 102'),
('Madison White', '56 Cedar Way', 'madison@white.com', '0161 103'), ('Aarav Khan', '12 Birch Rd', 'aarav@khan.com', '0161 104'),
('Charlie Clark', '88 Elm St', 'charlie@clark.com', '0161 105'), ('Advika Nair', '34 Willow Ct', 'advika@nair.com', '0161 106'),
('Isla Lewis', '7 North Rd', 'isla@lewis.com', '0161 107'), ('Prisha Joshi', '22 South Ln', 'prisha@joshi.com', '0161 108'),
('William Walker', '15 East Blvd', 'will@walker.com', '0161 109'), ('Ishaan Malhotra', '99 West Way', 'ishaan@mal.com', '0161 110'),
('Grace Hall', '4 Brookside', 'grace@hall.com', '0161 111'), ('Shreya Das', '67 Hillside', 'shreya@das.com', '0161 112'),
('Leo Young', '11 Orchard Dr', 'leo@young.com', '0161 113'), ('Reyansh Mistry', '29 Valley View', 'rey@mis.com', '0161 114'),
('Elizabeth King', '50 Garden Ln', 'liz@king.com', '0161 115');

-- =============================================
-- 5. 56 PUPILS (8 PER CLASS)
-- =============================================

-- Year 1 (ID: 1)
INSERT INTO Pupils (name, address, phone, email_id, medical_info, dob, class_id) VALUES 
('Thomas W.', 'Addr1', '071', 's1@edu.com', 'Asthma', '2018-01-01', 1), ('Myra R.', 'Addr2', '072', 's2@edu.com', 'None', '2018-02-01', 1),
('Arthur H.', 'Addr3', '073', 's3@edu.com', 'None', '2018-03-01', 1), ('Aryan K.', 'Addr4', '074', 's4@edu.com', 'None', '2018-04-01', 1),
('Ava G.', 'Addr5', '075', 's5@edu.com', 'Allergy', '2018-05-01', 1), ('Ishani B.', 'Addr6', '076', 's6@edu.com', 'None', '2018-06-01', 1),
('David A.', 'Addr7', '077', 's7@edu.com', 'None', '2018-07-01', 1), ('Lily B.', 'Addr8', '078', 's8@edu.com', 'None', '2018-08-01', 1);

-- Year 2 (ID: 2)
INSERT INTO Pupils (name, address, phone, email_id, medical_info, dob, class_id) VALUES 
('Alice E.', 'Addr9', '079', 's9@edu.com', 'None', '2017-01-01', 2), ('Bob R.', 'Addr10', '080', 's10@edu.com', 'None', '2017-02-01', 2),
('Cath W.', 'Addr11', '081', 's11@edu.com', 'None', '2017-03-01', 2), ('Dan K.', 'Addr12', '082', 's12@edu.com', 'None', '2017-04-01', 2),
('Ed C.', 'Addr13', '083', 's13@edu.com', 'Eczema', '2017-05-01', 2), ('Fiona N.', 'Addr14', '084', 's14@edu.com', 'None', '2017-06-01', 2),
('Geo L.', 'Addr15', '085', 's15@edu.com', 'None', '2017-07-01', 2), ('Han J.', 'Addr16', '086', 's16@edu.com', 'None', '2017-08-01', 2);

-- Year 3 (ID: 3)
INSERT INTO Pupils (name, address, phone, email_id, medical_info, dob, class_id) VALUES 
('Kevin H.', 'Addr17', '087', 's17@edu.com', 'None', '2016-01-01', 3), ('Laura D.', 'Addr18', '088', 's18@edu.com', 'None', '2016-02-01', 3),
('Mike Y.', 'Addr19', '089', 's19@edu.com', 'Diabetes', '2016-03-01', 3), ('Nancy M.', 'Addr20', '090', 's20@edu.com', 'None', '2016-04-01', 3),
('Oscar K.', 'Addr21', '091', 's21@edu.com', 'None', '2016-05-01', 3), ('Peter S.', 'Addr22', '092', 's22@edu.com', 'None', '2016-06-01', 3),
('Quincy P.', 'Addr23', '093', 's23@edu.com', 'None', '2016-07-01', 3), ('Rachel J.', 'Addr24', '094', 's24@edu.com', 'None', '2016-08-01', 3);

-- Year 4 (ID: 4)
INSERT INTO Pupils (name, address, phone, email_id, medical_info, dob, class_id) VALUES 
('Uma S.', 'Addr25', '095', 's25@edu.com', 'None', '2015-01-01', 4), ('Victor W.', 'Addr26', '096', 's26@edu.com', 'Asthma', '2015-02-01', 4),
('Wendy G.', 'Addr27', '097', 's27@edu.com', 'None', '2015-03-01', 4), ('Xavier M.', 'Addr28', '098', 's28@edu.com', 'None', '2015-04-01', 4),
('Yara D.', 'Addr29', '099', 's29@edu.com', 'None', '2015-05-01', 4), ('Zane V.', 'Addr30', '100', 's30@edu.com', 'None', '2015-06-01', 4),
('Amy T.', 'Addr31', '101', 's31@edu.com', 'None', '2015-07-01', 4), ('Ben M.', 'Addr32', '102', 's32@edu.com', 'None', '2015-08-01', 4);

-- Year 5 (ID: 5)
INSERT INTO Pupils (name, address, phone, email_id, medical_info, dob, class_id) VALUES 
('Cody K.', 'Addr33', '103', 's33@edu.com', 'None', '2014-01-01', 5), ('Daisy A.', 'Addr34', '104', 's34@edu.com', 'None', '2014-02-01', 5),
('Ethan W.', 'Addr35', '105', 's35@edu.com', 'None', '2014-03-01', 5), ('Faith R.', 'Addr36', '106', 's36@edu.com', 'None', '2014-04-01', 5),
('Gavin H.', 'Addr37', '107', 's37@edu.com', 'None', '2014-05-01', 5), ('Holly K.', 'Addr38', '108', 's38@edu.com', 'Nut Allergy', '2014-06-01', 5),
('Ivan G.', 'Addr39', '109', 's39@edu.com', 'None', '2014-07-01', 5), ('Jenny B.', 'Addr40', '110', 's40@edu.com', 'None', '2014-08-01', 5);

-- Year 6 (ID: 6)
INSERT INTO Pupils (name, address, phone, email_id, medical_info, dob, class_id) VALUES 
('Kyle A.', 'Addr41', '111', 's41@edu.com', 'None', '2013-01-01', 6), ('Lucy B.', 'Addr42', '112', 's42@edu.com', 'Asthma', '2013-02-01', 6),
('Manny I.', 'Addr43', '113', 's43@edu.com', 'None', '2013-03-01', 6), ('Nora W.', 'Addr44', '114', 's44@edu.com', 'None', '2013-04-01', 6),
('Owen E.', 'Addr45', '115', 's45@edu.com', 'None', '2013-05-01', 6), ('Piper R.', 'Addr46', '116', 's46@edu.com', 'None', '2013-06-01', 6),
('Quinn W.', 'Addr47', '117', 's47@edu.com', 'None', '2013-07-01', 6), ('Riley K.', 'Addr48', '118', 's48@edu.com', 'None', '2013-08-01', 6);


-- Link Parents (Junction Table)
INSERT INTO Pupil_Parents (parent_id, pupil_id)
SELECT ((pupil_id - 1) % 15) + 1, pupil_id FROM Pupils;

-- =============================================
-- 6. TIMETABLE: 6 LECTURES PER TEACHER
-- =============================================
-- Each teacher has 3 lectures in their HOME class and 3 visiting OTHER classes.

-- Example for Teacher 1 (Mr. Smith)
INSERT INTO Timetable (class_id, teacher_id, day_of_week, subject_name, start_time) VALUES 
(1, 1, 'Monday', 'Math', '09:00:00'),      -- Home
(1, 1, 'Tuesday', 'Science', '09:00:00'),   -- Home
(1, 1, 'Wednesday', 'English', '09:00:00'), -- Home
(2, 1, 'Thursday', 'History', '10:00:00'),  -- Visit Year 2
(3, 1, 'Friday', 'Geography', '11:00:00'),  -- Visit Year 3
(4, 1, 'Monday', 'General Knowledge', '13:00:00'); -- Visit Year 4

-- Example for Teacher 2 (Ms. Patel)
INSERT INTO Timetable (class_id, teacher_id, day_of_week, subject_name, start_time) VALUES 
(2, 2, 'Monday', 'Math', '09:00:00'),      -- Home
(2, 2, 'Tuesday', 'Science', '09:00:00'),   -- Home
(2, 2, 'Wednesday', 'English', '09:00:00'), -- Home
(1, 2, 'Thursday', 'History', '10:00:00'),  -- Visit Year 1
(4, 2, 'Friday', 'Geography', '11:00:00'),  -- Visit Year 4
(5, 2, 'Monday', 'General Knowledge', '13:00:00'); -- Visit Year 5

-- =============================================
-- 7. ADMIN ACCOUNT & YEAR 7 DATA
-- =============================================

-- Add Admin Account
-- Password is '123456789' (In production, use password_hash())
INSERT INTO Users (username, password_hash, role) VALUES 
('admin_omar', '123456789', 'Admin');
