<?php
require("about_me.php");
echo "W013-EX02" . "<br/><HR>";

$link =
    mysqli_connect("localhost", "root", "", "myschool_C113181127")
    or die("failed to connect to MySQL database!</br>");

echo "Connected database successfully!</br>";

$sql = "SELECT * FROM students";
echo "SQL query string $sql <br/>";

if ($result = mysqli_query($link, $sql)) {
    echo "student data:<br/>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo $row["sno"] . "-" . $row["Name"] . "</br>";
    }
    mysqli_free_result($result);
}
mysqli_close($link);
