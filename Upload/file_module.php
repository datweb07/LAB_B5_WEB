<?php
function loadTextFile($fname){
    try{
        $handle = fopen($fname, "r+");
        $content = fread($handle, filesize($fname));
        fclose($handle);
        return $content;
    }catch(Exception $e){
        return false;
    }
}

function saveTextFile($fname, $content){
    try{
        $handle = fopen($fname, "w+");
        fwrite($handle, $content);
        fclose($handle);
    }catch(Exception $e){
        return false;
    }
}

function renameFile($fname, $fnew){
    try{
        rename($fname, $fnew);
    }catch(Exception $e){
        return false;
    }
}

function deleteFile($fname){
    try{
        unlink($fname);
    }catch(Exception $e){
        return false;
    }
}
?>