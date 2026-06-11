<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/session.php';

logoutUser();

header('Location: login.php?logged_out=1');
exit;
