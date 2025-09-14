<?php
session_start();
if(!$_SESSION['username']){
  header(Location: 'logout.php');
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ข้อมูลข่าว</title>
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
      <?php include "include/header_admin.php";
          include "include/conn.php";
      ?>
      <h2>ข้อมูลข่าว</h2>
      <table class="table table-striped">
        <tr>
          <th>รหัสข่าว</th>
          <th>วันที่กรอกข้อมูล</th>
          <th>หัวข้อข่าว</th>
          <th>จัดการ</th>
        </tr>
        <?php
          $sql="SELECT newsid , newsdate , newsheader FROM news ORDER BY newsid DESC";//ตัวแปรไว้เก็บตัวภาษาsql เลียงลำดับตามรหัสข่าวจากมากไปน้อย
          $result=$db->query($sql); //ตัวแปรรับข้อ
          while($row=$result->fetch_array()){ //นำมาเรียงแถวไปเรื่อยๆ
            ?>
            <tr>
              <td><?php echo $row['newsid'];?> </td>
              <td><?php echo $row['newsdate'];?> </td>
              <td><?php echo $row['newsheader'];?> </td>
              <td><a href = "news_edit.php?newsid=<?php echo $row['newsid'];?>">
                <img src="img/edit.png" width="32"></a>
              <a href = "news_del.php?newsid=<?php echo $row['newsid'];?>" onclick="return checkDelete()">
                <img src="img/del.png" width="32"></a>
          </tr>
        <?php  
          }
        ?>
      </table>
    </div>
    </div>
  </body>
</html>
    <script languag="javascript" type="text/javascript">
      function checkDelete(){ 
        return confirm('ยืนยันการลบข้อมูลข่าว');
      }
    </script>