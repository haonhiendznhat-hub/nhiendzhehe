<?php
$data = json_decode(file_get_contents('crud/data.json'), true);
echo "Total products: " . count($data) . "\n";
$local = 0;
$external = 0;
foreach($data as $p) {
  if(strpos($p['image_url'], 'http') === 0) $external++;
  else $local++;
}
echo "Local images: $local\n";
echo "External URLs: $external\n";
echo "\n--- First 5 products ---\n";
for($i=0; $i<5; $i++) {
  echo $data[$i]['id'] . ". " . $data[$i]['name'] . " -> " . $data[$i]['image_url'] . "\n";
}
