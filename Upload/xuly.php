<?php
    $TMChuaFileUpload = "./_files/";
    $filename = "";

    include "upload_module.php";

    $result_upload = uploadFileTo($TMChuaFileUpload, $filename);
    if($result_upload){
        $size = filesize($TMChuaFileUpload.$filename);
        $mime = mime_content_type($TMChuaFileUpload.$filename);
        header("Location: ./?msg=done&ten=$filename&kichthuoc=$size&mime=$mime");
    }else{
        header("Location: ./?msg=fail");
    }
?>