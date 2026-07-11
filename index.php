<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="register-box">

        <h1>Registration Form</h1>

        <form action="insert.php" method="POST">

            <input type="text"
            name="name"
            placeholder="Name"
            required>

            <input type="email"
            name="email"
            placeholder="Email Address"
            required>

            <input type="text"
            name="country"
            placeholder="Country"
            required>

            <input type="text"
            name="phone"
            placeholder="Phone"
            required>

            <div class="password-box">

            <input
            type="password"
            id="password"
            name="password"
            placeholder="Password"
            required>

            <span class="toggle-password" onclick="togglePassword()">
            👁️
            </span>

</div>

            <button type="submit" name="submit">
                CREATE ACCOUNT
            </button>

        </form>

        <p>
            Already have an account?
            <a href="#">Sign In</a>
        </p>

    </div>

</div>
<script>

function togglePassword(){

    let password = document.getElementById("password");

    if(password.type === "password"){
        password.type = "text";
    }
    else{
        password.type = "password";
    }

}

</script>

</body>
</html>