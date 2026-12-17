<?php

// Apply the Somoy task workflow to projects that already exist before the app starts.
require '/var/www/html/vendor/autoload.php';

$app = require '/var/www/html/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$app->make(Leantime\Domain\Somoy\Services\Workflow::class)->configureAllProjects();
