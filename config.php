<?php
session_start();

define('BASE_URL', '/disasterready/'); // change if deployed differently
define('SITE_NAME', 'DisasterReady');
define('SITE_TAGLINE', 'Disaster Preparedness and Alerts for Bohol');
define('ADMIN_EMAIL', 'admin@disasterready.ph');

define('DB_HOST', 'localhost');
define('DB_NAME', 'disasterready');
define('DB_USER', 'root');
define('DB_PASS', '');

date_default_timezone_set('Asia/Manila');