<?php
/**
 * Smart Blood Donor - free port finder.
 *
 * Usage:  php freeport.php [startPort] [endPort] [howMany]
 * Output: comma separated ports, e.g. "8000" or "8000,8001,8002,8003"
 *         "0" means no usable port was found in the range.
 *
 * A port is used only when nothing answers on it AND we can really bind it.
 * The bind test catches ports blocked by Windows reserved ranges, Hyper-V,
 * WSL, Docker or an antivirus, which "netstat" does not always show.
 */

$start   = isset($argv[1]) ? (int) $argv[1] : 8000;
$end     = isset($argv[2]) ? (int) $argv[2] : 8060;
$howMany = isset($argv[3]) ? max(1, (int) $argv[3]) : 1;

if ($start < 1) {
    $start = 8000;
}
if ($end < $start) {
    $end = $start;
}

function smd_something_listening(int $port): bool
{
    $conn = @fsockopen('127.0.0.1', $port, $errno, $errstr, 0.25);
    if ($conn) {
        fclose($conn);

        return true;
    }

    return false;
}

function smd_can_bind(int $port): bool
{
    $errno = 0;
    $errstr = '';
    $sock = @stream_socket_server('tcp://127.0.0.1:'.$port, $errno, $errstr);

    if (! $sock) {
        return false;
    }

    fclose($sock);

    return true;
}

$free = [];

for ($port = $start; $port <= $end; $port++) {
    if (smd_something_listening($port)) {
        continue;
    }
    if (! smd_can_bind($port)) {
        continue;
    }

    $free[] = $port;

    if (count($free) >= $howMany) {
        break;
    }
}

echo $free ? implode(',', $free) : '0';
