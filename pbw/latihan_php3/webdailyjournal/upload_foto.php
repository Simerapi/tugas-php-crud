<?php
function upload_foto($File) {
    $uploadOk = 1;
    $hasil = array();
    $message = '';

    // Mengambil properti file yang diupload
    $FileName = $File['name'];
    $TmpLocation = $File['tmp_name'];
    $FileSize = $File['size'];

    // Mengambil ekstensi file dan mengubah ke huruf kecil
    $FileExt = explode('.', $FileName);
    $FileExt = strtolower(end($FileExt));

    // Daftar ekstensi gambar yang diizinkan
    $Allowed = array('jpg', 'png', 'gif', 'jpeg');

// Check file size (maksimal 5 MB)
    if ($FileSize > 5242880) {
        $message .= "Sorry, your file is too large, max 5MB. ";
        $uploadOk = 0;
    }

    // Cek format file
    if (!in_array($FileExt, $Allowed)) {
        $message .= "Sorry, only JPG, JPEG, PNG & GIF files are allowed. ";
        $uploadOk = 0;
    }

    // Cek apakah lolos semua validasi
    if ($uploadOk == 0) {
        $message .= "Sorry, your file was not uploaded. ";
        $hasil['status'] = false;
    } else {
        // Buat nama file baru unik berdasarkan tanggal & jam agar tidak menimpa file lama
        $NewName = date("YmdHis") . '.' . $FileExt;
        $UploadDestination = "img/" . $NewName;

        if (move_uploaded_file($TmpLocation, $UploadDestination)) {
            $message = $NewName;
            $hasil['status'] = true;
        } else {
            $message = "Sorry, there was an error uploading your file. ";
            $hasil['status'] = false;
        }
    }

    $hasil['message'] = $message;
    return $hasil;
}
?>