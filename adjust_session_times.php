<?php

echo "=== Adjusting Session Times for Testing ===\n";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=app_new;charset=utf8mb4", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $today = date('Y-m-d');
    $currentTime = date('H:i:s');
    
    echo "Current time: $currentTime\n";
    echo "Extending session times for testing...\n";
    
    // Extend all sessions to be active for the next 2 hours
    $newEndTime = date('H:i:s', strtotime('+2 hours'));
    
    $stmt = $pdo->prepare("
        UPDATE gate_attendance_sessions 
        SET jam_selesai = ?, status = 'aktif'
        WHERE session_date = ?
    ");
    $stmt->execute([$newEndTime, $today]);
    
    echo "Updated all sessions to end at: $newEndTime\n";
    
    // Also adjust start time for current testing
    $newStartTime = date('H:i:s', strtotime('-1 hour'));
    $stmt = $pdo->prepare("
        UPDATE gate_attendance_sessions 
        SET jam_mulai = ?
        WHERE session_date = ? AND jam_mulai > ?
    ");
    $stmt->execute([$newStartTime, $today, $currentTime]);
    
    echo "Adjusted start times to: $newStartTime for future sessions\n";
    
    // Show updated sessions
    $stmt = $pdo->prepare("
        SELECT l.nama as lembaga_nama, s.session_type, s.jam_mulai, s.jam_selesai, s.status
        FROM gate_attendance_sessions s
        JOIN lembaga l ON s.lembaga_id = l.id
        WHERE s.session_date = ?
        ORDER BY l.nama, s.jam_mulai
    ");
    $stmt->execute([$today]);
    $sessions = $stmt->fetchAll(PDO::FETCH_OBJ);
    
    echo "\n=== Updated Sessions ===\n";
    foreach ($sessions as $session) {
        $activeStatus = ($session->status == 'aktif' && 
                       $session->jam_mulai <= $currentTime && 
                       $session->jam_selesai >= $currentTime) ? ' [ACTIVE NOW]' : '';
        echo "  - {$session->lembaga_nama}: {$session->session_type} ({$session->jam_mulai} - {$session->jam_selesai}) - {$session->status}{$activeStatus}\n";
    }
    
    // Check now active sessions
    $stmt = $pdo->prepare("
        SELECT l.nama as lembaga_nama, s.session_type, s.jam_mulai, s.jam_selesai
        FROM gate_attendance_sessions s
        JOIN lembaga l ON s.lembaga_id = l.id
        WHERE s.session_date = ? 
        AND s.status = 'aktif'
        AND s.jam_mulai <= ? 
        AND s.jam_selesai >= ?
        ORDER BY l.nama, s.jam_mulai
    ");
    $stmt->execute([$today, $currentTime, $currentTime]);
    $activeSessions = $stmt->fetchAll(PDO::FETCH_OBJ);
    
    echo "\n=== Current Active Sessions ($currentTime) ===\n";
    if (empty($activeSessions)) {
        echo "Still no active sessions - may need manual adjustment\n";
    } else {
        foreach ($activeSessions as $session) {
            echo "✅ {$session->lembaga_nama}: {$session->session_type} ({$session->jam_mulai} - {$session->jam_selesai})\n";
        }
        echo "\n🎉 Sessions are now ready for QR code testing!\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
