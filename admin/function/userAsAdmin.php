<?php

include("config.php");

$name = trim(htmlspecialchars($_POST['user']));
if (isset($_POST['user_region'])) {
    $region = trim($_POST['user_region']);
}
$default = trim(htmlspecialchars($_POST['admin']));
$id = trim(htmlspecialchars($_POST['user_id']));
$person_name = htmlspecialchars($_POST['person_name']);
$person_name = trim($person_name);
$role = trim(htmlspecialchars($_POST['role']));

$userKey = htmlspecialchars($_POST['userKey']);
$userToken = hash_hmac('sha256', 'Set user to admin', $userKey);

try {
    if (hash_equals($userToken, $_POST['userToken'])) {
        $checkName = $conn->prepare("SELECT rm FROM [user] WHERE rm = :rm");
        $checkName->bindParam(":rm", $name);
        $checkName->execute();

        $fetchValidation = $checkName->fetchAll(PDO::FETCH_OBJ);

        if (count($fetchValidation) > 1) {
            foreach ($fetchValidation as $recentUser) {
                $users = $recentUser->rm;
                if ($name == $users) {
                    echo "existed";
                    exit();
                }
            }
        } else {

            $selectUser = $conn->prepare("SELECT admin FROM [user] WHERE user_id = :user_id AND rm = :rm");
            $selectUser->bindParam(":user_id", $id);
            $selectUser->bindParam(":rm", $person_name);
            $selectUser->execute();

            $fetchUser = $selectUser->fetchAll(PDO::FETCH_OBJ);

            if (count($fetchUser) == 1) {
                $access = $fetchUser[0]->admin;

                $dir = "../../users/" . $id . " - " . $person_name;

                // ADMIN
                if ($access == 1) {
                    // JUST RENAMING THE ADMIN AND ITS FOLDER
                    if ($role == "admin") {
                        $admin = $conn->prepare("UPDATE [user] SET rm = :rm, region = :region, firstLogin = 1 WHERE user_id = :user_id");
                        $admin->bindParam(":rm", $name);
                        $admin->bindParam(":region", $default);
                        $admin->bindParam(":user_id", $id);
                        $admin->execute();

                        if (file_exists($dir)) {
                            if (rename($dir, "../../users/" . $id . " - " . $name)) {
                                echo "success";
                                exit();
                            } else {
                                echo "failed";
                                exit();
                            }
                        } else {
                            echo "Directory does not exists: " . $dir;
                            exit();
                        }
                    } elseif ($role == "user") {
                        if ($name == $person_name) {
                            $setToUser = $conn->prepare("UPDATE [user] SET admin = 0, region = :region, firstLogin = 1 WHERE user_id = :user_id");
                            $setToUser->bindParam(":region", $region);
                            $setToUser->bindParam(":user_id", $id);
                            $setToUser->execute();

                            echo "user";
                            exit();
                        } else {
                            $adminToUser = $conn->prepare("UPDATE [user] SET admin = 0, rm = :rm, region = :region, firstLogin = 1 WHERE user_id = :user_id");
                            $adminToUser->bindParam(":rm", $name);
                            $adminToUser->bindParam(":region", $region);
                            $adminToUser->bindParam(":user_id", $id);
                            $adminToUser->execute();

                            if (file_exists($dir)) {
                                if (rename($dir, "../../users/" . $id . " - " . $name)) {
                                    echo "user";
                                    exit();
                                } else {
                                    echo "failed";
                                    exit();
                                }
                            } else {
                                echo "Directory does not exists: " . $dir;
                                exit();
                            }
                        }
                    }
                    // UPDATING THE ADMIN
                    else {
                        $adminToUser = $conn->prepare("UPDATE [user] SET admin = 0, rm = :rm, region = :region, firstLogin = 1 WHERE user_id = :user_id");
                        $adminToUser->bindParam(":rm", $name);
                        $adminToUser->bindParam(":region", $region);
                        $adminToUser->bindParam(":user_id", $id);
                        $adminToUser->execute();

                        if (file_exists($dir)) {
                            if (rename($dir, "../../users/" . $id . " - " . $name)) {
                                echo "user";
                                exit();
                            } else {
                                echo "failed";
                                exit();
                            }
                        } else {
                            echo "Directory does not exists: " . $dir;
                            exit();
                        }
                    }
                }
                // END OF ADMIN
                else {
                    if ($role == "user") {

                        if ($name == $person_name) {
                            $updateRegion = $conn->prepare("UPDATE [user] SET admin = 0, region = :region, firstLogin = 1 WHERE user_id = :user_id");
                            $updateRegion->bindParam(":region", $region);
                            $updateRegion->bindParam(":user_id", $id);
                            $updateRegion->execute();

                            echo "success";
                            exit();
                        } else {
                            $update = $conn->prepare("UPDATE [user] SET rm = :rm, region = :region, firstLogin = 1 WHERE user_id =:user_id");
                            $update->bindParam(":rm", $name);
                            $update->bindParam(":region", $region);
                            $update->bindParam(":user_id", $id);
                            $update->execute();

                            if (file_exists($dir)) {
                                if (rename($dir, "../../users/" . $id . " - " . $name)) {
                                    echo "success";
                                    exit();
                                } else {
                                    echo "failed";
                                    exit();
                                }
                            } else {
                                echo "Directory does not exists: " . $dir;
                                exit();
                            }
                        }
                    } else {
                        $userToAdmin = $conn->prepare("UPDATE [user] SET admin = 1, rm = :rm, region = :region, firstLogin = 1 WHERE user_id = :user_id");
                        $userToAdmin->bindParam(":rm", $name);
                        $userToAdmin->bindParam(":region", $default);
                        $userToAdmin->bindParam(":user_id", $id);
                        $userToAdmin->execute();

                        if (file_exists($dir)) {
                            if (rename($dir, "../../users/" . $id . " - " . $name)) {
                                echo "admin";
                                exit();
                            } else {
                                echo "failed";
                                exit();
                            }
                        } else {
                            echo "Directory does not exists: " . $dir;
                            exit();
                        }
                    }
                }
            }
        }
    } else {
        echo "invalidcsrf";
        exit();
    }
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo $e->getMessage();
    exit();
}
