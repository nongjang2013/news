
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>หัวข้อข่าว</title>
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
      <?php include "include/testh.php";
          include "include/conn.php";
      ?>
      <div id="carouselExample" class="carousel slide">
        <div class="carousel-inner">
          <div class="carousel-item active">
          <img src="banner/banner1.jpg" class="d-block w-100" alt="...">
      </div>
    <div class="carousel-item">
      <img src="banner/banner2.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="banner/banner3.png" class="d-block w-100" alt="...">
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
  <br>
      <div class="text-bg-danger p-3">ข่าวเด่น</div>
  <br>
      <div class="row row-cols-3">
      <?php
          $sql="SELECT * FROM news ORDER BY newsid DESC limit 6";//ตัวแปรไว้เก็บตัวภาษาsql เลียงลำดับตามรหัสข่าวจากมากไปน้อย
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
            <a href="news_detail.php?newid=<?php echo $row['newsid'];?>" class="btn btn-primary">รายละเอียดข่าว</a>
        </div>
    </div>
    </div>
    <?php   } 
    ?>
  </div>

    </div>
    </div>
    <?php include "include/footer.php";

      ?>
  </body>
</html>
