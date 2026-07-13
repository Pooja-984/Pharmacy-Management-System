<?php
$dir = __DIR__;
$files = glob($dir . '/*.php');

foreach ($files as $file) {
    $basename = basename($file);
    // skip these files
    if (in_array($basename, ['config.php', 'mainpage.php', 'mainpage1.php', 'sidenav.php', 'logout.php', 'logout1.php', 'refactor.php'])) {
        continue;
    }

    $content = file_get_contents($file);

    // 1. Remove the old manual sidenav block if it exists
    // The old sidenav starts with <div class="sidenav"> and ends with </div> before <div class="topnav"> or before <center>
    // Since it's multiline, we can use regex
    $pattern = '/<div class="sidenav">.*?<\/div>\s*(?=<div class="topnav"|<center>|<br>)/s';
    $content = preg_replace($pattern, '', $content);

    // Also remove the old manual javascript for dropdowns
    $script_pattern = '/<script>\s*var dropdown = document\.getElementsByClassName\("dropdown-btn"\);.*?<\/script>/s';
    $content = preg_replace($script_pattern, '', $content);

    // 2. Insert the include immediately after <body>
    // But check if it already has it to avoid duplicates
    if (strpos($content, 'sidenav.php') === false) {
        $content = preg_replace('/<body>/i', "<body>\n\t<?php include \"sidenav.php\"; ?>\n", $content);
    }

    file_put_contents($file, $content);
    echo "Refactored $basename\n";
}
?>
