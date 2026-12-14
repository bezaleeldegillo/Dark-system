<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli')exit("CLI only\n");
require dirname(__DIR__).'/config/db.php';
$us=[['Research Coordinator','admin','admin@example.test','coordinator'],['Panelist One','panel1','panel1@example.test','panelist'],['Adviser One','adviser1','adviser1@example.test','adviser'],['Student One','student1','student1@example.test','student'],['Student Two','student2','student2@example.test','student']];
$ids=[];$f=$db->prepare('SELECT user_id FROM users WHERE username=?');$i=$db->prepare('INSERT INTO users(full_name,username,email,password_hash,role) VALUES(?,?,?,?,?)');
foreach($us as [$n,$u,$em,$r]){$f->execute([$u]);$id=$f->fetchColumn();if(!$id){$i->execute([$n,$u,$em,password_hash('ChangeMe123!',PASSWORD_DEFAULT),$r]);$id=$db->lastInsertId();}$ids[$u]=(int)$id;}
$cs=[['Problem Definition','Problem clarity.',20,100],['Methodology','Research method.',25,100],['Implementation','Solution quality.',35,100],['Presentation','Defense presentation.',20,100]];
$q=$db->prepare('INSERT INTO criteria(name,description,weight,max_score) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE description=VALUES(description)');foreach($cs as $c)$q->execute($c);
$q=$db->prepare('SELECT group_id FROM student_groups WHERE group_name=?');$q->execute(['DarkSystems Demo']);$gid=$q->fetchColumn();if(!$gid){$q=$db->prepare('INSERT INTO student_groups(group_name,project_title,adviser_id) VALUES(?,?,?)');$q->execute(['DarkSystems Demo','Capstone Defense Grading and Revision Tracking System',$ids['adviser1']]);$gid=(int)$db->lastInsertId();}
$q=$db->prepare('INSERT IGNORE INTO group_members(group_id,user_id) VALUES(?,?)');$q->execute([$gid,$ids['student1']]);$q->execute([$gid,$ids['student2']]);
$q=$db->prepare('SELECT defense_id FROM defenses WHERE group_id=?');$q->execute([$gid]);$did=$q->fetchColumn();if(!$did){$q=$db->prepare('INSERT INTO defenses(group_id,defense_at,room) VALUES(?,DATE_ADD(NOW(),INTERVAL 7 DAY),?)');$q->execute([$gid,'Room 301']);$did=$db->lastInsertId();}
$q=$db->prepare('INSERT IGNORE INTO panel_assignments(defense_id,user_id) VALUES(?,?)');$q->execute([$did,$ids['panel1']]);
echo "Demo users admin, panel1, adviser1, student1, student2; password ChangeMe123!\n";
