<?php
// Test al plafonului jurnalului 404 (TFLG_DB::record_404_hit). Rulare: php tests/log404.test.php
// Extrage metoda din plugin și o rulează cu un $wpdb fals, ținut în memorie; NU pornește WordPress și NU atinge o bază de date reală.
$src = file_get_contents( __DIR__ . '/../trade-free-link-guardian.php' );
function grab( $src, $name ) {
	$p = strpos( $src, 'public static function ' . $name . '(' );
	if ( false === $p ) { fwrite( STDERR, "lipsește $name\n" ); exit( 1 ); }
	$i = strpos( $src, '{', $p ); $d = 0; $n = strlen( $src );
	for ( $k = $i; $k < $n; $k++ ) {
		if ( '{' === $src[ $k ] ) { $d++; }
		elseif ( '}' === $src[ $k ] ) { $d--; if ( 0 === $d ) { return substr( $src, $p, $k - $p + 1 ); } }
	}
	exit( 1 );
}
function current_time( $t ) { return '2026-12-13 10:00:00'; }
$GLOBALS['tflg_max'] = null;
function apply_filters( $tag, $v ) { return ( 'tflg_404_log_max_rows' === $tag && null !== $GLOBALS['tflg_max'] ) ? $GLOBALS['tflg_max'] : $v; }
class Fake_WPDB {
	public $rows = array();
	public function prepare( $q, ...$a ) { return array( $q, $a ); }
	public function get_var( $q ) {
		if ( is_array( $q ) ) { return isset( $this->rows[ $q[1][0] ] ) ? 1 : 0; } // COUNT(*) … WHERE path_hash = %s
		return count( $this->rows );                                              // COUNT(*) pe tot tabelul
	}
	public function query( $q ) {
		list( , $a ) = $q; $h = $a[0];
		if ( isset( $this->rows[ $h ] ) ) { $this->rows[ $h ]['hits']++; } else { $this->rows[ $h ] = array( 'path' => $a[1], 'hits' => 1 ); }
	}
}
if ( ! preg_match( '/const LOG_404_MAX_ROWS = (\d+);\s*const LOG_404_MAX_PATH = (\d+);/', $src, $m ) ) { fwrite( STDERR, "lipsesc constantele\n" ); exit( 1 ); }
eval( 'class TFLG_Util { ' . grab( $src, 'truncate_utf8_safe' ) . ' }' );
eval( 'class TFLG_DB_Test { const LOG_404_MAX_ROWS = ' . $m[1] . '; const LOG_404_MAX_PATH = ' . $m[2] . ';'
	. ' public static function log_404_table() { return "wp_tflg_404"; }'
	. ' public static function count_404_log() { global $wpdb; return (int) $wpdb->get_var( "SELECT COUNT(*) FROM t" ); } '
	. grab( $src, 'record_404_hit' ) . ' }' );
$fail = 0;
function ok( $name, $c ) { global $fail; echo ( $c ? '  ok  ' : 'FAIL  ' ) . $name . "\n"; if ( ! $c ) { $fail++; } }

$wpdb = new Fake_WPDB();
for ( $i = 0; $i < 6000; $i++ ) { TFLG_DB_Test::record_404_hit( '/inexistent-' . $i, '', false ); }
ok( '6000 de căi distincte: rămân cel mult 5000 de rânduri', 5000 === count( $wpdb->rows ) );
TFLG_DB_Test::record_404_hit( '/inexistent-7', '', false );
ok( 'o cale deja în jurnal continuă să fie numărată când jurnalul e plin', 2 === $wpdb->rows[ md5( '/inexistent-7' ) ]['hits'] );
TFLG_DB_Test::record_404_hit( '/cale-noua', '', false );
ok( 'o cale nouă nu mai intră când jurnalul e plin', ! isset( $wpdb->rows[ md5( '/cale-noua' ) ] ) );

$wpdb = new Fake_WPDB();
TFLG_DB_Test::record_404_hit( '/' . str_repeat( 'ă', 8000 ), '', false );
$row = array_values( $wpdb->rows )[0];
ok( 'o cale de 8000 de caractere se păstrează trunchiată la 2000, pe graniță de caracter', 2000 === mb_strlen( $row['path'], 'UTF-8' ) && mb_check_encoding( $row['path'], 'UTF-8' ) );

$wpdb = new Fake_WPDB(); $GLOBALS['tflg_max'] = 3;
for ( $i = 0; $i < 10; $i++ ) { TFLG_DB_Test::record_404_hit( '/f-' . $i, '', false ); }
ok( 'filtrul tflg_404_log_max_rows schimbă plafonul', 3 === count( $wpdb->rows ) );
$wpdb = new Fake_WPDB(); $GLOBALS['tflg_max'] = 0;
for ( $i = 0; $i < 10; $i++ ) { TFLG_DB_Test::record_404_hit( '/g-' . $i, '', false ); }
ok( 'plafon 0 = fără plafon', 10 === count( $wpdb->rows ) );

echo $fail ? "\n$fail eșuate\n" : "\ntoate reușite\n"; exit( $fail ? 1 : 0 );
