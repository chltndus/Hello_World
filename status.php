<?php
header('Content-Type: application/json');

// Get CPU usage
$load = sys_getloadavg();
$cpu_load = round($load[0], 2);

// Get Memory usage
$free = shell_exec('free -m');
$free = (string)trim($free);
$free_arr = explode("\n", $free);
$mem = explode(" ", preg_replace('/\s+/', ' ', $free_arr[1]));
$mem_total = $mem[1] ?? 1; // avoid division by zero
$mem_used = $mem[2] ?? 0;
$mem_percent = round(($mem_used / $mem_total) * 100, 2);

// Get Disk usage (root partition)
$disk = shell_exec('df -h /');
$disk = (string)trim($disk);
$disk_arr = explode("\n", $disk);
$disk_stats = explode(" ", preg_replace('/\s+/', ' ', $disk_arr[1]));
$disk_total = $disk_stats[1] ?? 0;
$disk_used = $disk_stats[2] ?? 0;
$disk_percent_str = isset($disk_stats[4]) ? $disk_stats[4] : '0%';
$disk_percent = (float)str_replace('%', '', $disk_percent_str);

// Get Uptime
$uptime = shell_exec('uptime -p');
$uptime = (string)trim($uptime);

echo json_encode([
    'cpu' => $cpu_load,
    'memory' => [
        'total' => $mem_total . ' MB',
        'used' => $mem_used . ' MB',
        'percent' => $mem_percent
    ],
    'disk' => [
        'total' => $disk_total,
        'used' => $disk_used,
        'percent' => $disk_percent
    ],
    'uptime' => $uptime
]);
?>
