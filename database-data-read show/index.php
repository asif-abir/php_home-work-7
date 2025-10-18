<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete and show</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    
<?php

//database connert
$servername = 'localhost'; //server host
$username   = 'root'; //myadmin username
$password   = ''; // password
$dbname     = 'my_database'; //database name

$connecction = mysqli_connect($servername,$username,$password,$dbname);
if(!$connecction){
    die("connection failed". mysqli_connect_error());
}

//select database 
$select_query   = "SELECT * FROM users";
$senet_database = mysqli_query($connecction,$select_query);
$count = mysqli_num_rows($senet_database);
if ($count>0){
  
    if(isset($_REQUEST['deleted'])){
    echo "Data delete successfully";
   }
?>

    <table class="table">
        <thead>
            <tr>
            <th class="bg-info">id</th>
            <th class="bg-info">name</th>
            <th class="bg-info">email</th>
            <th class="bg-info">password</th>
            <th class="bg-info">action</th>
            </tr>
        </thead>


<?php

while($row = mysqli_fetch_assoc($senet_database)){

   $db_id    = $row['id'];
   $name     = $row['name'];
   $email    = $row['email'];
   $password = $row['password'];

?>

        <tbody>
          <tr>
            <td><?php echo $db_id;?></td>
            <td><?php echo $name;?></td>
            <td><?php echo $email;?></td>
            <td><?php echo $password;?></td>
            <td><a href="delete.php?id=<?php echo $db_id?>">delete</a></td>
          </tr>
        </tbody>
    

<?php
}
?>
       </table>
<?php
}else{
    echo "no data in your database";
}
?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>

