<?php
function uid():int{return (int)($_SESSION['uid']??0);}function role():string{return (string)($_SESSION['role']??'');}
function access(array $r):void{if(!uid())go('?page=login');if(!in_array(role(),$r,true)){http_response_code(403);exit('403 Access denied');}}
function assigned(PDO $d,int $did):array{$q=$d->prepare('SELECT pa.*,d.group_id FROM panel_assignments pa JOIN defenses d ON d.defense_id=pa.defense_id WHERE d.defense_id=? AND pa.user_id=?');$q->execute([$did,uid()]);$a=$q->fetch();if(!$a)throw new RuntimeException('Defense is not assigned to you.');return $a;}
