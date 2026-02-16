<?php
$data = json_decode(file_get_contents("dataset.json"), true);
foreach ($data as $p)
if (isset($p['spouse']) && $p['spouse'] && $p['spouse']['age'] > $p['age'])
echo $p['first_name'] . " " . $p['last_name'] . PHP_EOL;
?>
