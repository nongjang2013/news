<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>รายละเอียดข่าว</title>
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
    <div class="itim-regular">
    <div class="container">
      <?php include "include/header.php";
          include "include/conn.php";

        $newsid=filter_input(INPUT_GET,'newid');
          $sql="SELECT * 
                FROM news WHERE newsid ='$newsid'";//ตัวแปรไว้เก็บตัวภาษาsql เลียงลำดับตามรหัสข่าวจากมากไปน้อย
         
          $result=$db->query($sql); //ตัวแปรรับข้อ
          $row=$result->fetch_array();//นำมาเรียงแถวไปเรื่อยๆ
          echo $row['newsdetail'];
            ?>
            </div>
</div>
</div>
<?php include "include/footer.php";

      ?>
</body>
</html>