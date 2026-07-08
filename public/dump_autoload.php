<?php
$output = shell_exec('/usr/local/bin/composer dump-autoload 2>&1');
echo "<pre>$output</pre>";
