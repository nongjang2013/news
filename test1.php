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
    <link href="../news/include/pic.css" rel="stylesheet">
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


<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>สัมผัสสยองผีกุ๊กกู๋</title>
    <link rel="icon" href="./hh.ico">
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="./test.css">
    <link rel="stylesheet" type="text/css" href="./bottom.css">
    <link rel="stylesheet" type="text/css" href="./bottom.js">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="icon.js"></script> 
</head>
<body>
    
<div class="itim-regular">
<?php include "include/headert.php";
          include "include/conn.php";
    ?>
    
    
  <body>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <div class="container">
  <br>
  <br>
  <img src="Ho.jpg" width="100%">
  <br>
  <br>
  <div class="row">
  <div class="col-s-1"></div>
    
    <div class="col-10 col-s-9 content">
    
  
  

    
      <?php 

        $newsid=filter_input(INPUT_GET,'newid');
          $sql="SELECT * 
                FROM news WHERE newsid ='$newsid'";//ตัวแปรไว้เก็บตัวภาษาsql เลียงลำดับตามรหัสข่าวจากมากไปน้อย
         
          $result=$db->query($sql); //ตัวแปรรับข้อ
          $row=$result->fetch_array();//นำมาเรียงแถวไปเรื่อยๆ
          echo $row['newsdetail'];
            ?>
            
             
            </div>
            <div class="col-s-1"></div>
            </div>
  </div>
</div>
</div>
</div>
<?php include "include/footer.php";

      ?>
</body>
</html>