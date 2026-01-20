<?php
echo "Hashed password for 'admin123':<br>";
echo password_hash("admin123", PASSWORD_DEFAULT);
?>