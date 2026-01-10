<?php

include("../../config/conn.php");

// ORIGINAL
$id = trim(htmlspecialchars($_POST['user_id']));
if (isset($_POST['areas'])) {
    $areas = implode(', ', $_POST['areas']);
} else {
    $areas = '';
}

try {
    $selectUser = $conn->prepare("SELECT admin, region FROM [user] WHERE user_id = :user_id");
    $selectUser->bindParam(":user_id", $id);
    $selectUser->execute();

    $fetchUser = $selectUser->fetchAll(PDO::FETCH_OBJ);

    if (count($fetchUser) == 1) {

        $update = $conn->prepare("UPDATE [user] SET areas = :areas WHERE user_id =:user_id");
        $update->bindParam(":areas", $areas);
        $update->bindParam(":user_id", $id);
        $update->execute();

        echo "success";
        exit();
    }
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo $e->getMessage();
    exit();
}
