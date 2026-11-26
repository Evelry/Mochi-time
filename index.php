<?php
// Pengaman jika diakses melalui root folder proyek (tanpa /public/)
chdir(__DIR__ . '/public');
require __DIR__ . '/public/index.php';
