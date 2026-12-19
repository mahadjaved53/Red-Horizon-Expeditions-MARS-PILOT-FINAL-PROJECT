<?php
// Shared escaping, database access and page layout. Never expose database errors to visitors.
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function records(string $table): ?array {
    // Only fixed, trusted table names may be used in SQL identifiers.
    if (!in_array($table, ['Tours','Spacecraft','Spaceports','Employees'], true)) return null;
    try {
        static $db = null;
        if ($db === null) { mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); $db = new mysqli('localhost','root','','red_horizon_mars'); $db->set_charset('utf8mb4'); }
        return array_map(fn($r)=>array_change_key_case($r, CASE_LOWER), $db->query("SELECT * FROM `$table`")->fetch_all(MYSQLI_ASSOC));
    } catch (Throwable $e) { error_log($e->getMessage()); return null; }
}
function field(array $r,array $keys,string $default='Not listed'): string { foreach($keys as $k) if(isset($r[$k]) && $r[$k]!=='') return (string)$r[$k]; return $default; }
function tourName($r) { return field($r,['tour_name','name','tour_title','title'],'Expedition'); }
function startPage($title) { ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=h($title)?> | Red Horizon</title><link rel="stylesheet" href="styles.css"></head><body><header class="site-header"><a class="brand" href="index.php">RED HORIZON <span>EXPEDITIONS</span></a><nav aria-label="Main navigation"><a href="index.php">Home</a><a href="tours.php">Tours</a><a href="schedule.php">Schedule</a><a href="fleet.php">Fleet</a><a href="about.php">About</a><a href="application.php">Apply / Book</a></nav></header><main><?php }
function endPage(){ ?></main><footer>© 2026 Red Horizon Expeditions · <a href="contact.php">Contact</a> · <a href="apply.php">Pilot careers</a> · <a href="login.php">Employee login</a></footer></body></html><?php }
function notice($rows){ if($rows===null) echo '<p role="alert">Database temporarily unavailable. Please try again later.</p>'; elseif(!$rows) echo '<p>No records currently available.</p>'; }
