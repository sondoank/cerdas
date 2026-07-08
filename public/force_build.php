<?php
echo "Starting Force Build...\n";
$output = shell_exec("cd /www/wwwroot/aiwhat.in/aiweb && ./node_modules/.bin/vite build 2>&1");
echo "<pre>$output</pre>";
echo "Build Finished.";
