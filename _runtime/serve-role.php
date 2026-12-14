<?php
/**
 * Smart Blood Donor - runs ONE role's dev server in this window.
 *
 * Ekta port e server na uthle:
 *   1) shei port e abar chesta kore (Windows er lingering/busy state er jonno 1s wait)
 *   2) "artisan serve" fail korle PHP er nijer server (-S) diye shei port e chesta
 *   3) tarpor porer free port, sesh pore 18000+ range
 *
 * Usage: php serve-role.php <Role> <basePort>
 */

$role = $argv[1] ?? 'Role';
$base = isset($argv[2]) ? (int) $argv[2] : 8000;
$root = dirname(__DIR__);
$php  = PHP_BINARY;

$portsDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'smd_ports';
if (! is_dir($portsDir)) {
    @mkdir($portsDir, 0777, true);
}
$key      = strtolower(preg_replace('/[^a-z]/i', '', $role));
$portFile = $portsDir . DIRECTORY_SEPARATOR . $key . '.txt';
@unlink($portFile);

function smd_answering(int $port): bool
{
    $conn = @fsockopen('127.0.0.1', $port, $errno, $errstr, 0.3);
    if ($conn) {
        fclose($conn);

        return true;
    }

    return false;
}

function smd_next_port(int $from, int $to, array $tried): int
{
    for ($port = $from; $port <= $to; $port++) {
        if (in_array($port, $tried, true)) {
            continue;
        }
        if (smd_answering($port)) {
            continue;
        }

        return $port;
    }

    return 0;
}

/**
 * Shei port e server chalu kore dekhe sotti utheche kina.
 * Uthle process handle ferot dey, na uthle null.
 */
function smd_spawn(int $port, string $php, string $root, string $mode)
{
    $descriptors = [
        0 => ['file', 'php://stdin', 'r'],
        1 => ['file', 'php://stdout', 'w'],
        2 => ['file', 'php://stderr', 'w'],
    ];

    $cmd = $mode === 'artisan'
        ? '"' . $php . '" artisan serve --host=127.0.0.1 --port=' . $port
        : '"' . $php . '" -S 127.0.0.1:' . $port . ' -t public';

    $proc = @proc_open($cmd, $descriptors, $pipes, $root);
    if (! is_resource($proc)) {
        return null;
    }

    for ($i = 0; $i < 40; $i++) {
        usleep(250000);
        if (smd_answering($port)) {
            return $proc;
        }
        $status = proc_get_status($proc);
        if (! ($status['running'] ?? false)) {
            break;
        }
    }

    @proc_terminate($proc);
    @proc_close($proc);

    return null;
}

echo "================================================\n";
echo "  Smart Blood Donor - {$role}\n";
echo "================================================\n\n";

$tried   = [];
$rounds  = [
    [$base, $base + 20],
    [$base + 21, $base + 40],
    [18000, 18100],
];

$attempt = 0;

foreach ($rounds as $range) {
    while (($port = smd_next_port($range[0], $range[1], $tried)) > 0 && $attempt < 14) {
        $attempt++;
        $tried[] = $port;

        echo "  Port {$port} e server shuru hocche... (chesta {$attempt})\n";

        $proc = smd_spawn($port, $php, $root, 'artisan');

        if ($proc === null) {
            // 1s wait: Windows er busy/lingering state er jonno
            usleep(700000);
            $proc = smd_spawn($port, $php, $root, 'builtin');
        }

        if ($proc === null) {
            echo "  [!] Port {$port} e server uthte parenai. Porer port chesta...\n\n";
            usleep(400000);
            continue;
        }

        file_put_contents($portFile, (string) $port);

        echo "\n  READY  {$role}\n";
        echo "  http://127.0.0.1:{$port}\n";
        echo "  Login: {$key}@blood.test / password123\n\n";
        echo "  Ei window bondho korle {$role} server bondho hobe.\n";
        echo "================================================\n\n";

        proc_close($proc);

        @unlink($portFile);
        echo "\n[{$role}] server bondho hoye geche.\n";

        return 0;
    }
}

echo "\n[ERROR] {$role}: kono port e server uthlo na.\n";
echo "Antivirus Windows Firewall block korche kina dekho, othoba PC restart diyo.\n";

return 1;
