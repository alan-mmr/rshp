<style>
    body { margin: 0; font-family: sans-serif; }
    .navbar { background-color: #003366; overflow: hidden; }
    .navbar a { display: block; color: white; text-align: center; padding: 14px 16px; text-decoration: none; }
    .navbar a:hover { background-color: #ffcc00; color: black; }
    
    /* eemennya  */
    .nav-left { float: left; }
    .nav-right { float: right; }

    .user-greeting { color: white; padding: 14px 16px; }
</style>

<div class="navbar">
    <div class="nav-left user-greeting">
        Halo, <?php echo htmlspecialchars($_SESSION['user']['nama']); ?>!
    </div>
    <a href="datamaster.php" class="nav-left">Data Master</a>

    <a href="logout.php" class="nav-right">Logout</a>
</div>