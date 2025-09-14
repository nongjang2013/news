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
  <br>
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
              <td><a href = "testedit.php?newsid=<?php echo $row['newsid'];?>">
                <img src="img/edit.png" width="32"></a>
              <a href = "testdel.php?newsid=<?php echo $row['newsid'];?>" onclick="return checkDelete()">
                <img src="img/del.png" width="32"></a>
          </tr>
        <?php  
          }
        ?>
      </table>
    </div>
    </div>
    <?php include "include/footer.php";

      ?>
  </body>
</html>
    <script languag="javascript" type="text/javascript">
      function checkDelete(){ 
        return confirm('ยืนยันการลบข้อมูลข่าว');
      }
    </script>