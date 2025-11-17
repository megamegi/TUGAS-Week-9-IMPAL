<?php
include_once __DIR__ . '/../Models/Mahasiswa.php';

class MahasiswaController {
    
    private $errors = [];
    
    public function validate($nim, $nama, $email, $jurusan, $password, $angkatan, $noHp = '', $isEdit = false, $nim_old = null) {
        $this->errors = [];
        
        // Validasi NIM
        if (empty($nim)) {
            $this->errors['nim'] = 'NIM tidak boleh kosong';
        } elseif (strlen($nim) > 20) {
            $this->errors['nim'] = 'NIM tidak boleh melebihi 20 karakter';
        } elseif (!$isEdit || ($isEdit && $nim !== $nim_old)) {
            // Cek duplikat NIM (kecuali saat edit dengan NIM yang sama)
            if (Mahasiswa::getByNim($nim) !== null) {
                $this->errors['nim'] = 'NIM sudah digunakan. Silakan gunakan NIM lain.';
            }
        }
        
        // Validasi Nama
        if (empty($nama)) {
            $this->errors['nama'] = 'Nama tidak boleh kosong';
        } elseif (strlen($nama) > 100) {
            $this->errors['nama'] = 'Nama tidak boleh melebihi 100 karakter';
        }
        
        // Validasi Email
        if (empty($email)) {
            $this->errors['email'] = 'Email tidak boleh kosong';
        } elseif (strlen($email) > 100) {
            $this->errors['email'] = 'Email tidak boleh melebihi 100 karakter';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors['email'] = 'Format email tidak valid. Email harus mengandung @ dan format yang benar.';
        } else {
            // Cek duplikat email
            $existingEmail = Mahasiswa::getByEmail($email);
            if ($existingEmail !== null) {
                // Jika edit, cek apakah email yang sama milik mahasiswa yang sama
                if ($isEdit && $nim_old) {
                    $existingMahasiswa = Mahasiswa::getByNim($nim_old);
                    if ($existingMahasiswa && $existingMahasiswa['email'] !== $email) {
                        $this->errors['email'] = 'Email sudah digunakan. Silakan gunakan email lain.';
                    }
                } else {
                    // Jika tambah baru, email tidak boleh duplikat
                    $this->errors['email'] = 'Email sudah digunakan. Silakan gunakan email lain.';
                }
            }
        }
        
        // Validasi Password
        if (!$isEdit && empty($password)) {
            $this->errors['password'] = 'Password tidak boleh kosong';
        }
        
        // Validasi Angkatan
        if (empty($angkatan)) {
            $this->errors['angkatan'] = 'Angkatan tidak boleh kosong';
        } elseif (!is_numeric($angkatan)) {
            $this->errors['angkatan'] = 'Angkatan harus berupa angka (integer), bukan teks';
        } elseif (!ctype_digit($angkatan)) {
            $this->errors['angkatan'] = 'Angkatan harus berupa bilangan bulat positif';
        } elseif ((int)$angkatan < 2000 || (int)$angkatan > 2100) {
            $this->errors['angkatan'] = 'Angkatan harus antara 2000 dan 2100';
        }
        
        // Validasi NoHP
        if (!empty($noHp)) {
            // Hapus karakter non-digit untuk validasi
            $digitsOnly = preg_replace('/[^0-9]/', '', $noHp);
            if (strlen($digitsOnly) > 12) {
                $this->errors['nohp'] = 'NoHP tidak boleh melebihi 12 digit';
            }
        }
        
        return empty($this->errors);
    }
    
    public function getErrors() {
        return $this->errors;
    }
    
    public function add($nim, $nama, $email, $jurusan, $password = '', $angkatan = '', $noHp = '') {
        if (!$this->validate($nim, $nama, $email, $jurusan, $password, $angkatan, $noHp, false)) {
            return false;
        }
        
        try {
            $mahasiswa = new Mahasiswa($nim, $nama, $email, $jurusan, $password, $angkatan, $noHp);
            $mahasiswa->save();
            return true;
        } catch (Exception $e) {
            // Tangani error database (seperti duplicate entry)
            $errorMessage = $e->getMessage();
            if (strpos($errorMessage, 'Duplicate entry') !== false) {
                if (strpos($errorMessage, 'Email') !== false) {
                    $this->errors['email'] = 'Email sudah digunakan. Silakan gunakan email lain.';
                } elseif (strpos($errorMessage, 'nim') !== false || strpos($errorMessage, 'NIM') !== false) {
                    $this->errors['nim'] = 'NIM sudah digunakan. Silakan gunakan NIM lain.';
                } else {
                    $this->errors['general'] = 'Data sudah ada di database.';
                }
            } else {
                $this->errors['general'] = 'Terjadi kesalahan saat menyimpan data: ' . $errorMessage;
            }
            return false;
        }
    }

    public function update($nim_old, $nama, $email, $jurusan, $nim_new = null, $password = '', $angkatan = '', $noHp = '') {
        // Untuk update, kita perlu menggunakan nim_old sebagai identifier
        // Jika nim_new tidak diberikan, gunakan nim_old
        $nim = $nim_new ?? $nim_old;
        
        if (!$this->validate($nim, $nama, $email, $jurusan, $password, $angkatan, $noHp, true, $nim_old)) {
            return false;
        }
        
        try {
            $mahasiswa = new Mahasiswa($nim, $nama, $email, $jurusan, $password, $angkatan, $noHp);
            // Pass nim_old untuk WHERE clause di update, dan flag untuk update password jika ada
            $mahasiswa->update($nim_old, !empty($password));
            return true;
        } catch (Exception $e) {
            // Tangani error database (seperti duplicate entry)
            $errorMessage = $e->getMessage();
            if (strpos($errorMessage, 'Duplicate entry') !== false) {
                if (strpos($errorMessage, 'Email') !== false) {
                    $this->errors['email'] = 'Email sudah digunakan. Silakan gunakan email lain.';
                } elseif (strpos($errorMessage, 'nim') !== false || strpos($errorMessage, 'NIM') !== false) {
                    $this->errors['nim'] = 'NIM sudah digunakan. Silakan gunakan NIM lain.';
                } else {
                    $this->errors['general'] = 'Data sudah ada di database.';
                }
            } else {
                $this->errors['general'] = 'Terjadi kesalahan saat mengupdate data: ' . $errorMessage;
            }
            return false;
        }
    }

    public function delete($nim) {
        Mahasiswa::delete($nim);
    }

    public function viewAll() {
        $mahasiswaList = Mahasiswa::getAll();
        if ($mahasiswaList === false) {
            $mahasiswaList = [];
        }
        include __DIR__ . '/../Views/mahasiswaList.php';
    }

    public function view($nim) {
        $mahasiswa = Mahasiswa::getByNim($nim);
        include __DIR__ . '/../Views/mahasiswaDetail.php';
    }

    public function showAddForm($errors = []) {
        $this->errors = $errors;
        include __DIR__ . '/../Views/mahasiswaForm.php';
    }

    public function showEditForm($nim, $errors = []) {
        $mahasiswa = Mahasiswa::getByNim($nim);
        if ($mahasiswa) {
            // Jika ada POST data (dari error), merge dengan data mahasiswa
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
                $mahasiswa['nama'] = $_POST['nama'] ?? $mahasiswa['nama'];
                $mahasiswa['email'] = $_POST['email'] ?? $mahasiswa['email'];
                $mahasiswa['jurusan'] = $_POST['jurusan'] ?? $mahasiswa['jurusan'];
                $mahasiswa['angkatan'] = $_POST['angkatan'] ?? $mahasiswa['angkatan'];
                $mahasiswa['nohp'] = $_POST['nohp'] ?? $mahasiswa['nohp'] ?? '';
            }
            $this->errors = $errors;
            include __DIR__ . '/../Views/mahasiswaForm.php';
        } else {
            header('Location: index.php');
            exit;
        }
    }
}
?>
