<?php
setcookie("developer", "true", time() + 3600 * 24, "/"); // 1-day cookie
echo "Developer access granted.";
