<?php
/**
 * Smart Blood Donor - browser helper.
 *
 * Ei PC-te Windows e "http" link er jonno kono default browser register kora
 * na thakle "start http://..." chupchap kichu kore na. Tai age browser er
 * exe khuje ber kori, tarpor sora-sori shei exe ke URL diye chali.
 */

function smd_find_browser(): string
{
    $pf    = getenv('ProgramFiles') ?: 'C:\\Program Files';
    $pf86  = getenv('ProgramFiles(x86)') ?: 'C:\\Program Files (x86)';
    $local = getenv('LOCALAPPDATA') ?: '';

    $candidates = [
        $pf . '\\Google\\Chrome\\Application\\chrome.exe',
        $pf86 . '\\Google\\Chrome\\Application\\chrome.exe',
        $local . '\\Google\\Chrome\\Application\\chrome.exe',
        $pf . '\\Microsoft\\Edge\\Application\\msedge.exe',
        $pf86 . '\\Microsoft\\Edge\\Application\\msedge.exe',
        $pf . '\\Mozilla Firefox\\firefox.exe',
        $pf86 . '\\Mozilla Firefox\\firefox.exe',
        $pf . '\\BraveSoftware\\Brave-Browser\\Application\\brave.exe',
        $pf86 . '\\BraveSoftware\\Brave-Browser\\Application\\brave.exe',
    ];

    foreach ($candidates as $exe) {
        if ($exe !== '' && is_file($exe)) {
            return $exe;
        }
    }

    return '';
}

function smd_open_url(string $url): bool
{
    $exe = smd_find_browser();

    if ($exe !== '') {
        @pclose(@popen('start "" "' . $exe . '" "' . $url . '"', 'r'));

        return true;
    }

    // Kono browser er exe na pele Windows er default handler diye chesta
    @pclose(@popen('start "" "' . $url . '"', 'r'));

    return false;
}
