<?php

include("config.php");

if (!$conn) {
    echo "Connection failed!";
}

$region_id = $_POST['region_id'];
$old_region = trim($_POST['old_region']);
$new_region = trim($_POST['new_region']);

$filterRegion = $conn->prepare("SELECT region FROM regionlist WHERE region = :region");
$filterRegion->bindParam(":region", $new_region);
$filterRegion->execute();
if ($filterRegion->rowCount() > 0) {
    echo 'existed';
    exit();
}

if (!empty($new_region)) {
    $rename_region = $conn->prepare("UPDATE regionlist SET region = :region WHERE id = :id");
    $rename_region->bindParam(":region", $new_region);
    $rename_region->bindParam(":id", $region_id);
    $rename_region->execute();

    // UPDATE USER WITH MATCHING REGION
    $update_user = $conn->prepare("UPDATE [user] SET region = :region WHERE region = :old_region");
    $update_user->bindParam(":region", $new_region);
    $update_user->bindParam(":old_region", $old_region);
    $update_user->execute();

    // UPDATE TARGET_DATE WITH MATCHING REGION
    $target = $conn->prepare("SELECT region FROM target_date WHERE region = :region");
    $target->bindParam(":region", $new_region);
    if ($target->execute()) {
        $update_target = $conn->prepare("UPDATE target_date SET region = :region WHERE region = :old_region");
        $update_target->bindParam(":region", $new_region);
        $update_target->bindParam(":old_region", $old_region);
        $update_target->execute();
    }

    // UPDATE TARGET AREA WITH MATCHING REGION
    $area = $conn->prepare("SELECT region FROM area WHERE region = :region");
    $area->bindParam(":region", $new_region);
    if ($area->execute()) {
        $update_area = $conn->prepare("UPDATE area SET region = :region WHERE region = :old_region");
        $update_area->bindParam(":region", $new_region);
        $update_area->bindParam(":old_region", $old_region);
        $update_area->execute();
    }

    // UPDATE REGION ON FORM
    $form = $conn->prepare("SELECT area FROM form WHERE area = :area");
    $form->bindParam(":area", $new_region);

    if ($form->execute()) {
        $update_form = $conn->prepare("UPDATE form SET area = :area WHERE area = :old_area");
        $update_form->bindParam(":area", $new_region);
        $update_form->bindParam(":old_area", $old_region);
        $update_form->execute();
    }

    // UPDATE REGION ON BRANCHES TABLE
    $branches = $conn->prepare("UPDATE branches SET area = :area WHERE area = :old_area");
    $branches->bindParam(":area", $new_region);
    $branches->bindParam(":old_area", $old_region);
    $branches->execute();

    echo 'updated';
} else {
    echo "invalid";
}
