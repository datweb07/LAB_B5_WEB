<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>
<body>
<div style='color:red;'>
<?php
    if(isset($_GET['msg'])){
        if($_GET['msg'] && isset($_GET['ten']) && isset($_GET['kichthuoc']) && isset($_GET['mime'])){
            echo "File đã upload thành công!<br/>";
            echo "<b>Tên file: </b>".$_GET['ten']."<br/>";
            echo "<b>Kích thước: </b>".$_GET['kichthuoc']." B<br/>";
            echo "<b>MIME: </b>".$_GET['mime']."<br/>";
        }
        else
            echo "File upload không thành công!";
    }
?>
</div>

<form method="post" action="xuly.php" enctype="multipart/form-data">
    <input type="file" name="uploadfile" /><br/>
    <input type="submit" value="Upload" />
    <input type="reset" value="Hủy" />
</form>

<style>
form{
    width:500px;
    padding:10px;
    border:solid 1px gray;
    margin:0px auto;
}
</style>
</body>
</html>