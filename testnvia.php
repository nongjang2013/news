<?php
session_start();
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
      <h2>เพิ่มข้อมูลข่าว</h2>
      <?php
      if(filter_input(INPUT_POST,'submit')){ //ถ้ากดปุ่ม
        $newsheader=filter_input(INPUT_POST,'newsheader');
        $newstopic=filter_input(INPUT_POST,'newstopic');
        $newsdetail=filter_input(INPUT_POST,'newsdetail');
        $newsdate=date("Y-m-d");
        $sql="SELECT MAX(newsid) AS maxid FROM news"; 
        $result=$db->query($sql);
        $row_cnt=$result->num_rows;
      
        if($row_cnt>0){
            $row=$result->fetch_array();
            $newsid=$row['maxid']+1;
        }
        else{
            $newid=1;
        }
        $imageupload = isset($_FILES['imageupload']['tmp_name'])? $_FILES['imageupload']['tmp_name']: "";  
        $imageupload_name = isset($_FILES['imageupload']['name'])? $_FILES['imageupload']['name'] : "";
        
        if($imageupload){  
            $arraypic = explode(".",$imageupload_name);//แบ่งชื่อไฟล์กับนามสกุลออกจากกัน    
            $filename = $arraypic[0];//ชื่อไฟล์  
            $filetype = $arraypic[1];//นามสกุลไฟล์  
                        
            if($filetype=="jpg"||$filetype=="jpeg"||$filetype=="png"||$filetype=="gif"){  
                $pic = "news".$newsid.".".$filetype;//รวมชื่อไฟล์กับนามสกุลเข้าด้วยกัน  
                copy($imageupload,"upload/".$pic); //อัฟไฟล์ขึ้นเซิร์ฟเวอร์ โฟลเดอร์สำหรับเก็บรูป/ไฟล์รูป   
            }else {  
                echo "<h3>ERROR : ไม่สามารถ Upload รูปภาพได้</h3>";  
            }  
        }
        $sql="INSERT INTO news(newsid, newsdate, newsheader, newstopic, newsdetail, pic) VALUES('$newsid','$newsdate','$newsheader','$newstopic','$newsdetail','$pic')";
        $db->query($sql);
        echo "<script language=\"javascript\">";
        echo "alert('บันทึกข้อมูลเรียบร้อยแล้ว');";
        echo "location='news_list.php'";
        echo "</script>";
      }
?>
    <form method='post' action='' enctype="multipart/form-data"> <!-- ดึงรูปเข้าดาต้าเบส --> 
        <div class="mb-3">
            <label for="newsheader" class="form-label">หัวข้อข่าว</label>
            <input type="text" class="form-control" name="newsheader" id="newsheader" 
            placeholder="หัวข้อข่าว">
        </div>
        <div class="mb-3">
            <label for="newstopic" class="form-label">สรุปข่าว</label>
            <input type="text" class="form-control" name="newstopic" id="newstopic" 
            placeholder="สรุปข่าวสั้นๆ">
        </div>
        <div class="mb-3">
            <label for="newsdetail" class="form-label">รายละเอียดข่าว</label>
            <textarea class="form-control" name="newsdetail" id="newsdetail"></textarea>
        </div>
        <div class="mb-3">
            <label for="pic" class="form-label">ภาพหน้าปก</label>
            <input type="file" class="form-control" name="imageupload" id="imageupload">
        </div>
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
