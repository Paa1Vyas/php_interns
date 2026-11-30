<?php
function fetch_data($connect,$sql){
    $stmt = $connect->prepare($sql);
    $stmt->execute();
    $row = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $row;
}

function fetch_single_data($connect, $sql, $params = [])
{
    $id = $params['id'] ?? 0;

    if (!is_numeric($id) || $id <= 0) {
        return "Please pass a valid Product ID";
    }

    $stmt = $connect->prepare($sql);

    $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>