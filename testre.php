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
    <link href="../news/include/foot.css" rel="stylesheet">
    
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
  <?php include "include/headert.php";
          include "include/conn.php";
      ?>
    <br>
    <br>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <div class="container">
  <img src="Ho.jpg" width="100%">
  <br>
  <br>
      <center><h2>สมัครสมาชิก</h2></center>
      <?php
      if(filter_input(INPUT_POST,'submit')){ //ถ้ากดปุ่ม
        $username=filter_input(INPUT_POST,'username');
        $username_old=filter_input(INPUT_POST,'username_old');
        $Fullname=filter_input(INPUT_POST,'Fullname');
        $passworde=filter_input(INPUT_POST,'passworde');
        $sql="INSERT INTO tbl_user(username , Fullname , passworde , username_old) VALUES('$username','$Fullname','$passworde','$username_old')";
        $db->query($sql);
        echo "<script language=\"javascript\">";
        echo "alert('บันทึกข้อมูลเรียบร้อยแล้ว');";
        echo "location='testlo.php'";
        echo "</script>";
      }
?>
    <form method='post' action='' enctype="multipart/form-data"> <!-- ดึงรูปเข้าดาต้าเบส --> 
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" name="username" id="username" 
            placeholder="Username">
        </div>
        <div class="mb-3">
            <label for="Fullname" class="form-label">ชื่อ-สกุล</label>
            <input type="text" class="form-control" name="Fullname" id="Fullname" 
            placeholder="ชื่อ-สกุล">
        </div>
        <div class="mb-3">
            <label for="passworde" class="form-label">รหัสผ่าน</label>
            <input type="text" class="form-control" name="passworde" id="passworde" 
            placeholder="รหัสผ่าน">
            <br>
        <div class="d-grid gap-2 col-6 mx-auto">
            <button class="btn btn-primary" type="submit" name=submit 
            value="submit">บันทึก</button>
            <button class="btn btn-primary" type="reset" name=reset 
            value="cancel">ยกเลิก</button>
        </div>
    </form>
    <?php include "include/footer.php";

      ?>

    </div>
  </body>
</html>
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<script>
    ClassicEditor
      .create( document.querySelector( '#newsdetail' ),{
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
