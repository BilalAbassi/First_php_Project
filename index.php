
<?php 
// Start or resume the session
session_start();
$message= $_SESSION["message"] ?? "";
unset($_SESSION["message"]);
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Simple Form</title>
  <!-- Bootstrap 5 CSS -->
  <link 
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
    rel="stylesheet"

    
  />
</head>
<body class="bg-light">

  <div class="container mt-5">
    <div class="card shadow-sm mx-auto" style="max-width: 500px; border-radius: 12px;">
      <div class="card-body p-4">
        <h3 class="text-center mb-4">Add Employee Form</h3>

            <?php if($message): ?>


 <div class="alert alert-info text-center">
          <?php echo htmlspecialchars($message); ?>
        </div>
      <?php endif; ?>



        <form method="POST" action="/employee/submitionfile.php" >
          <!-- Name -->
          <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input 
              type="text" 
              class="form-control" 
              id="name" 
              Name="name"
              placeholder="Enter your full name" 
            >
          </div>

          <!-- Email -->
          <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input 
              type="email" 
              class="form-control" 
              id="email" 
              placeholder="Enter your email" 
              
              name="email"
            >
          </div>

          <!-- Message -->
        

          <!-- Submit -->
          <button type="submit" class="btn btn-primary w-100">
            Submit
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS (Optional for validation/features) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
