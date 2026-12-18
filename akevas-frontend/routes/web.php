<?php

/*
|--------------------------------------------------------------------------
| Multi-Subdomain Portal Routing (Akevas)
|--------------------------------------------------------------------------
| Les sous-domaines spécifiques sont chargés avant le domaine principal.
*/

require __DIR__.'/portals/admin.php';
require __DIR__.'/portals/seller.php';
require __DIR__.'/portals/delivery.php';
require __DIR__.'/portals/client.php';
