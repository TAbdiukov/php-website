<?php
header('Content-Type: text/plain; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

echo "PHP is running.\n";
echo "Server time (UTC): " . gmdate('Y-m-d H:i:s') . " UTC\n";
echo "Refresh this page to see the time change.\n";
