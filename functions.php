<?php
function fetch_data($connect,$sql){
    $stmt = $connect->prepare($sql);
    $stmt->execute();
    $row = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $row;
}
?>