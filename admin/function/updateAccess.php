<?php

include("../../config/conn.php");

// ORIGINAL
$name = trim(htmlspecialchars($_POST['user']));
$region = trim($_POST['user_region']);
$default = trim(htmlspecialchars($_POST['admin']));
$id = trim(htmlspecialchars($_POST['user_id']));
$person_name = trim(htmlspecialchars($_POST['person_name']));
$role = trim(htmlspecialchars($_POST['role']));

$adminKey = htmlspecialchars($_POST['adminKey']);
$adminToken = hash_hmac('sha256', 'Set admin to user', $adminKey);

$root = "../../users/";

function renameUserProposals($conn, $rm, $person_name)
{
    try {
        $checkExistingName = $conn->prepare("SELECT manager FROM form WHERE manager = :manager");
        $checkExistingName->bindParam(":manager", $person_name);
        $checkExistingName->execute();

        $res = $checkExistingName->fetch(PDO::FETCH_OBJ);

        if ($res) {
            $rename = $conn->prepare("UPDATE form SET manager = :manager, rm = :rm WHERE manager = :person");
            $rename->bindParam(":manager", $rm);
            $rename->bindParam(":rm", $rm);
            $rename->bindParam(":person", $person_name);
            $rename->execute();

            $logs = $conn->prepare("UPDATE logs SET manager = :manager WHERE manager = :person");
            $logs->bindParam(":manager", $rm);
            $logs->bindParam(":person", $person_name);
            $logs->execute();
        }

        $checkNameOnRejected = $conn->prepare("SELECT manager FROM rejectedProposals WHERE manager = :manager");
        $checkNameOnRejected->bindParam(":manager", $person_name);
        $checkNameOnRejected->execute();

        $rejectedForm = $checkNameOnRejected->fetch(PDO::FETCH_OBJ);

        if ($rejectedForm) {
            $rejected = $conn->prepare("UPDATE rejectedProposals SET manager = :manager WHERE manager = :person");
            $rejected->bindParam(":manager", $rm);
            $rejected->bindParam(":person", $person_name);
            $rejected->execute();
        }

        // $updateBranches = $conn->prepare("UPDATE branches SET rm = :rm WHERE rm = :manager");
        // $updateBranches->bindParam(":rm", $rm);
        // $updateBranches->bindParam(":manager", $person_name);
        // $updateBranches->execute();

        $drafts = $conn->prepare("SELECT manager FROM drafts WHERE manager = :manager");
        $drafts->bindParam(":manager", $person_name);
        $drafts->execute();

        $userDrafts = $drafts->fetch(PDO::FETCH_OBJ);

        if ($userDrafts) {
            $updateDrafts = $conn->prepare("UPDATE drafts SET manager = :manager, regional_manager = :regional_manager WHERE manager = :old_manager");
            $updateDrafts->bindParam(":manager", $rm);
            $updateDrafts->bindParam(":regional_manager", $rm);
            $updateDrafts->bindParam(":old_manager", $person_name);
            $updateDrafts->execute();
        }
    } catch (PDOException $e) {
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    }
}

try {
    if (hash_equals($adminToken, $_POST['adminToken'])) {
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

            $selectUser = $conn->prepare("SELECT admin, region FROM [user] WHERE user_id = :user_id AND rm = :rm");
            $selectUser->bindParam(":user_id", $id);
            $selectUser->bindParam(":rm", $person_name);
            $selectUser->execute();

            $fetchUser = $selectUser->fetchAll(PDO::FETCH_OBJ);

            if (count($fetchUser) == 1) {
                $access = $fetchUser[0]->admin;
                $defaultRegion = $fetchUser[0]->region;

                // ADMIN
                if ($access == 1) {
                    // JUST RENAMING THE ADMIN AND ITS FOLDER
                    if ($role == "admin") {

                        renameUserProposals($conn, $name, $person_name);

                        $admin = $conn->prepare("UPDATE [user] SET rm = :rm, region = :region, firstLogin = 1 WHERE user_id = :user_id");
                        $admin->bindParam(":rm", $name);
                        $admin->bindParam(":region", $default);
                        $admin->bindParam(":user_id", $id);
                        $admin->execute();

                        // RENAME THE DIRECTORY ALSO
                        rename($root . $id . ' - ' . $person_name, $root . $id . ' - ' . $name);

                        echo "success";
                        exit();
                    } elseif ($role == "user") {
                        if ($name == $person_name) {
                            $setToUser = $conn->prepare("UPDATE [user] SET admin = 0, region = :region, firstLogin = 1 WHERE user_id = :user_id");
                            $setToUser->bindParam(":region", $region);
                            $setToUser->bindParam(":user_id", $id);
                            $setToUser->execute();

                            echo "user";
                            exit();
                        } else {

                            renameUserProposals($conn, $name, $person_name);

                            $adminToUser = $conn->prepare("UPDATE [user] SET admin = 0, rm = :rm, region = :region, firstLogin = 1 WHERE user_id = :user_id");
                            $adminToUser->bindParam(":rm", $name);
                            $adminToUser->bindParam(":region", $region);
                            $adminToUser->bindParam(":user_id", $id);
                            $adminToUser->execute();

                            // RENAME THE DIRECTORY ALSO
                            rename($root . $id . ' - ' . $person_name, $root . $id . ' - ' . $name);

                            echo "user";
                            exit();
                        }
                    }
                    // UPDATING THE ADMIN
                    else {

                        renameUserProposals($conn, $name, $person_name);

                        $adminToUser = $conn->prepare("UPDATE [user] SET admin = 0, rm = :rm, region = :region, firstLogin = 1 WHERE user_id = :user_id");
                        $adminToUser->bindParam(":rm", $name);
                        $adminToUser->bindParam(":region", $region);
                        $adminToUser->bindParam(":user_id", $id);
                        $adminToUser->execute();

                        // RENAME THE DIRECTORY ALSO
                        rename($root . $id . ' - ' . $person_name, $root . $id . ' - ' . $name);

                        echo "user";
                        exit();
                    }
                }
                // END OF ADMIN
                else {
                    if ($role == "user") {

                        renameUserProposals($conn, $name, $person_name);

                        $update = $conn->prepare("UPDATE [user] SET rm = :rm, region = :region, firstLogin = 1 WHERE user_id =:user_id");
                        $update->bindParam(":rm", $name);
                        $update->bindParam(":user_id", $id);

                        if (!empty($region) || $region != "") {
                            $update->bindParam(":region", $region);
                        } else {
                            $update->bindParam(":region", $defaultRegion);
                        }
                        $update->execute();

                        // RENAME THE DIRECTORY ALSO
                        rename($root . $id . ' - ' . $person_name, $root . $id . ' - ' . $name);

                        echo "success";
                        exit();
                    } else {

                        renameUserProposals($conn, $name, $person_name);

                        $userToAdmin = $conn->prepare("UPDATE [user] SET admin = 1, rm = :rm, region = :region, firstLogin = 1 WHERE user_id = :user_id");
                        $userToAdmin->bindParam(":rm", $name);
                        $userToAdmin->bindParam(":region", $default);
                        $userToAdmin->bindParam(":user_id", $id);
                        $userToAdmin->execute();

                        // RENAME THE DIRECTORY ALSO
                        rename($root . $id . ' - ' . $person_name, $root . $id . ' - ' . $name);

                        echo "admin";
                        exit();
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
