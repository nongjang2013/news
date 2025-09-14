<?php
session_start();
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
  <head><script src="../news/include/nvi.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
  <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.122.0">
    <title>สัมผัสสยองผีกุ๊กกู๋</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/navbars/">

    

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@docsearch/css@3">

    <link href="../news/include/nvi.css" rel="stylesheet">
    <link href="../news/include/re.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Itim&display=swap');
        .itim-regular {
        font-family: "Itim", cursive;
        font-weight: 400;
        font-style: normal;
    }
    </style>
</head>

<body>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <div class="itim-regular">
    <?php include "include/headert.php";
    include "include/conn.php";
    ?>
    <br>
    <br>
    <div class="container">
    <img src="Ho.jpg" width="100%">
  <br>
  <br>
    <center><h2>Login</h2></center>
    <br>
    <?php
    $msg="";//ตั้งค่าให้เป็นค่าว่าง
    if(filter_input(INPUT_POST,'submit')){ //ถ้ากดปุ่ม
        $username=filter_input(INPUT_POST,'username');
        $password=filter_input(INPUT_POST,'passworde');
        $sql = "SELECT * FROM tbl_user WHERE username='$username'"; //ไปดูตางรางยูเซอร์เหมือนเรากรอกมั้ย
        $result = $db->query($sql); //ไปดูตางรางยูเซอร์เท่ากับจินมั้ยรันคำสั่งsql เก็บไว้ที่ตัวแปรรีเซา
        $row_cnt = $result->num_rows;  //นับแถวว่ามีมากกว่า0มั้ย
        if($row_cnt>0){ //
          $row = $result->fetch_array();
          if($password==$row['passworde']){
            $_SESSION['username'] = $username;	//$_SESSIONเป็นอะไรก็ได้ เช็คว่าเป็นแอดมินมั้ย				
            header('Location: testlist.php');//นับรหัสถูกเข้าสู่ระบบหน้าnews
          }else{
            $msg = "Password incorrect.";//นับได้มากกว่า0แต่ไม่ถูก
          }
        }else{				
          $msg = "Username $username not found.";//นับได้0
        }
      }
    ?>
    
    <h3><?php echo $msg ; ?></h3> 
    <form method='post' action=''>
        <div class="mb-3">
        <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" name="username" id="username" 
            placeholder="ชื่อผู้ใช้">
        </div>
        <div class="mb-3">
            <label for="passworde" class="form-label">Password</label>
            <input type="password" class="form-control" name="passworde" 
            id="passworde" placeholder="รหัสผ่าน"> 
        </div>
        <br>
        <div class="d-grid gap-2 col-6 mx-auto">
            <button class="btn btn-primary" type="submit" name=submit 
            value="submit">Login</button>
            <button class="btn btn-primary" type="reset" name=reset 
            value="cancel">Cancel</button>
        </div>
    </form>
    </div>
    </div>
    <?php include "include/footer.php";

      ?>
  </body>
</html> 
