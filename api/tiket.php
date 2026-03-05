<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

include '../koneksi.php';

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$request = isset($_GET['action']) ? $_GET['action'] : '';

$response = [];

try {
    switch ($method) {
        case 'GET':
            if ($request === 'read' || $request === '') {
                // GET /api/tiket.php atau GET /api/tiket.php?action=read
                $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
                
                if ($id) {
                    // Ambil data tiket berdasarkan ID
                    $query = $koneksi->prepare("SELECT * FROM tiket WHERE id = ?");
                    $query->bind_param("i", $id);
                    $query->execute();
                    $result = $query->get_result();
                    
                    if ($result->num_rows > 0) {
                        $data = $result->fetch_assoc();
                        $response = [
                            'status' => 'success',
                            'data' => $data
                        ];
                    } else {
                        http_response_code(404);
                        $response = [
                            'status' => 'error',
                            'message' => 'Tiket tidak ditemukan'
                        ];
                    }
                } else {
                    // Ambil semua tiket
                    $query = $koneksi->prepare("SELECT * FROM tiket ORDER BY id DESC");
                    $query->execute();
                    $result = $query->get_result();
                    
                    $data = [];
                    while ($row = $result->fetch_assoc()) {
                        $data[] = $row;
                    }
                    
                    $response = [
                        'status' => 'success',
                        'message' => 'Data tiket berhasil diambil',
                        'total' => count($data),
                        'data' => $data
                    ];
                }
            }
            break;

        case 'POST':
            // POST /api/tiket.php - Tambah tiket baru
            $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
            
            if (empty($input['nama_pelanggan']) || empty($input['keluhan']) || 
                empty($input['tanggal_masuk']) || empty($input['status']) || empty($input['teknisi'])) {
                http_response_code(400);
                $response = [
                    'status' => 'error',
                    'message' => 'Semua field harus diisi'
                ];
                break;
            }
            
            $query = $koneksi->prepare("INSERT INTO tiket (nama_pelanggan, keluhan, tanggal_masuk, status, teknisi) 
                                       VALUES (?, ?, ?, ?, ?)");
            $query->bind_param("sssss", 
                $input['nama_pelanggan'], 
                $input['keluhan'], 
                $input['tanggal_masuk'], 
                $input['status'],
                $input['teknisi']
            );
            
            if ($query->execute()) {
                http_response_code(201);
                $response = [
                    'status' => 'success',
                    'message' => 'Tiket berhasil ditambahkan',
                    'id' => $koneksi->insert_id
                ];
            } else {
                http_response_code(500);
                $response = [
                    'status' => 'error',
                    'message' => 'Gagal menambahkan tiket: ' . $koneksi->error
                ];
            }
            break;

        case 'PUT':
            // PUT /api/tiket.php?id=X - Update tiket
            $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
            $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
            
            if (!$id) {
                http_response_code(400);
                $response = [
                    'status' => 'error',
                    'message' => 'ID tiket harus disediakan'
                ];
                break;
            }
            
            $checkQuery = $koneksi->prepare("SELECT id FROM tiket WHERE id = ?");
            $checkQuery->bind_param("i", $id);
            $checkQuery->execute();
            $checkResult = $checkQuery->get_result();
            
            if ($checkResult->num_rows === 0) {
                http_response_code(404);
                $response = [
                    'status' => 'error',
                    'message' => 'Tiket dengan ID ' . $id . ' tidak ditemukan'
                ];
                break;
            }
            
            // Validasi minimal 1 field yang diupdate
            if (empty($input) || count($input) === 0) {
                http_response_code(400);
                $response = [
                    'status' => 'error',
                    'message' => 'Minimal ada 1 field yang harus diupdate'
                ];
                break;
            }
            
            // Build update query dinamis
            $allowed_fields = ['nama_pelanggan', 'keluhan', 'tanggal_masuk', 'status', 'teknisi'];
            $update_parts = [];
            $values = [];
            $types = '';
            
            foreach ($allowed_fields as $field) {
                if (isset($input[$field]) && $input[$field] !== '' && $input[$field] !== null) {
                    $update_parts[] = "$field = ?";
                    $values[] = $input[$field];
                    $types .= 's';
                }
            }
            
            if (empty($update_parts)) {
                http_response_code(400);
                $response = [
                    'status' => 'error',
                    'message' => 'Tidak ada field yang valid untuk diupdate'
                ];
                break;
            }
            
            $values[] = $id;
            $types .= 'i';
            
            $query_str = "UPDATE tiket SET " . implode(', ', $update_parts) . " WHERE id = ?";
            $query = $koneksi->prepare($query_str);
            $query->bind_param($types, ...$values);
            
            if ($query->execute()) {
                if ($query->affected_rows > 0) {
                    $response = [
                        'status' => 'success',
                        'message' => 'Tiket berhasil diupdate'
                    ];
                } else {
                    // affected_rows = 0 bisa berarti nilai tidak berubah (sudah sama dengan database)
                    $response = [
                        'status' => 'success',
                        'message' => 'Update selesai (tidak ada perubahan data atau data sudah sesuai)'
                    ];
                }
            } else {
                http_response_code(500);
                $response = [
                    'status' => 'error',
                    'message' => 'Gagal mengupdate tiket: ' . $koneksi->error
                ];
            }
            break;

        case 'DELETE':
            // DELETE /api/tiket.php?id=X - Hapus tiket
            $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
            
            if (!$id) {
                http_response_code(400);
                $response = [
                    'status' => 'error',
                    'message' => 'ID tiket harus disediakan'
                ];
                break;
            }
            
            $query = $koneksi->prepare("DELETE FROM tiket WHERE id = ?");
            $query->bind_param("i", $id);
            
            if ($query->execute()) {
                if ($query->affected_rows > 0) {
                    $response = [
                        'status' => 'success',
                        'message' => 'Tiket berhasil dihapus'
                    ];
                } else {
                    http_response_code(404);
                    $response = [
                        'status' => 'error',
                        'message' => 'Tiket tidak ditemukan'
                    ];
                }
            } else {
                http_response_code(500);
                $response = [
                    'status' => 'error',
                    'message' => 'Gagal menghapus tiket: ' . $koneksi->error
                ];
            }
            break;

        default:
            http_response_code(405);
            $response = [
                'status' => 'error',
                'message' => 'Method tidak diizinkan'
            ];
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    $response = [
        'status' => 'error',
        'message' => 'Internal server error: ' . $e->getMessage()
    ];
}

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
