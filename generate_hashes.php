<?php
// generate_hashes.php
echo "Générez ces hash et copiez-les dans votre fichier SQL:\n\n";
echo "Pour admin123:\n";
echo password_hash('admin123', PASSWORD_DEFAULT) . "\n\n";
echo "Pour user123:\n";
echo password_hash('user123', PASSWORD_DEFAULT) . "\n";
?>