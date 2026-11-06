<?php

// CLI only
if (PHP_SAPI != "cli") {
    exit;
}

$force = getopt('f') ? true : false;

if ($force)
    print "Force! \r\n";


use App\Entities\UserNode as Network;
use Carbon\Carbon;

print "Valid: " . (Network::isValidNestedSet() ? 'Yes' : 'No') . "\r\n";

$start = Carbon::now();
print "Started: " . $start . "\r\n";

Network::rebuild($force);
print "Rebuilding... \r\n";
print "Started: " . $start . "\r\n";

$end = Carbon::now();
print "Ended: " . $end . "\r\n";

print "Valid: " . (Network::isValidNestedSet() ? 'Yes' : 'No') . "\r\n";

print "Done in: " . $start->diffForHumans($end, true) . "\r\n";