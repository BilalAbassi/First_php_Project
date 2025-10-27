<!-- cutom php  -->
<?php
require_once "dbconfig.php";
try {
  // for non completed 
  $query = "SELECT * FROM emloyees WHERE complete=0 ORDER BY id DESC ;";
  $LocalConn = $conn->prepare($query);
  $LocalConn->execute();
  // saving data in a variable 
  $users = $LocalConn->fetchAll(PDO::FETCH_ASSOC);
  // for Completed 
  $completd_query = "SELECT * FROM emloyees WHERE complete!=0 ORDER BY id DESC ;";

  $c_conn = $conn->prepare($completd_query);
  $c_conn->execute();
  $c_user = $c_conn->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {

  echo "error" . $e->getMessage();
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Employee List</title>
  <!-- Bootstrap 5 CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet" />
</head>

<body class="bg-light">

  <div class="container mt-5">
    <div class="card shadow-sm p-4" style="border-radius: 12px;">
      <h3 class="text-center mb-4">Employee List</h3>

      <ul class="list-group">

        <?php if (!empty($users)): ?>


          <?php

          foreach ($users as $key => $user): ?>

            <li class="list-group-item d-flex justify-content-between align-items-center">
              <span><?= $key ?></span>
              <span><?= htmlspecialchars($user["name"]) ?></span>
              <span><?= htmlspecialchars($user["email"]) ?></span>
              <div>
                <form  class="d-inline" method="post" action="/employee/formset.php">
<input name="main" value="first" hidden />
<input name="F_value" value=<?= htmlspecialchars($user["id"])?>   hidden />


                  <button class="btn btn-success btn-sm me-2">Complete</button>

                </form>
                   <form class="d-inline" action="/employee/formset.php" method="post">

<input hidden name="F_value" value=<?=htmlspecialchars($user["id"])  ?> />
<input name="met" value="1" hidden />


                <button class="btn btn-danger btn-sm">Delete</button>
                   </form>
              </div>
            </li>



          <?php endforeach;
          ?>


        <?php else: ?>

          <li class="list-group-item d-flex justify-content-between align-items-center">
            >
            No Employee Found

          </li>

        <?php endif; ?>




      </ul>
    </div>
  </div>


<!--- ///////////////////////////////////////////////////////////////////////////////////////////// --->

  <div class="container mt-5">
    <div class="card shadow-sm p-4" style="border-radius: 12px;">
      <h3 class="text-center mb-4">Completed Employee List</h3>

      <ul class="list-group">

        <?php if (!empty($c_user)): ?>
          <?php

          foreach ($c_user as $key => $user): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <span><?= $key ?></span>
              <span><?= htmlspecialchars($user["name"]) ?></span>
              <span><?= htmlspecialchars($user["email"]) ?></span>
               <span>Completed</span>
              <div>



  <form  class="d-inline" method="post" action="/employee/formset.php">
<input name="main" value="sec" hidden />
<input name="F_value" value=<?= htmlspecialchars($user["id"])?>   hidden />


                  <button class="btn btn-warning btn-sm me-2">Uncomplete</button>

                </form>
              </div>
            </li>
          <?php endforeach; ?>
        <?php else: ?>

          <li class="list-group-item d-flex justify-content-between align-items-center">
            >
            No Employee Found

          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>