<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($mahasiswa) ? 'Edit' : 'Tambah'; ?> Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-2xl">
        <div class="bg-white rounded-lg shadow-md p-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">
                <?php echo isset($mahasiswa) ? 'Edit' : 'Tambah'; ?> Mahasiswa
            </h1>
            
            <?php if (!empty($this->errors)): ?>
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Terdapat kesalahan dalam pengisian form:</h3>
                            <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                                <?php foreach ($this->errors as $key => $error): ?>
                                    <?php if ($key !== 'general' && $key !== 'nim' && $key !== 'nama' && $key !== 'email' && $key !== 'password' && $key !== 'angkatan'): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                <?php if (isset($this->errors['general'])): ?>
                                    <li class="font-semibold"><?php echo htmlspecialchars($this->errors['general']); ?></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="index.php" class="space-y-6">
                <?php if (isset($mahasiswa)): ?>
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="nim_old" value="<?php echo htmlspecialchars($mahasiswa['nim'] ?? ''); ?>">
                <?php else: ?>
                    <input type="hidden" name="action" value="save">
                <?php endif; ?>
                
                <div>
                    <label for="nim" class="block text-sm font-medium text-gray-700 mb-2">
                        NIM <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="nim" 
                           name="nim" 
                           value="<?php echo htmlspecialchars($_POST['nim'] ?? $mahasiswa['nim'] ?? ''); ?>" 
                           <?php echo isset($mahasiswa) ? 'readonly' : 'required'; ?>
                           class="w-full px-4 py-2 border <?php echo isset($this->errors['nim']) ? 'border-red-500' : 'border-gray-300'; ?> rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent <?php echo isset($mahasiswa) ? 'bg-gray-100 cursor-not-allowed' : ''; ?>"
                           placeholder="Masukkan NIM">
                    <?php if (isset($this->errors['nim'])): ?>
                        <p class="mt-1 text-sm text-red-600"><?php echo htmlspecialchars($this->errors['nim']); ?></p>
                    <?php endif; ?>
                </div>
                
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="nama" 
                           name="nama" 
                           value="<?php echo htmlspecialchars($_POST['nama'] ?? $mahasiswa['nama'] ?? ''); ?>" 
                           required
                           class="w-full px-4 py-2 border <?php echo isset($this->errors['nama']) ? 'border-red-500' : 'border-gray-300'; ?> rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Masukkan Nama">
                    <?php if (isset($this->errors['nama'])): ?>
                        <p class="mt-1 text-sm text-red-600"><?php echo htmlspecialchars($this->errors['nama']); ?></p>
                    <?php endif; ?>
                </div>
                
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="<?php echo htmlspecialchars($_POST['email'] ?? $mahasiswa['email'] ?? ''); ?>" 
                           required
                           class="w-full px-4 py-2 border <?php echo isset($this->errors['email']) ? 'border-red-500' : 'border-gray-300'; ?> rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="contoh@email.com">
                    <?php if (isset($this->errors['email'])): ?>
                        <p class="mt-1 text-sm text-red-600"><?php echo htmlspecialchars($this->errors['email']); ?></p>
                    <?php endif; ?>
                </div>
                
                <div>
                    <label for="jurusan" class="block text-sm font-medium text-gray-700 mb-2">
                        Jurusan
                    </label>
                    <input type="text" 
                           id="jurusan" 
                           name="jurusan" 
                           value="<?php echo htmlspecialchars($_POST['jurusan'] ?? $mahasiswa['jurusan'] ?? ''); ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Masukkan Jurusan">
                </div>
                
                <div>
                    <label for="angkatan" class="block text-sm font-medium text-gray-700 mb-2">
                        Angkatan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="angkatan" 
                           name="angkatan" 
                           value="<?php echo htmlspecialchars($_POST['angkatan'] ?? $mahasiswa['angkatan'] ?? date('Y')); ?>" 
                           placeholder="Contoh: 2023" 
                           required
                           class="w-full px-4 py-2 border <?php echo isset($this->errors['angkatan']) ? 'border-red-500' : 'border-gray-300'; ?> rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           pattern="[0-9]{4}">
                    <?php if (isset($this->errors['angkatan'])): ?>
                        <p class="mt-1 text-sm text-red-600"><?php echo htmlspecialchars($this->errors['angkatan']); ?></p>
                    <?php endif; ?>
                </div>
                
                <div>
                    <label for="nohp" class="block text-sm font-medium text-gray-700 mb-2">
                        NoHP
                    </label>
                    <input type="text" 
                           id="nohp" 
                           name="nohp" 
                           value="<?php echo htmlspecialchars($_POST['nohp'] ?? $mahasiswa['nohp'] ?? ''); ?>" 
                           placeholder="Contoh: 081234567890" 
                           maxlength="12"
                           pattern="[0-9]*"
                           inputmode="numeric"
                           class="w-full px-4 py-2 border <?php echo isset($this->errors['nohp']) ? 'border-red-500' : 'border-gray-300'; ?> rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <?php if (isset($this->errors['nohp'])): ?>
                        <p class="mt-1 text-sm text-red-600"><?php echo htmlspecialchars($this->errors['nohp']); ?></p>
                    <?php endif; ?>
                    <p class="mt-1 text-xs text-gray-500">Maksimal 12 digit angka</p>
                </div>
                
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Password <?php if (isset($mahasiswa)): ?>
                            <span class="text-gray-500 text-xs font-normal">(Kosongkan jika tidak ingin mengubah)</span>
                        <?php else: ?>
                            <span class="text-red-500">*</span>
                        <?php endif; ?>
                    </label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           <?php echo !isset($mahasiswa) ? 'required' : ''; ?>
                           class="w-full px-4 py-2 border <?php echo isset($this->errors['password']) ? 'border-red-500' : 'border-gray-300'; ?> rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Masukkan Password">
                    <?php if (isset($this->errors['password'])): ?>
                        <p class="mt-1 text-sm text-red-600"><?php echo htmlspecialchars($this->errors['password']); ?></p>
                    <?php endif; ?>
                </div>
                
                <div class="flex gap-4 pt-4">
                    <button type="submit" 
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-200">
                        Simpan
                    </button>
                    <a href="index.php" 
                       class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-200 text-center">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

