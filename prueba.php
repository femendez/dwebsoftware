<?php
    include './cnn/function.php';
?>
<!DOCTYPE html> 
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="./js/node.js"></script>
    <script src="./js/jquery-3.7.1.min.js"></script>

    <title>Document</title>
</head>
<body>
    
    
      <label for="" class="form-label">Name</label>
      <input type="text" class="form-control" name="name" id="name" placeholder="nombre" onblur="conec();tbanco();" />
      <br>
      <select size="20" name="" id="sele" style="width:70%; border:1px solid rgb(5, 53, 3);border-bottom-left-radius: 0.9rem;border-bottom-right-radius: 0.5rem;box-shadow: 5px 5px 5px gray;border-bottom: 0.4rem solid rgb(5, 53, 3);">
      </select >
      <select id="tbanco" size="16" style="width:45%; border:1px solid rgb(5, 53, 3);border-bottom-left-radius: 0.9rem;border-bottom-right-radius: 0.5rem;box-shadow: 5px 5px 5px gray;border-bottom: 0.4rem solid rgb(5, 53, 3);">
      <select>
      <!-- <small id="helpId" class="form-text text-muted">Help text</small> -->
    
</body>
</html>