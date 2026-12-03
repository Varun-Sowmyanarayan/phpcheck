<?php
// PHPCheck: is a PHP version patched against PHP2Shell (Oct 2026)?
// Baseline = first fixed release of each branch (21 Oct 2026).
// Newer fixes exist since, so real teams should run the latest release.

$patched = [
    "8.5" => "8.5.12",
    "8.4" => "8.4.27",
    "8.3" => "8.3.36",
    "8.2" => "8.2.35",
];

function check($version, $patched) {
    $branch = implode(".", array_slice(explode(".", $version), 0, 2));
    if (isset($patched[$branch])) {
        return version_compare($version, $patched[$branch], ">=")
            ? "SAFE"
            : "VULNERABLE (update to " . $patched[$branch] . "+)";
    }
    if (version_compare($branch, "8.5", ">")) {
        return "SAFE (newer than the fixed branches)";
    }
    return "VULNERABLE (old version, no official fix)";
}

$servers = json_decode(file_get_contents(__DIR__ . "/servers.json"), true);
$servers[] = ["name" => "MY-MAC (this computer)", "php" => PHP_VERSION];

echo "PHP2Shell version report\n";
echo "========================\n";
$bad = 0;
foreach ($servers as $s) {
    $result = check($s["php"], $patched);
    if (str_starts_with($result, "VULNERABLE")) {
        $bad++;
    }
    printf("%-24s PHP %-8s %s\n", $s["name"], $s["php"], $result);
}
echo "------------------------\n";
echo $bad . " of " . count($servers) . " servers need action.\n";
