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
<!-- 
    <div id="carouselExample" class="carousel slide">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="..." class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="..." class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="..." class="d-block w-100" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
    <div class="container">
    <img src="Ho.jpg" width="100%">
    <br>
    <br>
          <div class="row row-cols-3">
      <?php
          $sql="SELECT * FROM news ORDER BY newsid DESC limit 12";//ตัวแปรไว้เก็บตัวภาษาsql เลียงลำดับตามรหัสข่าวจากมากไปน้อย
          $result=$db->query($sql); //ตัวแปรรับข้อ
          while($row=$result->fetch_array()){
           //นำมาเรียงแถวไปเรื่อยๆ
            ?>
    <div class="col">
    <div class="card">
        <img src="upload/<?php echo $row['pic'];?>" height="300" class="card-img-top">
        <div class="card-body">
            <h5 class="card-title"><?php echo $row['newsheader'];?></h5>
            <p class="card-text"><?php echo $row['newstopic'];?></p>
            <a href="test1.php?newid=<?php echo $row['newsid'];?>" class="btn btn-primary">รายละเอียดข่าว</a>
        </div>
    </div>
    </div>
    <?php   } 
    ?>
    
  </div>
  <?php include "include/footer.php";

?>
  
    </body>
</html>

