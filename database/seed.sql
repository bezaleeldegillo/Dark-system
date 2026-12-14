USE capstone_grading;
INSERT IGNORE INTO users(full_name,username,email,password_hash,role,is_active) VALUES
('Research Coordinator','admin','admin@example.test','$2y$12$Xy9Py.IXlHj6CU5Cn3ZYU.gO0xr0iuKt9Fzkg0ofPUVw1ROMI4eES','coordinator',1),
('Panelist One','panel1','panel1@example.test','$2y$12$Xy9Py.IXlHj6CU5Cn3ZYU.gO0xr0iuKt9Fzkg0ofPUVw1ROMI4eES','panelist',1),
('Adviser One','adviser1','adviser1@example.test','$2y$12$Xy9Py.IXlHj6CU5Cn3ZYU.gO0xr0iuKt9Fzkg0ofPUVw1ROMI4eES','adviser',1),
('Student One','student1','student1@example.test','$2y$12$Xy9Py.IXlHj6CU5Cn3ZYU.gO0xr0iuKt9Fzkg0ofPUVw1ROMI4eES','student',1),
('Student Two','student2','student2@example.test','$2y$12$Xy9Py.IXlHj6CU5Cn3ZYU.gO0xr0iuKt9Fzkg0ofPUVw1ROMI4eES','student',1);
INSERT IGNORE INTO criteria(name,description,weight,max_score) VALUES
('Problem Definition','Clarity and scope of the problem.',20,100),('Methodology','Research and development methods.',25,100),
('Implementation','Quality of the solution.',35,100),('Presentation','Clarity of the defense and responses.',20,100);
SET @adviser=(SELECT user_id FROM users WHERE username='adviser1');
SET @student1=(SELECT user_id FROM users WHERE username='student1');
SET @student2=(SELECT user_id FROM users WHERE username='student2');
SET @panel=(SELECT user_id FROM users WHERE username='panel1');
INSERT IGNORE INTO student_groups(group_name,project_title,adviser_id) VALUES('DarkSystems Demo','Capstone Defense Grading and Revision Tracking System',@adviser);
SET @group=(SELECT group_id FROM student_groups WHERE group_name='DarkSystems Demo');
INSERT IGNORE INTO group_members(group_id,user_id) VALUES(@group,@student1),(@group,@student2);
INSERT IGNORE INTO defenses(group_id,defense_at,room) VALUES(@group,DATE_ADD(NOW(),INTERVAL 7 DAY),'Room 301');
SET @defense=(SELECT defense_id FROM defenses WHERE group_id=@group);
INSERT IGNORE INTO panel_assignments(defense_id,user_id) VALUES(@defense,@panel);
-- All demo accounts use password ChangeMe123!
