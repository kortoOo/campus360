<dialog id="authModal" class="modal" aria-label="Log in or sign up">
    <button class="modal-close" data-close-auth aria-label="Close">×</button>

    <div class="tabs" role="tablist">
        <button role="tab" id="tab-login" data-tab="login" aria-selected="true">Log in</button>
        <button role="tab" id="tab-register" data-tab="register" aria-selected="false">Sign up</button>
    </div>

    <p id="authMsg" class="msg" role="status" aria-live="polite"></p>

    <!-- LOGIN (email + password) -->
    <form id="loginForm" class="auth-form" action="<?= site_url('auth/login') ?>" method="post" novalidate>
        <h2>Log in to Campus360</h2>
        <label>Email
            <input type="email" name="email" placeholder="Ex. juan@email.com" autocomplete="username" required>
            <small class="err" data-err="email"></small>
        </label>
        <label>Password
            <input type="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
            <small class="err" data-err="password"></small>
        </label>
        <label class="show-pw"><input type="checkbox" data-show-pw> Show password</label>
        <button class="btn btn-maroon btn-block" type="submit">Log in</button>
        <p class="alt">No account yet? <button type="button" class="link" data-tab="register">Sign up</button></p>
    </form>

    <!-- SIGN UP (students only) -->
    <form id="registerForm" class="auth-form" action="<?= site_url('auth/register') ?>" method="post" novalidate hidden>
        <div class="row2">
            <label>First name
                <input type="text" name="first_name" placeholder="Ex. Juan" autocomplete="given-name" maxlength="50" required>
                <small class="err" data-err="first_name"></small>
            </label>
            <label>Middle name
                <input type="text" name="middle_name" placeholder="Ex. Santos" autocomplete="additional-name" maxlength="50">
                <small class="err" data-err="middle_name"></small>
            </label>
        </div>

        <div class="row2">
            <label>Last name
                <input type="text" name="last_name" placeholder="Ex. Dela Cruz" autocomplete="family-name" maxlength="50" required>
                <small class="err" data-err="last_name"></small>
            </label>
            <label>Gender
                <select name="gender" required>
                    <option value="" selected disabled>Select</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Others">Others</option>
                </select>
                <small class="err" data-err="gender"></small>
            </label>
        </div>

        <div class="row2">
            <label>School ID
                <input type="text" name="school_id" placeholder="Ex. 202600414" inputmode="numeric" maxlength="9" autocomplete="off" required>
                <small class="err" data-err="school_id"></small>
            </label>
            <label>Email
                <input type="email" name="email" placeholder="Ex. juan@email.com" autocomplete="email" required>
                <small class="err" data-err="email"></small>
            </label>
        </div>

        <label>Parent's mobile number
            <input type="tel" name="parent_mobile" placeholder="Ex. 0917 123 4567" inputmode="tel" autocomplete="off" maxlength="16" required>
            <small class="hint">Your parent or guardian will be notified by SMS when you scan your QR code at the gate.</small>
            <small class="err" data-err="parent_mobile"></small>
        </label>

        <div class="row2">
            <label>Password
                <input type="password" name="password" placeholder="At least 8 characters" autocomplete="new-password" required>
                <small class="err" data-err="password"></small>
            </label>
            <label>Confirm password
                <input type="password" name="confirm" placeholder="Re-enter password" autocomplete="new-password" required>
                <small class="err" data-err="confirm"></small>
            </label>
        </div>
        <label class="show-pw"><input type="checkbox" data-show-pw> Show password</label>
        <button class="btn btn-maroon btn-block" type="submit">Create account</button>
        <p class="alt">Already registered? <button type="button" class="link" data-tab="login">Log in</button></p>
    </form>
</dialog>