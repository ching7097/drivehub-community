<?php

declare(strict_types=1);

/**
 * Curated “news wire” lines — swap for RSS/API later. Paths are relative to BASE_URL.
 *
 * @return list<array{headline:string,path:string,badge:string,heat:int}>
 */
return [
    ['headline' => 'Dashcam & liability — practical guides', 'path' => '/topic-hub.php?t=dashcam-justice', 'badge' => 'TOPIC', 'heat' => 98],
    ['headline' => 'EV charging etiquette & road-trip charging', 'path' => '/topic-hub.php?t=ev-charging-wars', 'badge' => 'EV', 'heat' => 96],
    ['headline' => 'Used car buying checklist & red flags', 'path' => '/topic-hub.php?t=used-scams-deals', 'badge' => 'USED', 'heat' => 94],
    ['headline' => 'BMW owner hub — reviews & maintenance', 'path' => '/brand-hub.php?b=bmw', 'badge' => 'BMW', 'heat' => 93],
    ['headline' => 'Tesla range, charging, and winter notes', 'path' => '/brand-hub.php?b=tesla', 'badge' => 'TSLA', 'heat' => 91],
    ['headline' => 'Maintenance receipts & cost transparency', 'path' => '/topic-hub.php?t=maintenance-costs', 'badge' => 'FIX', 'heat' => 88],
    ['headline' => 'Insurance claims & adjuster tips', 'path' => '/topic-hub.php?t=insurance-rage', 'badge' => 'INS', 'heat' => 87],
    ['headline' => 'Brand lounges — compare ownership stories', 'path' => '/hubs.php', 'badge' => 'HUB', 'heat' => 95],
    ['headline' => 'Tires & fluids — seasonal maintenance hub', 'path' => '/topic-hub.php?t=tire-oil-tech', 'badge' => 'CARE', 'heat' => 82],
    ['headline' => 'Full hub directory', 'path' => '/hubs.php', 'badge' => 'INDEX', 'heat' => 79],
];
