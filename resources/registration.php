<?php

function login_user()
{
    if (isset($_POST['login_submit'])) {
        $username = escape_string($_POST['usernameLogIn']);
        $password = escape_string($_POST['passwordLogIn']);

        $query = query("SELECT * FROM users WHERE username = '{$username}' OR email = '{$username}' LIMIT 1");
        confirm($query);

        if (mysqli_num_rows($query) == 1) {
            $row = mysqli_fetch_assoc($query);
            if (password_verify($password, $row['password'])) {

                // Set session
                $_SESSION['username'] = $row['username'];
                set_message("Welcome, {$row['username']}!");

                redirect("Dashboard.php");
            } else {
                set_message("Incorrect password.");
                redirect("index.php");
            }
        } else {
            set_message("User not found.");
            redirect("index.php");
        }
    }
}




function register_user()
{
    if (isset($_POST['register_submit'])) {
        $username = escape_string($_POST['username']);
        $email = escape_string($_POST['email']);
        $password = escape_string($_POST['password']);
        $password2 = escape_string($_POST['password2']);

        if ($password !== $password2) {
            set_message("Passwords do not match.");
            return;
        }

        // Check for existing username or email
        $check_query = query("SELECT * FROM users WHERE username = '{$username}' OR email = '{$email}'");
        confirm($check_query);

        if (mysqli_num_rows($check_query) > 0) {
            set_message("Username or Email already exists.");
            return;
        }

        // Hash the password
        $hashed_password = password_hash("$password", PASSWORD_BCRYPT);

        $insert_query = query("INSERT INTO users (username, email, password) VALUES ('{$username}', '{$email}','{$hashed_password}')");
        confirm($insert_query);

        set_message("Registration successful! Welcome, {$username}.");
        $_SESSION['username'] = $username;
        redirect("Dashboard.php");
    }

}



function loginNewuser2()
{
    if (isset($_POST['login_submit'])) {
        $username = escape_string($_POST['usernameLogIn']);
        $password = escape_string($_POST['passwordLogIn']);

        $query = query("SELECT * FROM projman_user WHERE employeename = '{$username}' LIMIT 1");
        confirm($query);

        if (mysqli_num_rows($query) == 1) {
            $row = mysqli_fetch_assoc($query);
            if (password_verify($password, $row['passwordData'])) {

                // Set session
                $_SESSION['username'] = $row['employeename'];
                set_message("Welcome, {$row['employeename']}!");

                redirect("Dashboard.php");
            } else {
                set_message("Incorrect password.");
                redirect("index.php");
            }
        } else {
            set_message("User not found.");
            redirect("index.php");
        }
    }
}

function registerNewuser2()
{
    if (isset($_POST['register_submit'])) {

        $softwareid = escape_string($_POST['software_id']);
        $employeename = escape_string($_POST['employee_name']);
        $designation = escape_string($_POST['designation']);
        $password = escape_string($_POST['password']);
        $password2 = escape_string($_POST['password2']);

        // Validate empty fields
        if (empty($softwareid) || empty($employeename) || empty($designation) || empty($password) || empty($password2)) {
            set_message("All fields are required.");
            return;
        }

        // Validate passwords match
        if ($password !== $password2) {
            set_message("Passwords do not match.");
            return;
        }

        // ✅ Check if Software ID exists
        $check_query = query("SELECT 1 FROM projectmanagementsoftwareid WHERE softwareid = '{$softwareid}' LIMIT 1");
        confirm($check_query);

        if (mysqli_num_rows($check_query) === 0) {
            set_message("Invalid Software ID. Please contact admin.");
            return;
        }


        // ✅ Check if employee already exists
        $check_query = query("SELECT 1 FROM projman_user WHERE employeename = '{$employeename}' AND softwareid = '{$softwareid}' LIMIT 1");
        confirm($check_query);


        if (mysqli_num_rows($check_query) > 0) {
            set_message("Employee already exists. Try logging in.");
            return;
        }

        // ✅ Hash password
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);


        // ✅ Insert new user
        $insert_query = query("INSERT INTO projman_user (softwareid, employeename, designation, passwordData) 
                               VALUES ('{$softwareid}', '{$employeename}', '{$designation}', '{$hashed_password}')");
        confirm($insert_query);

        set_message("🎉 Registration successful! Welcome, {$employeename}.");
        $_SESSION['username'] = $employeename;
        redirect("Dashboard.php");
    }
}


function loginNewuser()
{
    if (isset($_POST['login_submit'])) {

        $username = escape_string($_POST['usernameLogIn']);
        $password = escape_string($_POST['passwordLogIn']);

        // Validate empty fields
        if (empty($username) || empty($password)) {
            set_message("⚠️ Please enter both username and password.");
            return;
        }

        // Fetch user from database
        $query = query("SELECT * FROM projman_user WHERE employeename = '{$username}' LIMIT 1");
        confirm($query);

        if (mysqli_num_rows($query) === 1) {
            $row = mysqli_fetch_assoc($query);

            // Verify password
            if (password_verify($password, $row['passwordData'])) {
                $_SESSION['employeename'] = $row['employeename'];
                set_message("🎉 Welcome, {$row['employeename']}!");
                redirect("Dashboard.php");
            } else {
                set_message("⚠️ Incorrect password.");
                redirect("index.php");
            }
        } else {
            set_message("⚠️ User not found.");
            redirect("index.php");
        }
    }
}

function registerNewuser()
{
    if (isset($_POST['register_submit'])) {

        $softwareid = escape_string($_POST['software_id']);
        $employeename = escape_string($_POST['employee_name']);
        $designation = escape_string($_POST['designation']);
        $password = escape_string($_POST['password']);
        $password2 = escape_string($_POST['password2']);

        // Validate empty fields
        if (empty($softwareid) || empty($employeename) || empty($designation) || empty($password) || empty($password2)) {
            set_message("⚠️ All fields are required.");
            return;
        }

        // Validate passwords match
        if ($password !== $password2) {
            set_message("⚠️ Passwords do not match.");
            return;
        }

        // Check if Software ID exists
        $checkSoftwareID = query("SELECT 1 FROM projectmanagementsoftwareid WHERE softwareid = '{$softwareid}' LIMIT 1");
        confirm($checkSoftwareID);
        if (mysqli_num_rows($checkSoftwareID) === 0) {
            set_message("⚠️ Invalid Software ID. Please contact admin.");
            return;
        }

        // Check if employee already exists
        $checkEmployee = query("SELECT 1 FROM projman_user WHERE employeename = '{$employeename}' AND softwareid = '{$softwareid}' LIMIT 1");
        confirm($checkEmployee);
        if (mysqli_num_rows($checkEmployee) > 0) {
            set_message("⚠️ Employee already exists. Try logging in.");
            return;
        }

        // Hash password
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // Insert new user
        $insert_query = query("INSERT INTO projman_user (softwareid, employeename, designation, passwordData) 
                               VALUES ('{$softwareid}', '{$employeename}', '{$designation}', '{$hashed_password}')");
        confirm($insert_query);

        // Success message and redirect
        set_message("🎉 Registration successful! Welcome, {$employeename}.");
        $_SESSION['employeename'] = $employeename;
        session_start();
        redirect("Dashboard.php");
    }
}


function registerNewuser1()
{
    if (isset($_POST['register_submit'])) {

        $softwareid = escape_string($_POST['software_id']);
        $employeename = escape_string($_POST['employee_name']);
        $designation = escape_string($_POST['designation']);
        $password = escape_string($_POST['password']);
        $password2 = escape_string($_POST['password2']);

        set_message($softwareid);
        display_message();

        if ($password !== $password2) {
            set_message("Passwords do not match.");
            return;
        }

        // Check for existing software ID
        $check_query = query("SELECT * FROM projectmanagementsoftwareid WHERE software_id = '{$softwareid}'");
        confirm($check_query);

        set_message($softwareid);
        display_message();

        if (mysqli_num_rows($check_query) > 0) {
            set_message("Software ID already exists.");
            return;
        }

        // Check for existing username or email
        $check_query = query("SELECT * FROM projman_user WHERE employeename = '{$employeename}'");
        confirm($check_query);

        if (mysqli_num_rows($check_query) > 0) {
            set_message("Username or Employee already exists.");
            return;
        }

        // Hash the password
        $hashed_password = password_hash("$password", PASSWORD_BCRYPT);

        $insert_query = query("INSERT INTO projman_user (softwareid, employeename, designation, password) VALUES ('{$softwareid}', '{$employeename}', '{$designation}','{$hashed_password}')");
        confirm($insert_query);

        set_message("Registration successful! Welcome, {$employeename}.");
        $_SESSION['username'] = $employeename;
        redirect("Dashboard.php");

    }

}






function logout_user()
{
    if (isset($_GET['logout'])) {

        // Set a logout message
        $_SESSION['message'] = "✅ You have successfully logged out.";
        session_start();
        // Destroy session
        session_unset();
        session_destroy();
        redirect("index.php");
    }
}


function log_user()
{
    if (isset($_GET['registration'])) {
        redirect("Registration.php");
    }
}

if (isset($_POST['loginButton'])) {
    log_user();
}
