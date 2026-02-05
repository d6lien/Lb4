<?php
$filename = "counter.txt";

if (!file_exists($filename)) {
    $handle = fopen($filename, "w");
    fwrite($handle, "0");
    fclose($handle);
}

$handle = fopen($filename, "r");

if (filesize($filename) > 0) {
    $count = fread($handle, filesize($filename));
} else {
    $count = 0;
}
fclose($handle);

$count++;

$handle = fopen($filename, "w");
fwrite($handle, $count);
fclose($handle);

echo "<h1>Лічильник відвідувань</h1>";
echo "<p>Цю сторінку переглянули: <strong>$count</strong> разів.</p>";
?>
