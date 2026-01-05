<?php
# The input logic "The credentials of the users, to store their input to the data base in phpadmin.
global $dbConn, $randomNum, $now;
include "config.php";

if (isset($_SESSION["authMsg"])) {
    echo $_SESSION["authMsg"];
    unset($_SESSION["authMsg"]);
} // show it and delete it from your memory

//for creating account
if (isset($_POST["registerBtn"])) {
    //scrutinization is getting accurate info
    $username = trim(mysqli_real_escape_string($dbConn, $_POST["user"]));
    $email = $_POST["email"];
    $fName = $_POST["fName"];
    $lName = $_POST["lName"];
    $pwd = $_POST["pwd"];
    $pwd2 = $_POST["pwd2"];

    //validation, getting the required data you want for your database. the data must exist before going into the database, this presets empty set of information
    if (empty($username)) {
        $errors[] = $usernameError = "required";
    }
    if (empty($email)) {
        $errors[] = $emailError = "required";
    }
    if (empty($fName)) {
        $errors[] = $fNameError = "required";
    }
    if (empty($lName)) {
        $errors[] = $lNameError = "required";
    }
    if (empty($pwd)) {
        $errors[] = $pwdError = "required";
    }
    if (empty($pwd2)) {
        $errors[] = $pwd2Error = "required";
    } //if the user hasnt typed anything

    $userID = "SA-" . $randomNum;

    //$cryptPwd = password_hash($pwd2, PASSWORD_BCRYPT); // BEST SECURITY METHOD, it is one way, you only compare the hashes
    $cryptPwd = md5("$pwd2"); // it is a two way format, they are both used for verification, you try to decrypt the hashes

    // QUERYING TO INSERT THE USER DETAILS TO THE DATABASE
    if (count($errors) == 0) {
        $query = "INSERT INTO users(userID, username, firstname, lastname, email, pwd, dc) 
    VALUES('$userID', '$username', '$fName', '$lName', '$email', '$cryptPwd', '$now')";
        $dbStore = mysqli_query($dbConn, $query);
        if ($dbStore) {
            echo "record of '$username' stored successfully with ID '$userID'";
            header("Refresh: 5; url=auth.php");
        } else {
            echo "record could not be stored " . mysqli_error($dbConn);
            echo $_POST["pwd"];
            echo $pwd;
        }
    }
}

# Login logic
if (isset($_POST["loginBtn"])) {
    $user = $_POST["user"];
    //$pwd = $_POST['pwd'];
    $pwd = md5($_POST["pwd"]);

    //QUERYING TO CHECK FOR THE USER DETAILS IN THE DATABASE
    $query = "SELECT * FROM users WHERE username='$user' AND pwd='$pwd'";
    $dbFetch = mysqli_query($dbConn, $query);
    $rows = mysqli_num_rows($dbFetch);
    if ($rows > 0) {
        $uData = mysqli_fetch_assoc($dbFetch);
        $_SESSION["sa_app_user"] = $uData["id"];
        $user = strtoupper($user);
        echo "Welcome back '{$user}', you will be signed in shortly";
        header("Refresh: 2, url=index.php");
    } else {
        echo "could not login " . mysqli_error($dbConn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Aunthentication, PHP Sample App</title>
    <link
            rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/css/bootstrap.min.css"
            integrity="sha512-2bBQCjcnw658Lho4nlXJcc6WkV/UxpE/sAokbXPxQNGqmNdQrWqtw26Ns9kFF/yG792pKR1Sx8/Y1Lf1XN4GKA=="
            crossorigin="anonymous"
            referrerpolicy="no-referrer" />
        <link
            rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css"
            integrity="sha512-t7Few9xlddEmgd3oKZQahkNI4dS6l80+eGEzFQiqtyVYdvcSG2D3Iub77R20BdotfRPA9caaRkg1tyaJiPmO0g=="
            crossorigin="anonymous"
            referrerpolicy="no-referrer" />
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="style.css" />
</head>

<body>
    <header>
         <nav class="navbar default-container d-flex justify-content-between navbar-expand-lg bg-white border">
            <div class="Logo d-flex">
                <span
                    style="height: 40px; width: 40px; background-color: #042f04"
                    class="d-block rounded-circle d-flex justify-content-center align-items-center fw-bold fs-5 me-2 text-warning">
                    G
                </span>
                <a href="index.html" class="navbar-brand fw-medium">Gerald</a>
            </div>

            <button
                class="toggle-icon d-lg-none bg-transparent border-0"
                data-bs-target="#collapseNavbar"
                data-bs-toggle="offcanvas">
                <span><i class="bi bi-grid text-black fs-1"></i></span>
            </button>

            <!-- offcanvas -->
            <div class="offcanvas offcanvas-start text-bg-dark" id="collapseNavbar">
                <ul class="navbar-nav ms-lg-auto">
                    
                    <li class="nav-item">
                        <a href="auth.php" class="nav-link underline-link text-black fw-medium px-0 me-3 pb-0"
                            >Create account</a
                        >
                    </li>
                    <li class="nav-item">
                        <a href="logout.php" class="nav-link underline-link text-black fw-medium px-0 me-3 pb-0"
                            >Logout</a
                        >
                    </li>
                </ul>
            </div>
        </nav>
    </header>
    <main>
        <section class="my-5 py-5">
            <div class="container">
                <h2>Hi <span class="color">Guest,</span></h2>
                <p class="lead fw-bold">Kindly use the forms below to register or sign in to the app</p>
                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Log-In</h5>
                                <form action="" method="post">
                                    <div class="form-group mb-4">
                                        <label for="">Username</label>
                                        <input type="text" class="form-control" name="user">
                                    </div>
                                    <div class="form-group mb-4">
                                        <label for="">Password</label>
                                        <input type="password" class="form-control" name="pwd">
                                    </div>
                                    <div class="text-end">
                                        <button type="submit" class="btn bg-color text-white" name="loginBtn">Sign In</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">New Account</h5>
                                <form action="" method="post">
                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <div class="form-group mb-4">
                                                <label for="">Username</label>
                                                <input type="text" class="form-control" name="user" value="<?= $username ??
                                                    "" ?>">
                                            </div>
                                            <span class="text-danger">
                                                <?= $usernameError ?? "" ?>
                                            </span>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-4">
                                                <label for="">Email</label>
                                                <input type="email" class="form-control" name="email" value="<?= $email ??
                                                    "" ?>">
                                            </div>
                                            <span class="text-danger">
                                                <?= $emailError ?? "" ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <div class="form-group mb-4">
                                                <label for="">First Name</label>
                                                <input type="text" class="form-control" name="fName" value="<?= $fName ??
                                                    "" ?>">
                                            </div>
                                            <span class="text-danger">
                                                <?= $fNameError ?? "" ?>
                                            </span>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-4">
                                                <label for="">Last Name</label>
                                                <input type="text" class="form-control" name="lName" value="<?php if (
                                                    isset($lName)
                                                ) {
                                                    echo $lName;
                                                } ?>">
                                            </div>
                                            <span class="text-danger">
                                                <?= $lNameError ?? "" ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <div class="form-group mb-4">
                                                <label for="">Password</label>
                                                <input type="password" class="form-control" name="pwd" value="<?= $pwd ??
                                                    "" ?>">
                                            </div>
                                            <span class="text-danger">
                                                <?= $pwdError ?? "" ?>
                                            </span>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-4">
                                                <label for="">Confirm Password</label>
                                                <input type="password" class="form-control" name="pwd2" value="<?= $pwd2 ??
                                                    "" ?>">
                                            </div>
                                            <span class="text-danger">
                                                <?= $pwd2Error ?? "" ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <button type="submit" class="btn bg-color text-white" name="registerBtn">Sign Up</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>



    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.7/js/bootstrap.bundle.min.js"></script>
</body>

</html>
