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

    <div id="carouselExample" class="carousel slide">
  <div class="carousel-inner">
<?php
        $username=filter_input(INPUT_GET,'username');
          $sql="SELECT * 
                FROM tbl_user WHERE username ='$username'";//ตัวแปรไว้เก็บตัวภาษาsql เลียงลำดับตามรหัสข่าวจากมากไปน้อย
         
          $result=$db->query($sql); //ตัวแปรรับข้อ
          $row=$result->fetch_array();//นำมาเรียงแถวไปเรื่อยๆ
          echo $row['testdetail'];
            ?>
            </div>
</div>
<?php include "include/footer.php";

      ?>
</body>
</html>