<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>From</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>

<body>
        <!-- From Start -->
      <div class="container mt-5">
        <h2>Registration Form</h2> <br>
         
        <form class="needs-validation" novalidate action="table.php" method="POST" enctype="multipart/form-data">
          <div class="mb-3">
            <label for="validationCustomfristname" class="form-label"> <Strong> First name </Strong></label>
            <input type="text" class="form-control" id="validationCustomfristname" value="" required>
            <div class="invalid-feedback">
              Please provide First name
            </div>
          </div>
          <div class="mb-3">
            <label for="validationCustomlastname" class="form-label"> <Strong> Last name </Strong></label>
            <input type="text" class="form-control" id="validationCustomlastname" value="" required>
            <div class="invalid-feedback">
              Please provide Last name
            </div>
          </div>
          <div class="mb-3">
            <label for="validationCustomemail" class="form-label"> <Strong> Email </Strong></label>
            <input type="email" class="form-control" id="validationCustomemail" value="" required>
            <div class="invalid-feedback">
              Please provide Valide Email
            </div>
          </div>
          <div class="mb-3">
            <label for="validationCustomphone" class="form-label"> <Strong> Phone </Strong></label>
            <input type="text" class="form-control" id="validationCustomphone" value="" required>
            <div class="invalid-feedback">
              Please provide Phone Namber 
            </div>
          </div>
          <div class="mb-3">
            <label for="validationCustompassword" class="form-label"> <Strong> Password </Strong></label>
            <input type="password" class="form-control" id="validationCustompassword" value="" required>
            <div class="invalid-feedback">
              Please provide Password
            </div>
          </div>
          <div class="mb-3">
            <label for="validationCustomcpassword" class="form-label"> <Strong> Confirm Password </Strong></label>
            <input type="password" class="form-control" id="validationCustomcpassword" value="" required>
            <div class="invalid-feedback">
              Please provide Confirm Password
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label"> <Strong> Gender </Strong></label><br>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="gender" id="male" value="male" required>
              <label class="form-check-label" for="male">Male</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="gender" id="female" value="female">
              <label class="form-check-label" for="female">Female</label>
            </div>
          </div>
          <div class="mb-3">
            <label for="validationCustomimage" class="form-label"> <Strong> Image </Strong></label>
            <input type="file" class="form-control" id="validationCustomimage" value="" required>
            <div class="invalid-feedback">
              Please provide Image
            </div>
          </div> 
          <div class="mb-3">
            <button class="btn btn-primary" type="submit">Submit form</button>
          </div>
        </form>

        <!-- From End -->


  <script src="script.js"></script>
</body>

</html>