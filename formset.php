<?php


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_once "dbconfig.php";
    // hIDDEN VALUE 
    $main = $_POST["main"];
    $met = $_POST["met"];



    if ($main === "first") {
        $f_value = $_POST["F_value"];
        try {

            $query = "UPDATE emloyees SET `complete`=1 WHERE id=? ; ";
            $data = $conn->prepare($query);
            $data->execute([$f_value]);
            $data = null;

            header("Location: /employee/E_list");
        } catch (Exception $e) {

            echo $e->getMessage();
        }
    }
    //  /////////////////  for Completed  ////////////////////////
    if ($main === "sec") {
        $f_value = $_POST["F_value"];
        try {
            $query = "UPDATE emloyees SET `complete`=0 WHERE id=? ; ";
            $data = $conn->prepare($query);
            $data->execute([$f_value]);
            $data = null;
            header("Location: /employee/E_list");
        } catch (Exception $e) {

            echo $e->getMessage();
        }
    }




    if ($met == "1") {
        $f_value = $_POST["F_value"];
        try {
            $query = "DELETE FROM emloyees WHERE id=? ;";
            $stmt = $conn->prepare($query);
            $stmt->execute([$f_value]);
            $stmt = null;
            header("Location: /employee/E_list");
        } catch (Exception $e) {

            echo $e->getMessage();
        }
    }
} else {

    echo "code not working ";
    // header("/employee/E_list");
}
