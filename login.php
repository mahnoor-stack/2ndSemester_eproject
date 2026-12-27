<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="container">
        <!-- login form -->
        <div class="form-box login">
            <form action="config.php" method="post">
                <h1>Login</h1>
                <!-- <div class="input-box">
                    <input type="text" placeholder="Username" name="name" required>
                    <i class="fa-solid fa-user"></i>
                </div> -->
                <div class="input-box">
                    <input type="email" placeholder="Email" name="email" required>
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <div class="input-box">
                    <input type="password" placeholder="Password" name="password" required>
                    <i class="fa-solid fa-lock"></i>
                </div>
                <button type="submit" class="btn" name="login">Login</button>
            </form>
        </div>

        <!-- register form -->
        <div class="form-box register">
        <form action="config.php" method="post">
                <h1>Registration</h1>
                <div class="input-box">
                    <input type="text" placeholder="Username" name="name" required>
                    <i class="fa-solid fa-user"></i>
                </div>
                <div class="input-box">
                    <input type="email" placeholder="Email" name="email" required>
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <div class="input-box">
                    <input type="password" placeholder="Password" name="password" required>
                    <i class="fa-solid fa-lock"></i>
                </div>
                <div class="input-box">
                    <label>Role</label>
                   <select name="role">
                    <option value="admin">Admin</option>
                    <option value="tester">Tester</option>
                    <option value="cpri">CPRI Officer</option>
                   </select>
                </div>
                <button type="submit" class="btn" name="register">Register</button>
            </form>
        </div>


        <!-- movement -->
    <div class="toggle-box">
        <div class="toggle-panel toggle-left">
            <h1>Hello, Welcome!</h1>
            <p>Not Registered yet?</p>
            <!-- <button class="btn register-btn">Lab Info</button> -->
            <button class="btn register-btn">Register</button>
        </div>

        <div class="toggle-panel toggle-right">
           <h1>Welcome Back!</h1>
           <p>Already Registered?</p>
            <button class="btn login-btn">Login</button>
        </div>
        

    </div>
</div>

<script src="login.js"></script>

</body>
</html>

