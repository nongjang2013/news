<?php
session_start();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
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
    <div class="container">
    <div class="itim-regular">
    <?php include "include/header.php";
    include "include/conn.php";
    ?>
    <h2>Login เข้าสู่ระบบเพิ่มข้อมูลข่าว</h2>
    <?php
    $msg="";//ตั้งค่าให้เป็นค่าว่าง
    if(filter_input(INPUT_POST,'submit')){ //ถ้ากดปุ่ม
        $username=filter_input(INPUT_POST,'username');
        $password=filter_input(INPUT_POST,'password');
        $sql = "SELECT * FROM tbl_user WHERE username='$username'"; //ไปดูตางรางยูเซอร์เหมือนเรากรอกมั้ย
        $result = $db->query($sql); //ไปดูตางรางยูเซอร์เท่ากับจินมั้ยรันคำสั่งsql เก็บไว้ที่ตัวแปรรีเซา
        $row_cnt = $result->num_rows;  //นับแถวว่ามีมากกว่า0มั้ย
        if($row_cnt>0){ //
          $row = $result->fetch_array();
          if($password==$row['password']){
            $_SESSION['username'] = $username;	//$_SESSIONเป็นอะไรก็ได้ เช็คว่าเป็นแอดมินมั้ย				
            header('Location: news_list.php');//นับรหัสถูกเข้าสู่ระบบหน้าnews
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
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" name="password" 
            id="password" placeholder="รหัสผ่าน"> 
        </div>
        <div class="d-grid gap-2 col-6 mx-auto">
            <button class="btn btn-primary" type="submit" name=submit 
            value="submit">Login</button>
            <button class="btn btn-primary" type="reset" name=reset 
            value="cancel">Cancel</button>
        </div>
    </form>
    </div>
    </div>
  </body>
</html> 
