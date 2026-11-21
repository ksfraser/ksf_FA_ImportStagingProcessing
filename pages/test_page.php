<?php
$page_security = 'SA_OPEN';
$path_to_root = "../../..";

include_once $path_to_root . "/includes/session.inc";
add_access_extensions();
include_once $path_to_root . "/includes/ui.inc";

page(_("Test Page"), false, false, "", "");
echo "<h1>Test Page Works!</h1>";
echo "<p>If you can see this, the page loading works.</p>";
end_page();
