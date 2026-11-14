<?php

/**
 * Alias for PHP constant <code>DIRECTORY_SEPARATOR</code>
 */
define('DS', DIRECTORY_SEPARATOR);

/**
 * Application default date-time settings
 */
define('TIMEZONE', 'Africa/Lagos');
date_default_timezone_set(TIMEZONE);
define('DATETIME_FORMAT', 'h:i A - M d, Y');

setlocale(LC_MONETARY, "en_US");
define('EURO_SIGN', '€');
define('NAIRA_SIGN', '₦');
