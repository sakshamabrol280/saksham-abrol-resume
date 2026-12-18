CREATE TABLE IF NOT EXISTS profile (
  id TINYINT UNSIGNED PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(80) NOT NULL,
  city VARCHAR(120) NOT NULL,
  address VARCHAR(255) NOT NULL,
  github_url VARCHAR(255) NOT NULL,
  linkedin_url VARCHAR(255) NOT NULL,
  photo_path VARCHAR(255) NOT NULL,
  objective TEXT NOT NULL,
  date_of_birth VARCHAR(80) NOT NULL,
  gender VARCHAR(40) NOT NULL,
  hometown VARCHAR(120) NOT NULL,
  nationality VARCHAR(80) NOT NULL,
  languages VARCHAR(160) NOT NULL,
  hobbies VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS education (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  qualification VARCHAR(180) NOT NULL,
  institution VARCHAR(220) NOT NULL,
  score_status VARCHAR(100) NOT NULL,
  year_label VARCHAR(60) NOT NULL,
  sort_order SMALLINT NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS skills (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category VARCHAR(100) NOT NULL,
  skill_list VARCHAR(255) NOT NULL,
  sort_order SMALLINT NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS projects (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  technologies VARCHAR(255) NOT NULL,
  bullet_one TEXT NOT NULL,
  bullet_two TEXT NOT NULL,
  sort_order SMALLINT NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS activities (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  activity_name VARCHAR(120) NOT NULL,
  details VARCHAR(255) NOT NULL,
  sort_order SMALLINT NOT NULL DEFAULT 0
);

INSERT INTO profile (id,full_name,email,phone,city,address,github_url,linkedin_url,photo_path,objective,date_of_birth,gender,hometown,nationality,languages,hobbies) VALUES
(1,'Saksham Abrol','saksham.cse24@cmrit.ac.in','[Mobile Number]','Bengaluru, India','#190, 3rd Cross, Kundalahalli Colony, Bengaluru – 560037','https://github.com/sakshamabrol','https://linkedin.com/in/saksham-abrol','profile-photo.jpg','To build a rewarding career in Software Engineering and Web Development within a growth-oriented organization where I can apply my foundation in Computer Science, problem-solving, and full-stack development. I aim to contribute to impactful projects while continuing to grow my technical expertise.','March 25, 2007','Male','Jammu and Kashmir','Indian','English, Hindi, Dogri','Cricket, Badminton, Travelling, Exploring New Technologies')
ON DUPLICATE KEY UPDATE full_name=VALUES(full_name);

INSERT INTO education (qualification,institution,score_status,year_label,sort_order) VALUES
('B.E. — Computer Science and Engineering','CMR Institute of Technology, Bengaluru','Pursuing','2024–2028',1),
('12th Grade (Senior Secondary)','Government Higher Secondary School (GHSS), Reasi','84.4%','2024',2),
('10th Grade (Secondary)','Jawahar Navodaya Vidyalaya (JNV), Reasi','70.4%','2022',3);

INSERT INTO skills (category,skill_list,sort_order) VALUES
('Programming languages','Python, C, C++, Java',1),
('Web technologies','HTML5, CSS3, JavaScript, Bootstrap 5',2),
('Frameworks & libraries','Flask, React (Basics)',3),
('Databases','MySQL, SQLite, SQL',4),
('Tools & platforms','Git, GitHub, VS Code, Linux, Windows',5);

INSERT INTO projects (title,technologies,bullet_one,bullet_two,sort_order) VALUES
('Student Study Planner & Task Manager','Python · Flask · SQLite · HTML · CSS · Bootstrap 5','Developed a web planner to organize coursework, assignment deadlines, and daily study schedules.','Implemented authentication, priority tagging, and a responsive dashboard backed by SQLite.',1),
('Personal Expense Tracker','HTML · CSS · JavaScript · MySQL','Built an interactive expense tracker for categorizing spending and monitoring monthly budgets.','Added summary views and filters to help analyze spending trends.',2),
('Campus Notice Board Portal','HTML · CSS · JavaScript · Flask · MySQL','Designed a portal for publishing college announcements, exam timetables, and club updates.','Created an admin interface for managing notices with category-based search.',3);

INSERT INTO activities (activity_name,details,sort_order) VALUES
('Hackathons & Coding','Active participant in intra-college coding contests and hackathons at CMRIT.',1),
('Workshops & Seminars','Attended technical sessions on Git version control, Web Development fundamentals, and introductory AI/ML concepts.',2),
('College Clubs & Volunteering','Volunteer member in college technical and cultural events, assisting with coordination and on-ground execution.',3),
('Sports','Active interest in Cricket and Badminton.',4);

