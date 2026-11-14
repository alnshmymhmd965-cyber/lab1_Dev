
<?php
    echo "name of server : " . $_SERVER['SERVER_SOFTWARE'] . "<br>"."<br>";

    echo "إسم النطاق الحالي : " . $_SERVER['HTTP_HOST'] ."<br>" . "<br>";

    echo "مسار الملف الحالي على السيرفر : " . $_SERVER['PHP_SELF'] ."<br>"."<br>";

    echo phpversion()."<br>";

    $courseName ="الاساسيات للويب ";
    echo "<br>" . $courseName ;
?>

