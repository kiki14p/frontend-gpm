<?php
$targetDir = "uploads/";
if (!is_dir($targetDir)) {
  mkdir($targetDir, 0777, true);
}

if (!empty($_FILES["file"]["name"])) {
  $fileName = time() . "_" . basename($_FILES["file"]["name"]);
  $targetFile = $targetDir . $fileName;

  if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
    echo $fileName;
  } else {
    http_response_code(500);
    echo "Gagal upload file.";
  }
} else {
  http_response_code(400);
  echo "Tidak ada file.";
}
?>
