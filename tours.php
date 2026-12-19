<?php
// Read existing tour records without modifying the database.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$tours = []; $loadError = false;
try {
    $conn = new mysqli('localhost', 'root', '', 'red_horizon_mars');
    $conn->set_charset('utf8mb4');
    $result = $conn->query('SELECT * FROM `Tours`');
    while ($row = $result->fetch_assoc()) { $tours[] = array_change_key_case($row, CASE_LOWER); }
} catch (Throwable $e) {
    error_log($e->getMessage()); $loadError = true;
}
// Accept common column names until the original database schema is available.
function field(array $row, array $keys, string $fallback = 'Not listed'): string {
    foreach ($keys as $key) { if (isset($row[$key]) && $row[$key] !== '') return (string)$row[$key]; }
    return $fallback;
}
function h(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Explore Mars Tours | Red Horizon Expeditions</title>
<link rel="stylesheet" href="styles.css"><link rel="stylesheet" href="tours.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
<script src="tours.js" defer></script></head><body>
<header class="site-header"><a class="brand" href="index.php">RED HORIZON <span>EXPEDITIONS</span></a><nav aria-label="Main navigation"><a href="index.php">Home</a><a href="tours.php">Tours</a><a href="schedule.php">Schedule</a><a href="fleet.php">Fleet</a><a href="about.php">About</a><a href="application.php">Apply / Book</a></nav></header>
<main class="tours-page"><p class="eyebrow">EXPEDITION CATALOG // MARS</p><h1>Explore <span>Mars tours.</span></h1><p class="intro">Discover available expeditions and compare mission details before planning your journey.</p>
<?php if ($loadError): ?><p class="tour-notice" role="alert">Tour information is temporarily unavailable. Please check the local database connection.</p>
<?php elseif (!$tours): ?><p class="tour-notice">No tours are currently listed. Please check back later.</p>
<?php else: ?>
<section class="tour-controls" aria-label="Filter tours"><div><label for="tourSearch">Search expeditions</label><input id="tourSearch" type="search" placeholder="Search by name or description"></div><div><label for="priceFilter">Price range (USD)</label><select id="priceFilter"><option value="all">All prices</option><option value="low">Under $100,000</option><option value="high">$100,000 and above</option></select></div><button type="button" id="resetFilters" class="button">Reset filters</button></section>
<p id="resultCount" role="status" aria-live="polite"><?= count($tours) ?> tours available</p>
<div class="tour-grid" id="tourGrid">
<?php foreach ($tours as $i => $tour):
$name = field($tour, ['tour_name','name','tour_title','title'], 'Expedition '.($i+1));
$description = field($tour, ['description','tour_description','details'], 'More information coming soon.');
$price = field($tour, ['price','tour_price','price_usd','cost','price_per_person'], '');
$duration = field($tour, ['duration_days','tour_duration_days','duration','tour_duration']);
if (isset($tour['duration_days']) || isset($tour['tour_duration_days'])) $duration .= ' days';
?>
<article class="info-card tour-card" data-price="<?= h(is_numeric($price) ? $price : '') ?>"><p class="eyebrow">EXPEDITION <?= str_pad((string)($i+1),2,'0',STR_PAD_LEFT) ?></p><h2><?= h($name) ?></h2><p><?= h($description) ?></p><dl class="tour-facts"><div><dt>Duration</dt><dd><?= h($duration) ?></dd></div><div><dt>Price (USD)</dt><dd><?= is_numeric($price) ? '$'.number_format((float)$price,2) : 'Not listed' ?></dd></div></dl><details><summary>View details</summary><p><?= h($description) ?></p><p>Spacecraft reference: <?= h(field($tour,['spacecraft_name','spacecraft_id'])) ?><br>Spaceport reference: <?= h(field($tour,['spaceport_name','spaceport_id','launch_spaceport_id'])) ?></p><a class="text-link" href="schedule.php">View departure schedule</a></details><a class="button" href="tour-details.php?id=<?= urlencode(field($tour,['tour_id','id'],'')) ?>">Tour details</a></article>
<?php endforeach; ?></div><p id="noResults" class="tour-notice" hidden>No tours match your filters. Try another search or reset the filters.</p><noscript><p>Enable JavaScript to use interactive filters. All tours are shown above.</p></noscript>
<?php endif; ?></main><footer>© 2026 Red Horizon Expeditions · Explore the next frontier.</footer></body></html>
