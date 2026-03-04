<?php
//Upload file lên thư mục _files trong thư mục web và giữ nguyên tên file là $oldfilename
function uploadFileTo($uploaddir, &$oldfilename){
    $filetam = $_FILES['uploadfile']['tmp_name'];
    $oldfilename = $_FILES['uploadfile']['name'];
    return move_uploaded_file($filetam, $uploaddir.$oldfilename);
}

//Upload file lên thư mục _files trong thư mục web và đổi tên file thành $newfilename
function uploadAndRenameFile($uploaddir, $newfilename){
    $filetam = $_FILES['uploadfile']['tmp_name'];
    return move_uploaded_file($filetam, $uploaddir.$newfilename);
}
?>