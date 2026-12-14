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
        <h3 style="margin-bottom:.8rem;color:var(--maroon)">Student Information</h3>
        <label>School ID
            <input type="text" name="school_id" placeholder="School ID" inputmode="numeric" maxlength="9" autocomplete="off" required>
            <small class="err" data-err="school_id"></small>
        </label>

        <div class="row2">
            <label>First name
                <input type="text" name="first_name" placeholder="First Name" autocomplete="given-name" maxlength="50" required>
                <small class="err" data-err="first_name"></small>
            </label>
            <label>Middle name
                <input type="text" name="middle_name" placeholder="Middle Name" autocomplete="additional-name" maxlength="50">
                <small class="err" data-err="middle_name"></small>
            </label>
        </div>

        <div class="row2">
            <label>Last name
                <input type="text" name="last_name" placeholder="Last Name" autocomplete="family-name" maxlength="50" required>
                <small class="err" data-err="last_name"></small>
            </label>
            <label>Gender
                <select name="gender" required>
                    <option value="" selected disabled>Select</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
                <small class="err" data-err="gender"></small>
            </label>
        </div>

        <div class="row2">
            <label>Course
                <select name="course" required>
                    <option value="" selected disabled>Select</option>
                    <option value="ABM">ABM</option>
                    <option value="STEM">STEM</option>
                    <option value="HUMMS - Criminology">HUMMS - Criminology</option>
                    <option value="HUMMS - Education">HUMMS - Education</option>
                    <option value="TVL - ICT">TVL - ICT</option>
                    <option value="TVL - HE">TVL - HE</option>
                    <option value="TVL - Maritime">TVL - Maritime</option>
                    <option value="Criminology">Criminology</option>
                    <option value="Information Technology">Information Technology</option>
                    <option value="Hospitality Management">Hospitality Management</option>
                    <option value="Tourism Management">Tourism Management</option>
                    <option value="Business Administrator">Business Administration</option>
                </select>
            </label>
            <label>Year Level
                <select name="year_level" required>
                    <option value="" selected disabled>Select</option>
                    <option value="Grade 11">Grade 11</option>
                    <option value="Grade 12">Grade 12</option>
                    <option value="1st Year">1st Year</option>
                    <option value="2nd Year">2nd Year</option>
                    <option value="3rd Year">3rd Year</option>
                    <option value="4th Year">4th Year</option>
                </select>
            </label>
        </div>

        <label>Address
            <input type="text" name="address" placeholder="Address" autocomplete="off">
        </label>

        <h3 style="margin:1rem 0 .8rem;color:var(--maroon)">Contact Information</h3>
        <label>Parents / Guardian Contact Number
            <input type="tel" name="parent_mobile" placeholder="Contact Number" inputmode="tel" autocomplete="off" maxlength="16" required>
            <small class="err" data-err="parent_mobile"></small>
        </label>
        <label>Email
            <input type="email" name="email" placeholder="Email Address" autocomplete="email" required>
            <small class="err" data-err="email"></small>
        </label>

        <h3 style="margin:1rem 0 .8rem;color:var(--maroon)">Password and Confirm Password</h3>
        <div class="row2">
            <label>Password
                <input type="password" name="password" placeholder="Password" autocomplete="new-password" required>
                <small class="err" data-err="password"></small>
            </label>
            <label>Confirm password
                <input type="password" name="confirm" placeholder="Confirm Password" autocomplete="new-password" required>
                <small class="err" data-err="confirm"></small>
            </label>
        </div>

        <label class="show-pw" style="margin-top:.8rem"><input type="checkbox" data-show-pw> Show password</label>
        <button class="btn btn-maroon btn-block" type="submit">Create account</button>
        <p class="alt">Already registered? <button type="button" class="link" data-tab="login">Log in</button></p>
    </form>
</dialog>