<!DOCTYPE html>
<html lang="en">
<head>
          <meta charset="UTF-8">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <title>Document</title>
</head>
<body>
          <?php

          $dbhost = "localhost";
          $dbuser = "root";
          $dbpass = "";
          
         
          $conn = mysqli_connect($dbhost,$dbuser,$dbpass);//It opens a connection to  a MYSQLi Server
          if(!$conn)
          {
          die('Could not conncet: '.mysqli_errno($conn));

          }
          echo "connected with database successfully"

          ?>
</body>
</html>