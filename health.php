<?php
// Dipakai health probe Load Balancer. Sengaja TIDAK memakai database,
// supaya server tetap dianggap sehat selama web server-nya hidup.
header('Content-Type: text/plain; charset=utf-8');
echo 'OK ' . (gethostname() ?: 'unknown') . "\n";
