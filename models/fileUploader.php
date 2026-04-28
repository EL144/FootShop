<?php
class FileUploader {
    public function upload($file, $targetDir) {
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = basename($file["name"]);
        $targetFilePath = $targetDir . $fileName;
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

        $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
        if (in_array(strtolower($fileType), $allowTypes)) {
            $newFileName = time() . '_' . $fileName;
            $targetPath = $targetDir . $newFileName;

            if (move_uploaded_file($file["tmp_name"], $targetPath)) {
                return $newFileName;
            }
        }
        return false;
    }
}