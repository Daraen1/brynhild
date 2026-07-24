<?php if (!defined('FLUX_ROOT')) exit;
$adminMenuItems = $this->getAdminMenuItems();
$menuItems = $this->getMenuItems();
if (!empty($adminMenuItems)): ?>
<nav class="navbar navbar-expand-lg navbar-dark adminbar">
<a class="navbar-brand" href="#">ADMIN MENU</a>
<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav">
    <?php foreach ($adminMenuItems as $menuItem): ?>
    <li class="nav-item">
        <a class="nav-link" href="<?php echo $this->url($menuItem['module'], $menuItem['action']) ?>"<?php
            if ($menuItem['module'] == 'account' && $menuItem['action'] == 'logout')
                echo ' onclick="return confirm(\'Are you sure you want to logout?\')"' ?>>
            <span><?php echo htmlspecialchars(Flux::message($menuItem['name'])) ?></span>
        </a>
    </li>
    <?php endforeach ?>
    </ul>
</div>
</nav>
<?php endif ?>
<div class="ro-header"></div>