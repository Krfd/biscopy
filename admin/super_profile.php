<?php

$updateKey = bin2hex(random_bytes(128));
$updateToken = hash_hmac('sha256', "For update password", $updateKey);

?>
<div class="modal p-4 py-md-5 fade" id="update" data-bs-keyboard="false" tabindex="-1"
    role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content rounded-3 shadow">
            <div class="modal-body p-4">
                <h5 class="mb-0 text-center fw-bold mb-3 text-secondary-emphasis">Update Password</h5>
                <hr>
                <form id="updateSuperAccount" method="post" class="mt-3">
                    <input type="hidden" name="updateKey" value="<?php echo $updateKey ?>" required>
                    <input type="hidden" name="updateToken" value="<?php echo $updateToken ?>" required>
                    <input type="hidden" name="id" value="<?php echo $user_id ?>" required>
                    <div class="form-floating">
                        <input type="password" class="form-control pass-field" name="oldpass" id="oldpass" pattern="(?=.*[A-Z])[A-Za-z]{7,}" title="Password must be at least 7 characters long, contain at least one capital letter, and no special characters." placeholder="Old Password" required autocomplete="off">
                        <label for="oldpass" class="form-label">Old Password</label>
                    </div>
                    <div class="form-floating mt-3">
                        <input type="password" class="form-control pass-field" name="pass" id="pass" pattern="(?=.*[A-Z])[A-Za-z]{7,}" title="Password must be at least 7 characters long, contain at least one capital letter, and no special characters." placeholder="New Password" required autocomplete="off">
                        <label for="pass" class="form-label">New Password</label>
                    </div>
                    <div class="form-floating mt-3">
                        <input type="password" class="form-control pass-field" name="confirm" id="confirm" pattern="(?=.*[A-Z])[A-Za-z]{7,}" title="Password must be at least 7 characters long, contain at least one capital letter, and no special characters." placeholder="Confirm New Password" required autocomplete="off">
                        <label for="confirm" class="form-label">Confirm New Password</label>
                    </div>
                    <div class="mt-3">
                        <input type="checkbox" class="form-check-input" id="show"> <label for="show">Show Password</label>
                    </div>
                    <div class="flex-nowrap p-0">
                        <button class="btn d-block mx-auto btn-link fs-6 text-decoration-none mt-3 rounded-0" name="updateAccount" type="submit" id="save"><strong>Save</strong></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>