<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<?php
    include "file_module.php";
    if(isset($_POST['action'])){
        switch($_POST['action']){
            case "Lưu":
                saveTextFile("data.txt", $_POST['data']);
                break;

            case "Xóa":

                break;

            case "Đổi Tên":

                break;

            case "Di Chuyển":

                break;

            default: break;
        }
    }
?>

<form method="post" action="">
    <textarea name="data" style="width:400px; height:400px;">
<?php
        echo loadTextFile("data.txt");
?>
    </textarea><br />
    <input type="text" name="fname" /><br />
    <input type="submit" name="action" value="Lưu" />
    <input type="submit" name="action" value="Xóa" />
    <input type="submit" name="action" value="Đổi Tên" />
    <input type="submit" name="action" value="Di Chuyển" />
</form>

</body>
</html>