<?php
require_once __DIR__ . '/../includes/functions.php';
$tests = [
 'tracking code format' => preg_match('/^DL-[A-F0-9]{8}$/', tracking_code()) === 1,
 'pending can be assigned' => allowed_status_transition('pending','assigned'),
 'assigned can be picked up' => allowed_status_transition('assigned','picked_up'),
 'picked up can enter transit' => allowed_status_transition('picked_up','in_transit'),
 'in transit can be delivered' => allowed_status_transition('in_transit','delivered'),
 'delivered cannot return to pending' => !allowed_status_transition('delivered','pending'),
 'pending cannot jump directly to delivered' => !allowed_status_transition('pending','delivered'),
];
$failed=0;
foreach($tests as $name=>$passed){echo ($passed?'PASS':'FAIL')." - {$name}\n";if(!$passed)$failed++;}
echo count($tests)." tests, {$failed} failures.\n";
exit($failed ? 1 : 0);
