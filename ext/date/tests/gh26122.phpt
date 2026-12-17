--TEST--
GH-26122: DateTimeZone::getTransitions() handles both boundaries consistently
--SKIPIF--
<?php
if (PHP_INT_SIZE < 8) die('skip requires 64-bit timestamps');
?>
--FILE--
<?php
$zone = new DateTimeZone('Europe/Vienna');
foreach (['1995-09-24 01:00:00 UTC', '2040-10-28 01:00:00 UTC'] as $date) {
    $transition = strtotime($date);
    $before = $zone->getTransitions($transition - 1, $transition);
    $after = $zone->getTransitions($transition, $transition + 1);
    $across = $zone->getTransitions($transition - 1, $transition + 1);

    var_dump(array_column($before, 'isdst'), array_column($after, 'isdst'));
    var_dump(count($across), $across[1]['ts'] === $transition);
}
?>
--EXPECT--
array(1) {
  [0]=>
  bool(true)
}
array(1) {
  [0]=>
  bool(false)
}
int(2)
bool(true)
array(1) {
  [0]=>
  bool(true)
}
array(1) {
  [0]=>
  bool(false)
}
int(2)
bool(true)
