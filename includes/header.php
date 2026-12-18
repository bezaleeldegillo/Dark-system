<?php
function layout(string $title,string $p):void
{
    $nav=require __DIR__.'/sidebar.php';
    $m=message('x');
    $displayName=(string)($_SESSION['name']??'User');
    $initial=strtoupper(substr(trim($displayName),0,1));
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=h($title)?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script>try{document.documentElement.dataset.theme=localStorage.getItem("capstone-theme")==="dark"?"dark":"light"}catch(e){document.documentElement.dataset.theme="light"}</script>
<link href="assets/css/app.css?v=panel-checklist-17" rel="stylesheet">
<link href="assets/css/sidebar.css?v=1" rel="stylesheet">
</head>
<body class="has-sidebar">
<aside class="side-nav">
    <div class="side-head">
        <a class="side-brand" href="?page=dashboard">
            <img src="png/unnamed%20(1).png" alt="Eastern Visayas State University seal" width="44" height="44">
            <span>Capstone Defense</span>
        </a>
        <button class="btn nav-toggle d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#sideMenu" aria-controls="sideMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="hamburger-icon" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>
    </div>
    <div class="collapse side-body" id="sideMenu">
        <nav class="side-links" aria-label="Main navigation">
            <?php foreach(($nav[role()]??[]) as [$r,$l]):?>
                <a class="side-link <?=$r===$p?'active':''?>" href="?page=<?=h($r)?>" <?=$r===$p?'aria-current="page"':''?>><?=h($l)?></a>
            <?php endforeach;?>
        </nav>
        <div class="side-user">
            <div class="side-user-info">
                <span class="side-avatar" aria-hidden="true"><?=h($initial)?></span>
                <div class="side-user-meta"><strong><?=h($displayName)?></strong><span><?=h(ucfirst(role()))?></span></div>
            </div>
            <div class="side-user-tools">
                <button class="theme-switch" type="button" role="switch" data-theme-toggle aria-checked="false" aria-label="Switch to dark mode"><span class="theme-switch-track" aria-hidden="true"><span class="theme-switch-thumb"><span data-theme-icon></span></span></span></button>
                <form method="post" action="?page=logout" class="m-0">
                    <?=csrf()?>
                    <input type="hidden" name="action" value="logout">
                    <button class="btn btn-sm btn-signout">Sign out</button>
                </form>
            </div>
        </div>
    </div>
</aside>
<div class="container-fluid">
    <div class="row">
        <main class="col-12 p-4">
            <h1 class="h3 mb-4 page-title"><?=h($title)?></h1>
            <?php if($m):?><div class="alert alert-<?=h($m['t'])?>"><?=h($m['s'])?></div><?php endif;?>
<?php
}