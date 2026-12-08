<?php
// Keep older links to shop.php working while using the same API-driven shop page.
header('Location: shop.html', true, 302);
exit;
