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

                $dir = '../users/' . $user_id . ' - ' . $name . '/profile/';

                if (file_exists($dir)) {
                    unlink($dir . $userProfile);
                    echo "ok";
                }
            }
        }
    } catch (PDOException $e) {
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
        exit();
    }

    $remove = $conn->prepare("UPDATE [user] SET profile = '' WHERE user_id = :user_id");
    $remove->bindParam(":user_id", $user_id);
    $remove->execute();
    // echo "ok";
    exit();
} else {
    header("location: config.php?logout=true");
}
