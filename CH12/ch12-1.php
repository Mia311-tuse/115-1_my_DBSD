<?php
if (isset($_POST["Query"])) {
    $sql = stripslashes($_POST["Sql"]);
    echo "SQL指令:<b> $sql </b><br/>";
    $link = new mysqli("localhost", "root", "");
    mysqli_select_db($link, "myschool_c113181127");
    $result = @mysqli_query($link ,$sql);

    if(mysqli_affected_rows($link) != 0) {
        echo "錯誤代碼:".mysqli_error($link)."<br/>";
        echo "錯誤訊息:".mysqli_error($link)."<br/>";
    }else{
        echo "<br/><table border=1>";
        echo "<tr>";
        while ($meta = mysqli_fetch_field($result))
            echo "<td>" . $meta->name . "</td>";
        echo "</tr>";
        echo "</table>";
    }
} else {
    
    $sql = "SELECT * FROM students";
}
?>

<form>
    <textarea name="Sql" cols="50" action="ch12-1.php">
         <?php echo $sql ?>
      </textarea>
    <input type="submit" name="Query" value="查詢">
</form>