<?php

use CodeIgniter\HTTP\Files\UploadedFile;

if (! function_exists('save_upload_image')) {
    // Simpan gambar ke public/images/{folder} dengan nama acak, kembalikan nama filenya
    function save_upload_image(UploadedFile $file, string $folder): string
    {
        $name = $file->getRandomName();
        $file->move(FCPATH . 'images/' . $folder, $name);
        return $name;
    }
}

if (! function_exists('delete_upload_image')) {
    // Hapus file gambar lama (basename dipakai supaya aman dari path aneh)
    function delete_upload_image(?string $name, string $folder): void
    {
        if (! $name) {
            return;
        }
        $path = FCPATH . 'images/' . $folder . '/' . basename($name);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}