<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">    
    <title>Register</title>
</head>
<body>
    <div class="container">
        <div class="box form-box">
            <?php
            include("php/config.php");
            if(isset($_POST['submit'])){
                $username = mysqli_real_escape_string($con, $_POST['username']);
                $email = mysqli_real_escape_string($con, $_POST['email']);
                $password = mysqli_real_escape_string($con, md5($_POST['password']));
                
                // Verifying the uniqueness of email
                $verify_query = mysqli_query($con, "SELECT email FROM users WHERE email='$email'");
                if(mysqli_num_rows($verify_query) != 0){
                    echo "<div class='message'>
                            <p>This email is already registered. Please use another email.</p>
                          </div><br>";
                    echo "<a href='javascript:self.history.back()'><button class='btn'>Go Back</button></a>";
                } else {
                    $insert_query = mysqli_query($con, "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')");
                     echo "<div class='message'>
                                <p>Registration sucessfully!</p>
                          </div><br>";
                    echo "<a href='index.php'><button class='btn'>Login Now</button></a>";
                }   
                
            }else{
            ?>
            <header>Sign Up</header>
            <form action="" method="post">
                <div class="field input">
                    <label for="username">Username</label>  
                    <input type="text" name="username" id="username" autocomplete="off" required>
                </div>
                <div class="field input">
                    <label for="email">Email</label>  
                    <input type="text" name="email" id="email" autocomplete="off" required>
                </div>
                <!-- <div class="field input">
                    <label for="age">Age</label>  
                    <input type="number" name="age" id="age" required>
                </div> -->
                <div class="field input">
                    <label for="password">Password</label>  
                    <input type="password" name="password" id="password" autocomplete="off" required>
                </div>
                <div class="field">
                    <input type="submit" class="btn" name="submit" value="Register" required>
                </div>
                <div class="links">
                   Already have an account?? <a href="index.php">Sign In</a>
                </div>
            </form> 
        </div>
        <?php } ?>
    </div>  
</body>
</html>