<?php
require __DIR__ . '/config/config.php';
require __DIR__ . '/app/autoload.php';

use App\Models\Equipement;

print_r(Equipement::tous());
print_r(Equipement::decompte());