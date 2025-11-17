<?php
include_once __DIR__ . '/../db.php'; // Database connection

class Mahasiswa {
    private $nim;
    private $nama;
    private $email;
    private $password; // Hash
    private $jurusan;
    private $angkatan;
    private $noHp;

    public function __construct($nim, $nama, $email, $jurusan = '', $password = '', $angkatan = '', $noHp = '') {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->email = $email;
        $this->jurusan = $jurusan;
        $this->password = $password;
        $this->angkatan = $angkatan;
        $this->noHp = $noHp;
    }

    // Getters
    public function getNim() { return $this->nim; }
    public function getNama() { return $this->nama; }
    public function getEmail() { return $this->email; }
    public function getJurusan() { return $this->jurusan; }

    // Setters
    public function setNama($nama) { $this->nama = $nama; }
    public function setEmail($email) { $this->email = $email; }
    public function setJurusan($jurusan) { $this->jurusan = $jurusan; }

    // Methods to interact with the database
    public function save() {
        global $conn;
        try {
            // Hash password
            if (!empty($this->password)) {
                // Jika password diberikan, hash password tersebut
                $hashedPassword = password_hash($this->password, PASSWORD_DEFAULT);
            } else {
                // Jika password kosong, gunakan default (hash dari nim sebagai default)
                $hashedPassword = password_hash($this->nim, PASSWORD_DEFAULT);
            }
            
            // Jika angkatan kosong, gunakan tahun saat ini sebagai default
            $angkatan = !empty($this->angkatan) ? $this->angkatan : date('Y');
            
            $query = "INSERT INTO mahasiswa (nim, nama, email, password, jurusan, Angkatan, NoHP) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->execute([$this->nim, $this->nama, $this->email, $hashedPassword, $this->jurusan, $angkatan, $this->noHp]);
            return true;
        } catch (PDOException $e) {
            // Handle database errors
            throw new Exception("Gagal menyimpan data: " . $e->getMessage());
        }
    }

    public function update($nim_old = null, $updatePassword = false) {
        global $conn;
        try {
            // Jika nim_old tidak diberikan, gunakan nim saat ini
            $where_nim = $nim_old ?? $this->nim;
            
            // Jika angkatan kosong, gunakan tahun saat ini sebagai default
            $angkatan = !empty($this->angkatan) ? $this->angkatan : date('Y');
            
            if ($updatePassword && !empty($this->password)) {
                // Hash password jika diubah
                $hashedPassword = password_hash($this->password, PASSWORD_DEFAULT);
                $query = "UPDATE mahasiswa SET nama = ?, email = ?, password = ?, jurusan = ?, Angkatan = ?, NoHP = ? WHERE nim = ?";
                $stmt = $conn->prepare($query);
                $stmt->execute([$this->nama, $this->email, $hashedPassword, $this->jurusan, $angkatan, $this->noHp, $where_nim]);
            } else {
                $query = "UPDATE mahasiswa SET nama = ?, email = ?, jurusan = ?, Angkatan = ?, NoHP = ? WHERE nim = ?";
                $stmt = $conn->prepare($query);
                $stmt->execute([$this->nama, $this->email, $this->jurusan, $angkatan, $this->noHp, $where_nim]);
            }
            return true;
        } catch (PDOException $e) {
            // Handle database errors
            throw new Exception("Gagal mengupdate data: " . $e->getMessage());
        }
    }

    public static function getAll() {
        global $conn;
        try {
            if (!$conn) {
                return [];
            }
            // Gunakan alias untuk memastikan nama kolom lowercase
            $query = "SELECT nim, nama, email, jurusan, Angkatan, NoHP FROM mahasiswa";
            $stmt = $conn->query($query);
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Normalisasi key array menjadi lowercase
            $normalized = [];
            foreach ($result as $row) {
                // Cek berbagai kemungkinan nama kolom (case-insensitive)
                $keys = array_keys($row);
                $nim = '';
                $nama = '';
                $email = '';
                $jurusan = '';
                
                $angkatan = '';
                $noHp = '';
                foreach ($keys as $key) {
                    $lowerKey = strtolower($key);
                    if ($lowerKey === 'nim') {
                        $nim = $row[$key];
                    } elseif ($lowerKey === 'nama') {
                        $nama = $row[$key];
                    } elseif ($lowerKey === 'email') {
                        $email = $row[$key];
                    } elseif ($lowerKey === 'jurusan') {
                        $jurusan = $row[$key];
                    } elseif ($lowerKey === 'angkatan') {
                        $angkatan = $row[$key];
                    } elseif ($lowerKey === 'nohp' || $lowerKey === 'no_hp') {
                        $noHp = $row[$key];
                    }
                }
                
                $normalized[] = [
                    'nim' => $nim,
                    'nama' => $nama,
                    'email' => $email,
                    'jurusan' => $jurusan,
                    'angkatan' => $angkatan,
                    'nohp' => $noHp
                ];
            }
            
            return $normalized;
        } catch (Exception $e) {
            return [];
        }
    }

    public static function getByNim($nim) {
        global $conn;
        try {
            if (!$conn) {
                return null;
            }
            $query = "SELECT nim, nama, email, jurusan, Angkatan, NoHP FROM mahasiswa WHERE nim = ?";
            $stmt = $conn->prepare($query);
            $stmt->execute([$nim]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$result) {
                return null;
            }
            
            // Normalisasi key array menjadi lowercase
            $keys = array_keys($result);
            $normalized = [];
            
            foreach ($keys as $key) {
                $lowerKey = strtolower($key);
                $normalized[$lowerKey] = $result[$key];
            }
            
            return $normalized;
        } catch (Exception $e) {
            return null;
        }
    }

    public static function getByEmail($email) {
        global $conn;
        try {
            if (!$conn) {
                return null;
            }
            $query = "SELECT nim, nama, email, jurusan, Angkatan, NoHP FROM mahasiswa WHERE email = ?";
            $stmt = $conn->prepare($query);
            $stmt->execute([$email]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$result) {
                return null;
            }
            
            // Normalisasi key array menjadi lowercase
            $keys = array_keys($result);
            $normalized = [];
            
            foreach ($keys as $key) {
                $lowerKey = strtolower($key);
                $normalized[$lowerKey] = $result[$key];
            }
            
            return $normalized;
        } catch (Exception $e) {
            return null;
        }
    }

    public static function delete($nim) {
        global $conn;
        $query = "DELETE FROM mahasiswa WHERE nim = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$nim]);
    }
}
?>
