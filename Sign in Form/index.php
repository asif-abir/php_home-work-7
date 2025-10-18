<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign in Form</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php 

 //database connect
 $servername = 'localhost';
 $username   = 'root';
 $password   = '';
 $dbname     = 'mydb';

 $connection = mysqli_connect($servername,$username,$password,$dbname);
 if(!$connection){
  die("Database have not connect");
 }

 $nameErr = $lnameErr = $emailErr = $passwordErr = $CpasswordErr = $phoneErr = "";
 $name = $lname = $email = $password = $Cpassword = $phone = "";

if($_SERVER['REQUEST_METHOD'] == "POST")
{
  //first name requared
    if(empty($_POST['fname']))
    {
        $nameErr = "please enter your name";
    }
    elseif(!preg_match("/^[a-zA-Z]*$/" ,$_POST['fname']))
    {
      $nameErr = "Letter only";
    }
    else
    {
      $name = $_POST['fname'];
    }
  
    //last name requered
    if(empty($_POST['lname']))
    {
        $lnameErr = "please enter your name";
    }
    elseif(!preg_match("/^[a-zA-Z]*$/" ,$_POST['lname']))
    {
      $lnameErr = "Letter only";
    }
    else

    {
      $lname = $_POST['lname'];
    }

     //email name check
    if(empty($_POST['email']))
    {
      $emailErr = "place enter your email";
    }
    elseif(!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL))
    {
     $emailErr = "currect email address";
    }
    else
    {
       $email = $_POST['email'];
    }

    //password requared
    if(empty($_POST['password']))
    {
      $passwordErr = "place enter your password";
    }
    elseif(strlen($_POST['password']) < 6)
    {
      $passwordErr = "password minimum 6 digit";
    }
    else
    {
      $password = $_POST['password'];
    }

    //password match
   if(empty($_POST['Cpassword']))
   
   {
    $CpasswordErr = "place enter confirm password";
   }
   elseif($_POST['Cpassword'] !== $_POST['password'])
   {
    $CpasswordErr = "Password not match";
   }
   else
   {
    $Cpassword = $_POST['Cpassword'];
   }
}

 // Insert all OK
    if(empty($nameErr) && empty($lnameErr) && empty($emailErr) && empty($passwordErr) && empty($CpasswordErr)){

        $insert_sql = "INSERT INTO user_info (name, lname, email, password, Cpassword,)
                       VALUES ('$name', '$lname', '$email', '$password', '$Cpassword')";

        if(mysqli_query($connection, $insert_sql)){
            echo "<script>alert('Registration Successful!');</script>";
        } else {
            echo "<script>alert('Error: ".mysqli_error($connection)."');</script>";
        }
    }

?>

<!-- sign in form -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-sm-12">
            <div class="card shadow">
                <div class="card-body bg-info text-dark">
                    <h4 class="card-title text-center mb-4">Sign in Form</h4>
                    <form method="post" action="">
                        <div class="mb-3">
                            <label for="name" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="fname" name="fname"required>

                            <small class="text-danger"><?php echo $nameErr; ?></small>
                            </div>

                            <div class="mb-3">
                            <label for="name" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="name" name="lname" required>

                            <small class="text-danger"><?php echo $lnameErr; ?></small>
                           </div>

                            <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input type="email" class="form-control" id="email" name="email" required>

                            <small class="text-danger"><?php echo $emailErr; ?></small>
                            </div>

                            <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <small class="text-danger"><?php echo $passwordErr; ?></small>
                            </div>


                            <div class="mb-3">
                            <label for="cpassword" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="cpassword" name="Cpassword" required>
                            <small class="text-danger"><?php echo $CpasswordErr; ?></small>
                            </div>

                            <!-- log in button -->
                           <button type="submit" class="btn btn-primary w-100">Log In</button>
                           <!-- log out button -->
                           <button type="submit" class="btn btn-success w-100">Log Out</button>

                   </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS (optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>