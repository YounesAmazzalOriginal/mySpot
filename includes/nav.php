
<nav>
    <ul class="nav-links">

        <li><a href="index.php">Home</a></li>

        <?php if (isset($_SESSION["username"])): ?>

            <li><a href="publish.php">Publish</a></li>

        <?php endif; ?>

    </ul>

    <ul class="nav-auth">

        <?php if (isset($_SESSION["username"])): ?>

            <li>
                <form action="logout.php" method="POST">
                    <button type="submit">Logout</button>
                </form>
                <button class="style1"><a href="profile.php">Profile</a></button>
            </li>

        <?php else: ?>

            <li><a href="login.php">Login</a></li>
            <li><a href="signup.php">Signup</a></li>

        <?php endif; ?>

    </ul>
</nav>
