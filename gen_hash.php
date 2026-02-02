<?php
// Run once: php gen_hash.php  →  prints bcrypt hash for Admin@123
echo password_hash('Admin@123', PASSWORD_DEFAULT);
