<?php
function auth_shell_start(string $heading,string $description='',bool $showThemeToggle=true):void
{
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="referrer" content="no-referrer">
<meta name="robots" content="noindex,nofollow">
<title><?=h($heading)?> | Capstone Defense</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script>try{document.documentElement.dataset.theme=localStorage.getItem("capstone-theme")==="dark"?"dark":"light"}catch(e){document.documentElement.dataset.theme="light"}</script>
<link href="assets/css/app.css?v=compact-menu-12" rel="stylesheet">
</head>
<body class="auth-bg">
<?php if($showThemeToggle):?><button class="theme-switch auth-theme-toggle" type="button" role="switch" data-theme-toggle aria-checked="false" aria-label="Switch to dark mode"><span class="theme-switch-track" aria-hidden="true"><span class="theme-switch-thumb"><span data-theme-icon></span></span></span></button><?php endif;?>
<div class="auth-shell">
    <aside class="auth-brand-panel">
        <img class="auth-seal" src="png/unnamed%20(1).png" alt="Eastern Visayas State University seal" width="100" height="100">
        <div class="auth-university"><span>Eastern Visayas</span><strong>State University</strong></div>
        <div class="auth-gold-rule" aria-hidden="true"></div>
        <p class="auth-portal-kicker">Student Research Portal</p>
        <p class="auth-portal-title">Capstone Defense</p>
    </aside>
    <main class="auth-form-panel">
        <div class="auth-form-inner">
            <h1><?=h($heading)?></h1>
            <?php if($description!==''):?><p class="auth-form-description"><?=h($description)?></p><?php endif;?>
<?php
}
function auth_shell_end():void
{
?>
        </div>
    </main>
</div>
<script src="assets/js/theme.js"></script>
</body>
</html>
<?php
}
