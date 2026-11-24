<nav>
    <ul>
        <li><a href="index.php">Home</a></li>

        <?php if (isset($_SESSION["username"])): ?>

            <li><a href="publish.php">Publish</a></li>

            <li>
                <span>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?></span>
            </li>

            <li>
                <form action="logout.php" method="POST">
                    <button type="submit">Logout</button>
                </form>
            </li>

        <?php else: ?>

            <li><a href="login.php">Login</a></li>
            <li><a href="signup.php">Signup</a></li>

        <?php endif; ?>
    </ul>
</nav>