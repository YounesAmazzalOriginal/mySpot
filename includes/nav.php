<nav>
    <!-- <h2 class="nav-brand"><a href="index.php">mySpot</a></h2> -->
    <h2 class="nav-brand">
        <a href="index.php">
            <span>m</span>
            <span>y</span>
            <span>S</span>
            <span>p</span>
            <span>o</span>
            <span>t</span>
        </a>
    </h2>


    <ul>

        <li><a href="index.php" class="nav-link">Home</a></li>

        <?php if (isset($_SESSION["username"])): ?>

            <li><a href="publish.php">Add post</a></li>

            <li class="profile">
                <a href="profile.php" class="nav-avatar">
                    <?php echo htmlspecialchars(strtoupper(substr($_SESSION["username"], 0, 2))) ?>
                </a>
            </li>

            <li>
                <form action="logout.php" method="POST">
                    <button type="submit" class="style1">Logout</button>
                </form>
            </li>

        <?php else: ?>

            <li><a href="login.php">Login</a></li>
            <li><a href="signup.php">Signup</a></li>

        <?php endif; ?>

    </ul>
</nav>