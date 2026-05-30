<?php
/**
 * SERVER.PHP - Backend API Perpustakaan Dipa
 * Version: 2.0
 * Last Update: November 2025
 * 
 * Endpoints:
 * - Peminjaman: tambah_peminjaman, read_peminjaman, update_peminjaman, delete_peminjaman
 * - Pengembalian: addReturn, read_pengembalian, update_pengembalian, delete_pengembalian
 * - Kunjungan: tambah_kunjungan, read_kunjungan, update_kunjungan, delete_kunjungan
 * - Admin: getAll (semua data)
 */

// ==================== CONFIGURATION ====================
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't show errors in JSON response

// Headers
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Database Configuration
$dbHost = '127.0.0.1';
$dbUser = 'root';
$dbPass = '';
$dbName = 'perpustakaan_dipa';
$dendaPerHari = 1000; // Rp per hari

// ==================== DATABASE CONNECTION ====================
try {
    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    
    if ($mysqli->connect_errno) {
        throw new Exception('Koneksi database gagal: ' . $mysqli->connect_error);
    }
    
    $mysqli->set_charset('utf8mb4');
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
    exit;
}

// ==================== HELPER FUNCTIONS ====================

/**
 * Get parameter from POST or GET request
 */
function getParam($key, $default = '') {
    // Check POST
    if (isset($_POST[$key]) && $_POST[$key] !== '') {
        return trim($_POST[$key]);
    }
    
    // Check GET
    if (isset($_GET[$key]) && $_GET[$key] !== '') {
        return trim($_GET[$key]);
    }
    
    return $default;
}

/**
 * Send JSON response
 */
function sendResponse($status, $message, $data = null) {
    $response = [
        'status' => $status,
        'message' => $message
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    echo json_encode($response);
    exit;
}

/**
 * Validate required fields
 */
function validateRequired($fields) {
    $missing = [];
    foreach ($fields as $field => $value) {
        if (empty($value)) {
            $missing[] = $field;
        }
    }
    return $missing;
}

// ==================== MAIN ROUTING ====================
$action = getParam('action');

try {
    
    // ==================== KUNJUNGAN ENDPOINTS ====================
    
    if ($action === 'tambah_kunjungan' || $action === 'create_kunjungan' || $action === 'addVisit') {
        $nama = getParam('nama');
        $jurusan = getParam('jurusan');
        $tanggal = getParam('tanggal') ?: date('Y-m-d');
        $waktu_masuk = getParam('waktu_masuk');
        $tujuan = getParam('tujuan');
        $catatan = getParam('catatan');

        // Validasi
        $missing = validateRequired([
            'nama' => $nama,
            'jurusan' => $jurusan,
            'tanggal' => $tanggal,
            'waktu_masuk' => $waktu_masuk,
            'tujuan' => $tujuan
        ]);

        if (!empty($missing)) {
            sendResponse('error', 'Data tidak lengkap: ' . implode(', ', $missing));
        }

        // Insert
        $stmt = $mysqli->prepare("INSERT INTO kunjungan (nama, jurusan, tanggal, waktu_masuk, tujuan, catatan) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param('ssssss', $nama, $jurusan, $tanggal, $waktu_masuk, $tujuan, $catatan);
        
        if ($stmt->execute()) {
            sendResponse('success', 'Data kunjungan berhasil disimpan!', ['insert_id' => $stmt->insert_id]);
        } else {
            sendResponse('error', 'Gagal menyimpan data: ' . $stmt->error);
        }
    }

    if ($action === 'read_kunjungan' || $action === 'readVisit' || $action === 'get_kunjungan') {
        $query = "SELECT * FROM kunjungan ORDER BY tanggal DESC, waktu_masuk DESC";
        $result = $mysqli->query($query);
        
        $rows = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        
        sendResponse('success', 'Data berhasil diambil', $rows);
    }

    if ($action === 'update_kunjungan' || $action === 'updateVisit') {
        $id = (int)getParam('id');
        if (!$id) {
            sendResponse('error', 'ID kunjungan diperlukan');
        }

        $nama = getParam('nama');
        $jurusan = getParam('jurusan');
        $tanggal = getParam('tanggal');
        $waktu_masuk = getParam('waktu_masuk');
        $tujuan = getParam('tujuan');
        $catatan = getParam('catatan');

        $stmt = $mysqli->prepare("UPDATE kunjungan SET nama=?, jurusan=?, tanggal=?, waktu_masuk=?, tujuan=?, catatan=? WHERE id=?");
        $stmt->bind_param('ssssssi', $nama, $jurusan, $tanggal, $waktu_masuk, $tujuan, $catatan, $id);
        
        if ($stmt->execute()) {
            sendResponse('success', 'Data kunjungan berhasil diperbarui!');
        } else {
            sendResponse('error', 'Gagal update: ' . $stmt->error);
        }
    }

    if ($action === 'delete_kunjungan' || $action === 'deleteVisit') {
        $id = (int)getParam('id');
        if (!$id) {
            sendResponse('error', 'ID diperlukan');
        }
        
        $stmt = $mysqli->prepare("DELETE FROM kunjungan WHERE id = ?");
        $stmt->bind_param('i', $id);
        
        if ($stmt->execute()) {
            sendResponse('success', 'Data kunjungan berhasil dihapus!');
        } else {
            sendResponse('error', 'Gagal menghapus: ' . $stmt->error);
        }
    }

    // ==================== PEMINJAMAN ENDPOINTS ====================
    
    if ($action === 'tambah_peminjaman' || $action === 'create_peminjaman' || $action === 'addLoan') {
        $nama = getParam('nama');
        $nim = getParam('nim');
        $prodi = getParam('prodi');
        $hp = getParam('hp');
        $alamat = getParam('alamat');
        $tgl = getParam('tgl') ?: date('Y-m-d');
        $kondisi = getParam('kondisi');
        $kategori = getParam('kategori');
        $judul = getParam('judul');

        // Validasi
        $missing = validateRequired([
            'nama' => $nama,
            'nim' => $nim,
            'judul' => $judul
        ]);

        if (!empty($missing)) {
            sendResponse('error', 'Data tidak lengkap: ' . implode(', ', $missing));
        }

        // Insert
        $stmt = $mysqli->prepare("INSERT INTO peminjaman (nama, nim, prodi, hp, alamat, tgl, kondisi, kategori, judul, status) VALUES (?,?,?,?,?,?,?,?,?,'dipinjam')");
        $stmt->bind_param('sssssssss', $nama, $nim, $prodi, $hp, $alamat, $tgl, $kondisi, $kategori, $judul);
        
        if ($stmt->execute()) {
            sendResponse('success', 'Data peminjaman berhasil disimpan!', ['insert_id' => $stmt->insert_id]);
        } else {
            sendResponse('error', 'Gagal menyimpan: ' . $stmt->error);
        }
    }

    if ($action === 'read_peminjaman' || $action === 'readLoan' || $action === 'get_peminjaman') {
        $result = $mysqli->query("SELECT * FROM peminjaman ORDER BY id DESC");
        $rows = [];
        if ($result) {
            while ($r = $result->fetch_assoc()) {
                $rows[] = $r;
            }
        }
        sendResponse('success', 'Data berhasil diambil', $rows);
    }

    if ($action === 'update_peminjaman' || $action === 'updateLoan') {
        $id = (int)getParam('id');
        if (!$id) {
            sendResponse('error', 'ID peminjaman diperlukan');
        }

        $nama = getParam('nama');
        $nim = getParam('nim');
        $prodi = getParam('prodi');
        $hp = getParam('hp');
        $alamat = getParam('alamat');
        $tgl = getParam('tgl');
        $kondisi = getParam('kondisi');
        $kategori = getParam('kategori');
        $judul = getParam('judul');
        $status = getParam('status') ?: 'dipinjam';

        $stmt = $mysqli->prepare("UPDATE peminjaman SET nama=?, nim=?, prodi=?, hp=?, alamat=?, tgl=?, kondisi=?, kategori=?, judul=?, status=? WHERE id=?");
        $stmt->bind_param('ssssssssssi', $nama, $nim, $prodi, $hp, $alamat, $tgl, $kondisi, $kategori, $judul, $status, $id);
        
        if ($stmt->execute()) {
            sendResponse('success', 'Data peminjaman berhasil diperbarui!');
        } else {
            sendResponse('error', 'Gagal update: ' . $stmt->error);
        }
    }

    if ($action === 'delete_peminjaman' || $action === 'deleteLoan') {
        $id = (int)getParam('id');
        if (!$id) {
            sendResponse('error', 'ID diperlukan');
        }
        
        // Delete related pengembalian first
        $mysqli->query("DELETE FROM pengembalian WHERE peminjaman_id = $id");
        
        $stmt = $mysqli->prepare("DELETE FROM peminjaman WHERE id = ?");
        $stmt->bind_param('i', $id);
        
        if ($stmt->execute()) {
            sendResponse('success', 'Data peminjaman berhasil dihapus!');
        } else {
            sendResponse('error', 'Gagal menghapus: ' . $stmt->error);
        }
    }

    // ==================== PENGEMBALIAN ENDPOINTS ====================
    
    if ($action === 'create_pengembalian' || $action === 'addReturn' || $action === 'add_return') {
        $nama = getParam('nama');
        $judul = getParam('judul');
        $tanggal_pinjam = getParam('tglPinjam') ?: getParam('tanggal_pinjam');
        $tanggal_kembali = getParam('tglKembali') ?: getParam('tanggal_kembali');
        $tanggal_dikembalikan = getParam('tglDikembalikan') ?: getParam('tanggal_dikembalikan') ?: date('Y-m-d');
        $denda = (int)getParam('denda');

        // Validasi
        $missing = validateRequired([
            'nama' => $nama,
            'judul' => $judul,
            'tanggal_pinjam' => $tanggal_pinjam
        ]);

        if (!empty($missing)) {
            sendResponse('error', 'Data tidak lengkap: ' . implode(', ', $missing));
        }

        // Find related peminjaman
        $peminjaman_id = 0;
        $stmt = $mysqli->prepare("SELECT id FROM peminjaman WHERE nama=? AND judul=? AND status='dipinjam' ORDER BY tgl DESC LIMIT 1");
        $stmt->bind_param('ss', $nama, $judul);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $peminjaman_id = (int)$row['id'];
            
            // Update status peminjaman
            $updateStmt = $mysqli->prepare("UPDATE peminjaman SET status='dikembalikan' WHERE id=?");
            $updateStmt->bind_param('i', $peminjaman_id);
            $updateStmt->execute();
        }

        // Insert pengembalian
        $insertStmt = $mysqli->prepare("INSERT INTO pengembalian (peminjaman_id, nama, judul, tanggal_pinjam, tanggal_kembali, tanggal_dikembalikan, denda) VALUES (?,?,?,?,?,?,?)");
        $insertStmt->bind_param('isssssi', $peminjaman_id, $nama, $judul, $tanggal_pinjam, $tanggal_kembali, $tanggal_dikembalikan, $denda);
        
        if ($insertStmt->execute()) {
            sendResponse('success', 'Data pengembalian berhasil disimpan!', [
                'denda' => $denda,
                'peminjaman_id' => $peminjaman_id
            ]);
        } else {
            sendResponse('error', 'Gagal menyimpan: ' . $insertStmt->error);
        }
    }

    if ($action === 'read_pengembalian' || $action === 'readReturn' || $action === 'get_returns') {
        $result = $mysqli->query("SELECT * FROM pengembalian ORDER BY id DESC");
        $rows = [];
        if ($result) {
            while ($r = $result->fetch_assoc()) {
                $rows[] = $r;
            }
        }
        sendResponse('success', 'Data berhasil diambil', $rows);
    }

    if ($action === 'update_pengembalian' || $action === 'updateReturn') {
        $id = (int)getParam('id');
        if (!$id) {
            sendResponse('error', 'ID pengembalian diperlukan');
        }

        $nama = getParam('nama');
        $judul = getParam('judul');
        $tanggal_pinjam = getParam('tanggal_pinjam');
        $tanggal_kembali = getParam('tanggal_kembali');
        $tanggal_dikembalikan = getParam('tanggal_dikembalikan');

        // Recalculate denda
        $denda = 0;
        if ($tanggal_kembali && $tanggal_dikembalikan) {
            try {
                $tglKembali = new DateTime($tanggal_kembali);
                $tglDikembalikan = new DateTime($tanggal_dikembalikan);
                
                if ($tglDikembalikan > $tglKembali) {
                    $diff = $tglKembali->diff($tglDikembalikan)->days;
                    $denda = $diff * $dendaPerHari;
                }
            } catch (Exception $e) {
                // Skip if date invalid
            }
        }

        $stmt = $mysqli->prepare("UPDATE pengembalian SET nama=?, judul=?, tanggal_pinjam=?, tanggal_kembali=?, tanggal_dikembalikan=?, denda=? WHERE id=?");
        $stmt->bind_param('sssssii', $nama, $judul, $tanggal_pinjam, $tanggal_kembali, $tanggal_dikembalikan, $denda, $id);
        
        if ($stmt->execute()) {
            sendResponse('success', 'Data pengembalian berhasil diperbarui!', ['denda' => $denda]);
        } else {
            sendResponse('error', 'Gagal update: ' . $stmt->error);
        }
    }

    if ($action === 'delete_pengembalian' || $action === 'deleteReturn') {
        $id = (int)getParam('id');
        if (!$id) {
            sendResponse('error', 'ID diperlukan');
        }
        
        $stmt = $mysqli->prepare("DELETE FROM pengembalian WHERE id = ?");
        $stmt->bind_param('i', $id);
        
        if ($stmt->execute()) {
            sendResponse('success', 'Data pengembalian berhasil dihapus!');
        } else {
            sendResponse('error', 'Gagal menghapus: ' . $stmt->error);
        }
    }

    // ==================== UTILITY ENDPOINTS ====================
    
    if ($action === 'getAll') {
        $output = [
            'peminjaman' => [],
            'pengembalian' => [],
            'kunjungan' => []
        ];
        
        // Get peminjaman
        $r1 = $mysqli->query("SELECT * FROM peminjaman ORDER BY id DESC");
        if ($r1) {
            while ($row = $r1->fetch_assoc()) {
                $output['peminjaman'][] = $row;
            }
        }
        
        // Get pengembalian
        $r2 = $mysqli->query("SELECT * FROM pengembalian ORDER BY id DESC");
        if ($r2) {
            while ($row = $r2->fetch_assoc()) {
                $output['pengembalian'][] = $row;
            }
        }
        
        // Get kunjungan
        $r3 = $mysqli->query("SELECT * FROM kunjungan ORDER BY tanggal DESC, waktu_masuk DESC");
        if ($r3) {
            while ($row = $r3->fetch_assoc()) {
                $output['kunjungan'][] = $row;
            }
        }
        
        echo json_encode($output);
        exit;
    }

    // ==================== STATISTICS ENDPOINTS ====================
    
    if ($action === 'getStats') {
        $stats = [];
        
        // Total peminjaman
        $result = $mysqli->query("SELECT COUNT(*) as total FROM peminjaman");
        $stats['total_peminjaman'] = $result->fetch_assoc()['total'];
        
        // Total pengembalian
        $result = $mysqli->query("SELECT COUNT(*) as total FROM pengembalian");
        $stats['total_pengembalian'] = $result->fetch_assoc()['total'];
        
        // Total kunjungan
        $result = $mysqli->query("SELECT COUNT(*) as total FROM kunjungan");
        $stats['total_kunjungan'] = $result->fetch_assoc()['total'];
        
        // Buku sedang dipinjam
        $result = $mysqli->query("SELECT COUNT(*) as total FROM peminjaman WHERE status='dipinjam'");
        $stats['buku_dipinjam'] = $result->fetch_assoc()['total'];
        
        // Total denda
        $result = $mysqli->query("SELECT SUM(denda) as total FROM pengembalian");
        $stats['total_denda'] = (int)$result->fetch_assoc()['total'];
        
        // Kunjungan hari ini
        $result = $mysqli->query("SELECT COUNT(*) as total FROM kunjungan WHERE tanggal = CURDATE()");
        $stats['kunjungan_hari_ini'] = $result->fetch_assoc()['total'];
        
        sendResponse('success', 'Statistik berhasil diambil', $stats);
    }

    // ==================== DEFAULT RESPONSE ====================
    
    sendResponse('error', 'Action tidak dikenali: ' . htmlspecialchars($action));

} catch (Exception $e) {
    http_response_code(500);
    sendResponse('error', 'Server error: ' . $e->getMessage());
} finally {
    if (isset($mysqli)) {
        $mysqli->close();
    }
}
?>