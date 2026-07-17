<?php
class SiswaController {
    private $model;

    public function __construct($model) {
        $this->model = $model;
    }

    public function getAll() {
        try {
            $stmt = $this->model->getAll();
            
            if (!$stmt) {
                throw new Exception("Query gagal dieksekusi");
            }
            
            $num = $stmt->rowCount();
            
            if ($num > 0) {
                $siswa_arr = array();
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $item = array(
                        "id" => intval($row['id']),
                        "nis" => $row['nis'],
                        "nama" => htmlspecialchars($row['nama']),
                        "kelas" => htmlspecialchars($row['kelas'])
                    );
                    array_push($siswa_arr, $item);
                }
                
                http_response_code(200);
                echo json_encode($siswa_arr);
            } else {
                http_response_code(200);
                echo json_encode(array("message" => "Tidak ada data ditemukan"));
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(array("error" => $e->getMessage()));
        }
    }
    
    public function getById($id) {
        try {
            $stmt = $this->model->getById($id);
            
            if (!$stmt) {
                throw new Exception("Query gagal dieksekusi");
            }
            
            $num = $stmt->rowCount();
            
            if ($num > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                $item = array(
                    "id" => intval($row['id']),
                    "nis" => $row['nis'],
                    "nama" => htmlspecialchars($row['nama']),
                    "kelas" => htmlspecialchars($row['kelas'])
                );
                
                http_response_code(200);
                echo json_encode($item);
            } else {
                http_response_code(404);
                echo json_encode(array("message" => "Data tidak ditemukan"));
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(array("error" => $e->getMessage()));
        }
    }
}
?>