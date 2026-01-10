<?php

include("../../config/conn.php");

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    $selectProfile = $conn->prepare("SELECT rm, profile FROM [user] WHERE user_id = :user_id");
    $selectProfile->bindParam(":user_id", $user_id);
    $selectProfile->execute();

    $fetchUser = $selectProfile->fetchAll(PDO::FETCH_OBJ);

    try {
        if ($fetchUser) {
            foreach ($fetchUser as $user) {
                $name = $user->rm;
                $userProfile = $user->profile;

                try {
                    $dir = '..\users\\' . $user_id . ' - ' . $name . '\profile\\';

                    if (file_exists($dir)) {
                        unlink($dir . $userProfile);
                    }
                } catch (Exception $e) {
                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                }
            }
        }
    } catch (PDOException $e) {
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
        echo "hi";
    }

    $remove = $conn->prepare("UPDATE [user] SET profile = '' WHERE user_id = :user_id");
    $remove->bindParam(":user_id", $user_id);
    $remove->execute();

    echo "ok";
} else {
    header("location: config.php?logout=true");
}
