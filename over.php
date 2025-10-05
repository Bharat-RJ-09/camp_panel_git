  <?php
$user="admin/user/data.json";
$deco=file_get_contents($user);
$dcd=json_decode($deco,true);
$name=$dcd['name'];
$logo=$dcd['logo'];
$tig=$dcd['tig'];
?>

<!DOCTYPE html>
<html>
  <head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    
  <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@300&display=swap" rel="stylesheet">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@300&display=swap" rel="stylesheet">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@200&display=swap" rel="stylesheet">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300&display=swap" rel="stylesheet">

    <title><?php echo $name;?></title>
  <style> 
  *{
  margin: 0;
  padding: 0;
}
.container{
  width: 100%;
  height: 100vh;
  background: linear-gradient( 109.6deg,  rgba(61,245,167,1) 11.2%, rgba(9,111,224,1) 91.1% );
  display: flex;
  justify-content: center;
  align-items: center;
}
.box{
  width: 90%;
  height: 500px;
  background: white;
  opacity: 80%;
  margin-bottom: 100px;
  border-radius: 5px;
  box-shadow: 1px 1px 100px;
}

.logo{
  background: linear-gradient( 109.6deg,  rgba(247,253,166,1) 11.2%, rgba(128,255,221,1) 57.8%, rgba(255,128,249,1) 85.9% );
  height: 100px;
  width: 100%;
  border: 1px solid green;
}
.logo-image{
  height: 150px;
  border-radius: 50%;
  border: 2px solid ;
  margin: 0;
}
.content{
  display: block;
  width: 80%;
  background: #e5e7e5ae;
  border: 1px solid #9fbcd1;
  border-radius: 10px;
}
.warn,
.warn::before,
.warn::after
{
  position: relative;
  padding: 0;
  margin: 0;

}

.warn {
  font-size: 36px;
  color: transparent;
}

.warn.warning {
  display: inline-block;

  top: 0.225em;

  width: 1.15em;
  height: 1.15em;

  overflow: hidden;
  border: none;
  background-color: transparent;
  border-radius: 0.625em;
}

.warn.warning::before {
  content: "";
  display: block;
  top: -0.08em;
  left: 0.0em;
  position: absolute;
  border: transparent 0.6em solid;
  border-bottom-color: #fd3;
  border-bottom-width: 1em;
  border-top-width: 0;
  box-shadow: #999 0 1px 1px;
}

.warn.warning::after {
  display: block;
  position: absolute;
  top: 0.3em;
  left: 0;
  width: 100%;
  padding: 0 1px;
  text-align: center;
  font-family: "Garamond";
  content: "!";
  font-size: 0.65em;
  font-weight: bold;
  color: #333;
}
.content h1{
  font-family: 'Roboto Slab', serif;
}
.content h3{
  font-family: 'IBM Plex Sans Thai', sans-serif;
}
#timer{
  font-family: 'Roboto Mono', monospace;
}
#promo{
  font-family: 'Ubuntu', sans-serif;
  font-weight: bold;
}
hr.hr{
  border-top: 2px dotted green;
}
  </style>
  </head>
  <body>
    <div class="container">
  
      <div class="box">
        <center>
          
          <div class="logo">
            <img class="logo-image" src="<?php echo $logo;?>">
          </div>
          <br><br><br>
          <div class="content">
            <br><span class="warn warning"></span><h1>Campaign Over</h1>
          <br>
          <h3>THANKS FOR DOING OUR CAMPAIGN </h3>

          </div>
          <br><br>
          <p id="promo">To Get More Campaigns <a href="https://telegram.dog/<?php echo $tig;?>">CLICK HERE</a></p>
          <br><hr class="hr"><br>
                <!-- Redirection Counter -->
<script type="text/javascript">
  var count = 3; 
  var redirect = "https://telegram.dog/<?php echo $tig;?>"; 

  function countDown() {
    var timer = document.getElementById("timer"); // Timer ID
    if (count > 0) {
      count--;
      timer.innerHTML = "Redirecting to our telegram channel  within " + count + " seconds"; // Timer Message
      setTimeout("countDown()", 1000);
    } else {
      window.location.href = redirect;
    }
  }
</script>
             <h4 id="timer">
        <script type="text/javascript">
          countDown();
        </script>
      </h4>
        </center>
      </div>
      
    </div>
    

  </body>
</html>
       