<!DOCTYPE html>
<html>

<head>
   <title>Lecția 3 - Formulare și Validare</title>
   <style>
      .error {
         color: red;
      }

      .success {
         color: green;
      }

      .form-group {
         margin: 10px 0;
      }
   </style>
</head>

<body>
   <?php
      $errors = [];
      $success = false;
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
         
         if (empty($_POST['nume'])) {
            $errors[] = "Numele este obligatoriu";
         } elseif (strlen($_POST['nume']) < 3) {
            $errors[] = "Numele sa aiba cel putin 3 caractere";
         } elseif (strlen($_POST['nume']) > 30) {
            $errors[] = "Numele sa aiba cel mult 30 de caractere";
         }

         if (empty($_POST['gen'])) {
            $errors[] = 'Genul este obligatoriu!';
         }
         else if( $_POST['gen'] != 'm' &&  $_POST['gen'] != 'f' ){
            $errors[] = 'Genul introdus nu este valid!';
         }

         if (empty($_POST['email'])) {
            $errors[] = "Email-ul este obligatoriu";
         } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Format email invalid";
         }



         if (empty($_POST['interese'])) {
            $errors[] = "Selecteaza cel putin un interes";
         }

         if (empty($errors)) {
            $success = true;
         }
      }
   ?>

   <h2>Formular Înregistrare</h2>

   <?php if ($success): ?>
      <p class="success">Înregistrare cu succes!</p>
   <?php endif; ?>
   <?php if (!empty($errors)): ?>
      <ul class="error">
         <?php foreach ($errors as $error): ?>
            <li><?php echo $error; ?></li>
         <?php endforeach; ?>
      </ul>
   <?php endif; ?>
   <form method="post">
      <div class="form-group">
         <label>Nume:</label>
         <input type="text" name="nume" value="<?php echo isset($_POST['nume']) ?
                                                   htmlspecialchars($_POST['nume']) : ''; ?>">
      </div>
      <div class="form-group">
         <label>Email:</label>
         <input type="email" name="email" value="<?php echo isset($_POST['email']) ?
                                                      htmlspecialchars($_POST['email']) : ''; ?>">
      </div>
      <div class="form-group">
         <label>Gen:</label>
         <select name="gen">
            <option value="m">Masculin</option>
            <option value="f">Feminin</option>
         </select>
      </div>
      <div class="form-group">
         <label>Interese:</label><br>
         <input type="checkbox" name="interese[]" value="sport"> Sport<br>
         <input type="checkbox" name="interese[]" value="muzica"> Muzică<br>
         <input type="checkbox" name="interese[]" value="tehnologie"> Tehnologie
      </div>
      <button type="submit">Înregistrare</button>
   </form>
</body>

</html>