<?php
/**
 * Seed the demo database from /opt/siliwangi/seed.sql.
 *   php db-seed.php if-empty   import only when the database has no tables
 *   php db-seed.php reset      drop every table and import again
 * Connection settings come from DB_HOST DB_PORT DB_NAME DB_USER DB_PASSWORD.
 */
$mode = $argv[1] ?? 'if-empty';
$seed = getenv('SEED_SQL') ?: '/opt/siliwangi/seed.sql';
$name = getenv('DB_NAME');
if (!$name) {
	fwrite(STDERR, "db-seed: DB_NAME not set, skipping\n");
	exit(0);
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = null;
for ($i = 0; $i < 30; $i++) {
	try {
		$db = new mysqli(getenv('DB_HOST') ?: 'mysql', getenv('DB_USER') ?: '', getenv('DB_PASSWORD') ?: '', $name, (int) (getenv('DB_PORT') ?: 3306));
		break;
	} catch (mysqli_sql_exception $e) {
		fwrite(STDERR, "db-seed: waiting for database (" . $e->getMessage() . ")\n");
		sleep(2);
	}
}
if (!$db) {
	fwrite(STDERR, "db-seed: database not reachable\n");
	exit(1);
}
$db->set_charset('utf8mb4');

$tables = array();
$res = $db->query("SELECT table_name FROM information_schema.tables WHERE table_schema = DATABASE()");
while ($row = $res->fetch_row()) {
	$tables[] = $row[0];
}

if ($mode === 'if-empty' && count($tables) > 0) {
	echo "db-seed: database already has " . count($tables) . " tables, nothing to do\n";
	exit(0);
}
if ($mode === 'reset') {
	$db->query('SET FOREIGN_KEY_CHECKS = 0');
	foreach ($tables as $t) {
		$db->query('DROP TABLE IF EXISTS `' . str_replace('`', '``', $t) . '`');
	}
	$db->query('SET FOREIGN_KEY_CHECKS = 1');
}

$sql = file_get_contents($seed);
$db->multi_query($sql);
do {
	if ($r = $db->store_result()) {
		$r->free();
	}
} while ($db->more_results() && $db->next_result());

echo "db-seed: imported $seed\n";
