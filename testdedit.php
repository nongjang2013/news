<?php 
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: logout.php");
}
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
  <div class="itim-regular">
  <?php include "include/headera.php";
          include "include/conn.php";
      ?>
    <br>
    <br>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <div class="container">
  <img src="Ho.jpg" width="100%">
  <br>
  <br>
      <h2>แก้ไขข้อมูลสมาชิก</h2>
      <?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username_old = filter_input(INPUT_POST, 'username_old', FILTER_SANITIZE_STRING); // Username เดิม
  $username_new = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);    // Username ใหม่
  $Fullname = filter_input(INPUT_POST, 'Fullname', FILTER_SANITIZE_STRING);
  $passworde = filter_input(INPUT_POST, 'passworde', FILTER_SANITIZE_STRING);

  if (!empty($username_new) && !empty($Fullname) && !empty($passworde)) {
      // ตรวจสอบว่า username ใหม่ไม่ซ้ำ
      $check_sql = "SELECT * FROM tbl_user WHERE username = ? AND username != ?";
      $check_stmt = $db->prepare($check_sql);
      $check_stmt->bind_param("ss", $username_new, $username_old);
      $check_stmt->execute();
      $check_result = $check_stmt->get_result();

      if ($check_result->num_rows > 0) {
          echo "<script>alert('Username นี้มีอยู่ในระบบแล้ว');</script>";
      } else {
          // อัปเดตข้อมูลในฐานข้อมูล
          $sql = "UPDATE tbl_user SET username=?, Fullname=?, passworde=? WHERE username=?";
          $stmt = $db->prepare($sql);
          $stmt->bind_param("ssss", $username_new, $Fullname, $passworde, $username_old);

          if ($stmt->execute()) {
              echo "<script>alert('แก้ไขข้อมูลเรียบร้อยแล้ว'); location='testlista.php';</script>";
          } else {
              echo "Error: " . $stmt->error;
          }
          $stmt->close();
      }
      $check_stmt->close();
  } else {
      echo "<script>alert('กรุณากรอกข้อมูลให้ครบถ้วน');</script>";
  }
} else {
  $username = filter_input(INPUT_GET, 'username', FILTER_SANITIZE_STRING);
  $sql = "SELECT * FROM tbl_user WHERE username=?";
  $stmt = $db->prepare($sql);
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();
  $row = $result->fetch_assoc();
  $stmt->close();
}


?>
        
        <form method='post' action='' enctype="multipart/form-data">
    <input type="hidden" name="username_old" value="<?php echo $row['username']; ?>">
    <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" name="username" id="username" 
        value="<?php echo $row['username']; ?>">
    </div>
    <div class="mb-3">
        <label for="Fullname" class="form-label">ชื่อ-สกุล</label>
        <input type="text" class="form-control" name="Fullname" id="Fullname" 
        value="<?php echo $row['Fullname']; ?>">
    </div>
    <div class="mb-3">
        <label for="passworde" class="form-label">รหัสผ่าน</label>
        <input type="text" class="form-control" name="passworde" id="passworde" 
        value="<?php echo $row['passworde']; ?>">
    </div>
    <div class="d-grid gap-2 col-6 mx-auto">
        <button class="btn btn-primary" type="submit" name="submit" value="submit">แก้ไข</button>
        <a class="btn btn-secondary" href="testlista.php">ยกเลิก</a>
    </div>
</form>



    </div>
    </div>
    <?php include "include/footer.php";

      ?>
  </body>
</html>
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<script>
    ClassicEditor
      .create( document.querySelector( '#testdetail' ),{
        ckfinder:
        {
          uploadUrl: 'fileupload.php'
        }
      } )
      .then(editor =>{
        console.log(editor);
      })
      .catch( error => {
        console.error( error );
       } );
</script>


