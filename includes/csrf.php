<?php
function csrf():string{$_SESSION['csrf']??=bin2hex(random_bytes(32));return '<input type="hidden" name="_csrf" value="'.h($_SESSION['csrf']).'">';}
function ck():void{if(empty($_SESSION['csrf'])||!hash_equals($_SESSION['csrf'],(string)($_POST['_csrf']??'')))throw new RuntimeException('Form expired; reload and retry.');}
