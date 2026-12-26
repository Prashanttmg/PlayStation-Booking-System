
<?php
include 'config.php';

if(isset($_POST['submit']))
{
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $cpassword = $_POST['cpassword'] ?? '';
    $terms = isset($_POST['terms']);

    if(empty($name) || empty($email) || empty($phone) ||
       empty($password) || empty($cpassword))
    {
        echo "<script>alert('All fields are required');</script>";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        echo "<script>alert('Invalid Email Address');</script>";
    }
    elseif(!preg_match('/^[0-9]{10}$/', $phone))
    {
        echo "<script>alert('Phone Number must be 10 digits');</script>";
    }
    elseif(strlen($password) < 6)
    {
        echo "<script>alert('Password must be at least 6 characters');</script>";
    }
    elseif($password != $cpassword)
    {
        echo "<script>alert('Passwords do not match');</script>";
    }
    elseif(!$terms)
    {
        echo "<script>alert('Please accept Terms & Conditions');</script>";
    }
    else
    {
        $check = $conn->prepare(
            "SELECT UserID FROM user WHERE Email = ?"
        );
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if($result->num_rows > 0)
        {
            echo "<script>alert('Email already exists');</script>";
        }
        else
        {
            $hashed_password = password_hash(
                $password, PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO user
                (FullName, Email, Password, Phone, Role)
                VALUES (?, ?, ?, ?, 'user')"
            );

            $stmt->bind_param(
                "ssss",
                $name,
                $email,
                $hashed_password,
                $phone
            );

            if($stmt->execute())
            {
                echo "<script>
                    alert('Registration Successful');
                    window.location='login.php';
                </script>";
            }
            else
            {
                echo "<script>alert('Registration Failed');</script>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
    margin:0;
    padding:20px;
    background:#111;
    font-family:Poppins,sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

#main{
    display:flex;
    width:750px;
    max-width:95%;
    background:#1b1b1b;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 0 25px rgba(201,168,76,0.3);
}

#left{
    width:50%;
}

#left img{
    width:100%;
    height:100%;
    object-fit:cover;
}

#right{
    width:50%;
    padding:25px;
    color:white;
}

#right h1{
    margin-bottom:25px;
    color:white;
}
#right b{
    color:#c9a84c;
}
label{
    display:block;
    margin-bottom:5px;
    font-size:14px;
}
input[type="text"],
input[type="email"],
input[type="password"]{
    width:100%;
    padding:8px;
    margin-bottom:15px;
    background:#111;
    border:1px solid #333;
    border-radius:6px;
    color:white;
    box-sizing:border-box;
}
input:focus{
    outline:none;
    border-color:#c9a84c;
}
.terms{
    margin:15px 0;
    font-size:14px;
}
#term{
    width:auto;
    margin-right:8px;
}
button{
    width:100%;
    padding:10px;
    background:#c9a84c;
    border:none;
    border-radius:6px;
    color:black;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}
button:hover{
    background:#e0bf63;
}
#login{
    text-align:center;
    margin-top:20px;
}
a{
    color:#c9a84c;
    text-decoration:none;
}
a:hover{
    text-decoration:underline;
}
@media(max-width:768px){
    #main{
        flex-direction:column;
    }

    #left{
        width:100%;
        height:250px;
    }

    #right{
        width:100%;
        padding:25px;
    }
}
    </style>
</head>
<body>
    <div id="main">
        <div id="left">
            <img src="images/regis.jpg" alt="">
        </div>
        <div id="right">
            <form method="post" enctype="multipart/form-data">
            <h1>Create an <b>Account</b></h1>
            <label for="Name">Full Name</label>
            <input type="text" name="name" id="" >
            <label for="Email">Email Address</label>
            <input type="email" name="email" id="" >
            <label for="Phone">Phone Number</label>
            <input type="text" name="phone" id="" >
            <label for="Password">Password</label>
            <input type="password" name="password" id="" >
            <label for="Cpassword">Confirm Password</label>
            <input type="password" name="cpassword" id="" ><br>
            <div class="terms">
                <input type="checkbox" name="terms" id="term" >I agree with the Terms & Conditions
            </div>
            <button type="submit" name="submit">Register</button>
            <p id="login">Already have an account? <a href="login.php">Login Here</a></p>
        </form>
        </div>
    </div>
</body>
</html>