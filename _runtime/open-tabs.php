<?php
/**
 * Smart Blood Donor - waits until the four role servers are really up,
 * prints their addresses and opens one browser tab for each.
 */

$roles = [
    'donor'     => 'Donor',
    'admin'     => 'Admin',
    'recipient' => 'Recipient',
    'hospital'  => 'Hospital',
];

$dir      = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'smd_ports';
$ports    = [];
$deadline = time() + 45;

while (time() < $deadline) {
    $ports = [];
    foreach ($roles as $key => $name) {
        $file = $dir . DIRECTORY_SEPARATOR . $key . '.txt';
        if (is_file($file)) {
            $value = trim((string) @file_get_contents($file));
            if ($value !== '' && (int) $value > 0) {
                $ports[$key] = (int) $value;
            }
        }
    }
    if (count($ports) === count($roles)) {
        break;
    }
    usleep(300000);
}

if (! $ports) {
    echo "\n[!] Kono server uthe ni. 4 ta SMD window e ki error ache dekho.\n";

    return 1;
}

require __DIR__ . DIRECTORY_SEPARATOR . 'browser.php';

if (smd_find_browser() === '') {
    echo "\n[!] Kono browser (Chrome/Edge/Firefox) paoa jayni, othoba Windows e\n";
    echo "    default browser set kora nei. Niche URL gulo copy kore nijei khulo.\n";
}

echo "\n";
echo "  ROLE          URL                        LOGIN\n";
echo "  ------------  -------------------------  -----------------------\n";
foreach ($roles as $key => $name) {
    if (isset($ports[$key])) {
        $url = 'http://127.0.0.1:' . $ports[$key];
        echo '  ' . str_pad($name, 14) . str_pad($url, 27) . $key . "@blood.test\n";
        smd_open_url($url);
    } else {
        echo '  ' . str_pad($name, 14) . "server uthe ni\n";
    }
}
echo "\n  Password for all: password123\n";
echo "  Each port keeps its own session, so all four stay logged in.\n";

return 0;
