<?php if ($_SERVER["REQUEST_METHOD"] == "POST") { $user = $_POST["user"]; echo "Bienvenido al sistema, " . htmlspecialchars($user); } ?>
