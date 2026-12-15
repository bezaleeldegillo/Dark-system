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
</head>
<body>
<nav class="navbar topbar">
    <div class="container-fluid topbar-inner">
        <div class="topbar-head">
            <button class="btn nav-toggle d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#appNavigation" aria-controls="appNavigation" aria-expanded="false" aria-label="Toggle navigation">
                <span class="hamburger-icon" aria-hidden="true"><span></span><span></span><span></span></span>
            </button>
            <div class="topbar-desktop-actions">
                <button class="theme-switch" type="button" role="switch" data-theme-toggle aria-checked="false" aria-label="Switch to dark mode"><span class="theme-switch-track" aria-hidden="true"><span class="theme-switch-thumb"><span data-theme-icon></span></span></span></button>
                <span class="user-chip"><?=h($displayName)?> <span aria-hidden="true">&middot;</span> <?=h(ucfirst(role()))?></span>
                <form method="post" action="?page=logout" class="m-0">
                    <?=csrf()?>
                    <input type="hidden" name="action" value="logout">
                    <button class="btn btn-sm btn-signout">Sign out</button>
                </form>
            </div>
            <a class="navbar-brand app-brand" href="?page=dashboard">
                <img src="png/unnamed%20(1).png" alt="Eastern Visayas State University seal" width="48" height="48">
                <span>Capstone Defense</span>
            </a>
        </div>
        <div class="collapse app-menu d-lg-block" id="appNavigation">
            <div class="mobile-user-panel">
                <span class="mobile-avatar" aria-hidden="true"><?=h($initial)?></span>
                <div class="mobile-user-meta"><strong><?=h($displayName)?></strong><span><?=h(ucfirst(role()))?></span></div>
                <div class="mobile-user-tools">
                    <button class="theme-switch" type="button" role="switch" data-theme-toggle aria-checked="false" aria-label="Switch to dark mode"><span class="theme-switch-track" aria-hidden="true"><span class="theme-switch-thumb"><span data-theme-icon></span></span></span></button>
                    <form method="post" action="?page=logout" class="m-0">
                        <?=csrf()?>
                        <input type="hidden" name="action" value="logout">
                        <button class="btn mobile-signout" aria-label="Sign out" title="Sign out"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg></button>
                    </form>
                </div>
            </div>
            <nav class="app-nav flex-column flex-lg-row" aria-label="Main navigation">
                <?php foreach(($nav[role()]??[]) as [$r,$l]):?>
                    <a class="topbar-nav-link <?=$r===$p?'active':''?>" href="?page=<?=h($r)?>" <?=$r===$p?'aria-current="page"':''?>><?=h($l)?></a>
                <?php endforeach;?>
            </nav>
        </div>
    </div>
</nav>
<div class="topbar-spacer" aria-hidden="true"></div>
<div class="container-fluid">
    <div class="row">
        <main class="col-12 p-4">
            <h1 class="h3 mb-4 page-title"><?=h($title)?></h1>
            <?php if($m):?><div class="alert alert-<?=h($m['t'])?>"><?=h($m['s'])?></div><?php endif;?>
<?php
}
