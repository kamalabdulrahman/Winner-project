<?php

include "./inc/conndb.php";
include "./inc/form.php";
include "./inc/select.php";
/*
$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);
*/
/*
echo"<pre>";
print_r($users);
echo"<pre>";
*/
/*
mysqli_free_result($result);
mysqli_close($conn);


*/


?>



<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=-width, initial-scale=1.0">
   <title>Project</title>
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.rtl.min.css">

   <link rel="stylesheet" href="./css/style.css">
</head>



<body>
   <div class="container">

      <div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
         <div class="col-md-5 p-lg-5 mx-auto my-5">
            <h1 class="display-4 fw-normal">Just Project</h1>
            <p class="lead fw-normal">Waiting</p>
            <h3 id="demo"></h3>
            <a class="btn btn-outline-secondary" href="" id="winner">Click</a>
            <div id="cards" row mb-5 pb-5>
         </div>

      </div>
<!--
      <ul class="list-group list-group-flush">
         <li class="list-group-item">An item</li>
         <li class="list-group-item">A second item</li>
         <li class="list-group-item">A third item</li>
         <li class="list-group-item">A fourth item</li>
         <li class="list-group-item">And a fifth one</li>
      </ul>
-->




      <!-- Content here -->
      <form action="index.php" method="POST">
         <div class="mb-5">
            <label for="exampleInputEmail1" class="form-label">Username</label>
            <input type="username" name="username" class="form-control" id="exampleInputEmail1" value = "<?php echo $username;?>" aria-describedby="emailHelp">
            <div id="emailHelp" class="form-text error"><?php echo $errors["usernameerror"] ?></div>
         </div>
         <div class="mb-5">
            <label for="exampleInputPassword1" class="form-label">Email</label>
            <input type="email"  name="email" class="form-control "  value = "<?php echo $$email;?>" id="exampleInputPassword1">
            <div id="emailHelp" class="form-text error"><?php echo $errors["emailerror"] ?></div>
         </div>
         <div class="mb-5">
            <label for="exampleInputEmail1" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="exampleInputEmail1"  aria-describedby="emailHelp">
            <div id="emailHelp" class="form-text error"><?php echo $errors["passworderror"] ?></div>
         </div>
         
         
         <button type="submit" name = "submit" class="btn btn-primary">Submit</button>
         <hr>
         <div> <button type="submit" name = "selector" class="btn btn-primary">Select Winner</button></div>
      </form>


      
   </div>

   



   <!-- Button trigger modal -->

<!-- Modal -->


<!--
   <form action="index.php" method="POST">
      <div>
         <label for="username">Username</label>
         <input type="text" id="username" name="username">
      </div>

      <div>
         <label for="mail">Email</label>
         <input type="email" id="mail" name="email">
      </div>

      <div>
         <label for="password">Password</label>
         <input type="password" id="password" name="password">
      </div>

      <div>
         <button type="submit" name="submit">submit</button>
      </div>



   </form>
-->
   
<table border="1" cellpadding="10" cellspacing="0" 
    style="border-collapse: collapse; width: 50%; margin: auto; margin-bottom: 50px; text-align: left; font-family: Arial, sans-serif;">
    <thead style="background-color:rgb(164, 149, 12);">
        <tr>
            <th>Name</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo htmlspecialchars($user["username"]); ?></td>
                <td><?php echo htmlspecialchars($user["email"]); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
        




   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
   <script defer src="./js/script.js"></script>
</body>

</html>