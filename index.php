<?php
set_time_limit(0); // Script unlimited time এর জন্য

$url = "https://apis.linkchur.top/tengo";
$playlistFile = __DIR__ . "/playlist.json";

function fetchData($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
}

while (true) {
    $data = fetchData($url);
    file_put_contents($playlistFile, $data);
    echo date("Y-m-d H:i:s") . " - playlist.json updated\n";
    sleep(1); // 10 seconds wait
}
?>
