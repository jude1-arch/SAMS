<nav class="d-sm-flex align-items-center justify-content-between bg-light px-5 border-bottom">
    <div class="dropdown ms-auto">
        <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="outline: none; box-shadow: none; border: none;">   
            <img src="image/profile.png" alt="" style="width: 30px;">
            <?php echo $_SESSION["username"]; ?>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <a href="includes/logout.php" class="text-dark ms-3" style="text-decoration: none; cursor:pointer;">Logout</a>
            </li>
        </ul>
    </div>
</nav>