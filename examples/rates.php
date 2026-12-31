<?php
// Print the current USD/IQD market rate for Baghdad.
$base = getenv('PASHA_API_URL') ?: 'https://pashadollar.com';
$ch = curl_init($base . '/v1/rates?city=baghdad');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 10,
    CURLOPT_HTTPHEADER => ['X-API-Key: ' . getenv('PASHA_API_KEY')],
]);
$body = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
if ($code !== 200) {
    exit("HTTP $code: $body\n");
}
$r = json_decode($body, true);
echo "{$r['city']}: buy {$r['buy']}, sell {$r['sell']} IQD per {$r['unit']} ({$r['updated_at']})\n";
