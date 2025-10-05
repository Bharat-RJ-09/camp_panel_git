<? session_start();?>
<?php
$user="admin/user/data.json";
$deco=file_get_contents($user);
$dcd=json_decode($deco,true);
$name=$dcd['name'];
$logo=$dcd['logo'];
$teg=$_GET['tig'];

?>
<?php

if(!$_POST['submit']){?>

<!DOCTYPE html><html lang="en"><head> <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Campaign Maker Panel</title> 
	<link rel="icon" type="image/png" href="<?php echo $logo;?>"/>

	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">

	<link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">

	<link rel="stylesheet" type="text/css" href="css/material-design-iconic-font.min.css">

	<link rel="stylesheet" type="text/css" href="css/animate.css">
	
	<link rel="stylesheet" type="text/css" href="css/hamburgers.min.css">

	<link rel="stylesheet" type="text/css" href="css/animsition.min.css">

	<link rel="stylesheet" type="text/css" href="css/select2.min.css">
	
	<link rel="stylesheet" type="text/css" href="css/daterangepicker.css">

	<link rel="stylesheet" type="text/css" href="css/util.css">
		<link rel="stylesheet" type="text/css" href="css/new.css">
		<link rel="stylesheet" type="text/css" href="css/neww.css">

	<link rel="stylesheet" type="text/css" href="css/main1.css"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<style>

.name{
    text-align: center;
        color: black;
        font-family: 'Montserrat';
        font-size: 15px;
        font-weight: 300;
        border-top: solid blue 1px;
        border-right: solid blue 1px;
        border-left: solid blue 1px;
        padding-right: 10px;
        padding-left: 10px;
        padding-top: 3px;
        border-radius: 4px
}
        .input{
        display: block;
        width: 90%;
        margin: 5px auto;
        text-align: center;
        color: black;
        font-family: 'Montserrat';
        padding: 0;
        font-size: 15px;
        font-weight: 500;
        height: 38px;
        border: 1px solid #047aed;
        border-radius: 4px;
        background-color: #E1F5FE;
        outline: none;
        padding: 0 5px 0 5px;
        box-shadow: 0 5px 30px rgba(255, 255, 255, 0.1);}
    
    .submit { background: #fff; padding: 6px; width: 150px; height: 40px; border: 1px solid #FF4081; margin-top: 10px; cursor: pointer; transition: 0.3s; box-shadow: 0 50px #FF4081 inset; color: #fff; font-family: 'Rajdhani', sans-serif;}.btn:hover { box-shadow: 0 0 #FF4081 inset; color: #FF4081;}.btn:focus { outline: none;}
    
</style>	
		       <?php
    
error_reporting(0);
session_start();

$session = $_SESSION['user'];

if(!$session){

echo" <div class='login-box'><h3 class='variablecolor' >Login First...";

echo"<meta http-equiv='refresh' content='0;url=login.php'>";

}else{
    if(!isset($_GET['id'])){

$status=$_GET['status'];
     if($status=="success"){
       echo '<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="delete.js"></script>';
    echo"<meta http-equiv='refresh' content='2;url=admin.php'>";
     }}}
?>
<div class="limiter">
<div class="container-login100" style="background-image: url('bg.jpg');">
<div class="wrap-login100 p-l-55 p-r-55 p-t-65 p-b-54">
<span class="login100-form-title p-b-1" style="font-size:25px !important;">
<span class="login100-form-title p-b-0" style="font-size:25px !important; font-family: "Corben", cursive;">
<center>
<b>
<h4 style="font-weight: 600; font-size: 1.2rem; color:blue; border-bottom: solid red 3px; border-radius: 15px; padding-bottom:3px; width:70%;" >CAMPAIGN EDITOR</h4></b>
<?php
if(!isset($_GET['sb'])){
$id=$_GET['cpid'];
$file="cdb/$id/$id.json";
$json_object=file_get_contents($file);
$dec=json_decode($json_object,true);
$trklink=$dec['url'];
$cn=$dec['cname'];
$csn=$dec['sname'];
$uamo=$dec['peruser'];
$refamo=$dec['ref'];
$stp1=$dec['con1'];
$stp2=$dec['con2'];
$stp3=$dec['con3'];
$stp4=$dec['con4'];

echo '
<form method="POST">
<div class="form-group">
    <font color="red">&#x29EA;</font>
    <br><font class="name">Tracking Link</font><br><input type="text"class="input5" name="url" Placeholder="Tracking Link" value="'.$trklink.'">
	    <br><font class="name">Campaign Name</font><br><input type="text"class="input4" name="cname" Placeholder="Campaign Name" value="'.$cn.'">
    <input type="hidden"class="input3" name="sname" Placeholder="Campaign Short Name"value="'.$csn.'" readonly>
        <br><font class="name">User Amount</font><br><input type="number"class="input2" name="peruser" Placeholder="Amount per user " value="'.$uamo.'">
    <br><font class="name">Refer Amount</font><br><input type="number" class="input1" name="ref" Placeholder="Amount per refer " value="'.$refamo.'">
	    <br><font class="name">Step-1</font><br><input type="text"class="input" name="pnum" Placeholder="Step 1: Enter Your Number"  readonly value="Enter Your Number" readonly>
    <br><font class="name">Step-2</font><br><input type="text"class="input" name="con1" Placeholder="Step 2:                                   " value="'.$stp1.'">
       <br><font class="name">Step-3</font><br> <input type="text"class="input" name="con2" Placeholder="Step 3:                                   " value="'.$stp2.'">
    <br><font class="name">Step-4</font><br><input type="text"class="input" name="con3" Placeholder="Step 4:                                   " value="'.$stp3.'">
	    <br><font class="name">Step-5</font><br><input type="text"class="input" name="con4" Placeholder="Step 5:                                   " value="'.$stp4.'">
    <input type="Submit"class="submit" name="submit" value="Edit Camp"></span></span>';
        }?>
<?php
}else{
$url=$_POST['url'];
$nu=$_POST['pnum'];
$peruser=$_POST['peruser'];
$cname=$_POST['cname'];
$sname=$_POST['sname'];
$ref=$_POST['ref'];
$cn1=$_POST['con1'];
$cn2=$_POST['con2'];
$cn3=$_POST['con3'];
$cn4=$_POST['con4'];
$domain=$_SERVER['SERVER_NAME'];
$in='{"url":"'.$url.'","peruser":"'.$peruser.'","ref":"'.$ref.'","cname":"'.$cname.'","sname":"'.$sname.'","con1":"'.$cn1.'","con2":"'.$cn2.'","con3":"'.$cn3.'","con4":"'.$cn4.'"}';
$user_code=rand(10000,9999999);
mkdir("cdb/$sname");
mkdir("refrs/camp/$sname");
file_put_contents("cdb/$sname/$sname.json",$in);
file_put_contents("cdb/$sname/clone$sname.json",$in);

echo ' <!DOCTYPE html><html lang="en"><head> <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>CAMP MAKER PANEL</title> 	<link rel="icon" type="image/png" href="https://i.ibb.co/xH2sTT5/icon.png"/>

	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">

	<link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">

	<link rel="stylesheet" type="text/css" href="css/material-design-iconic-font.min.css">

	<link rel="stylesheet" type="text/css" href="css/animate.css">
	
	<link rel="stylesheet" type="text/css" href="css/hamburgers.min.css">

	<link rel="stylesheet" type="text/css" href="css/animsition.min.css">

	<link rel="stylesheet" type="text/css" href="css/select2.min.css">
	
	<link rel="stylesheet" type="text/css" href="css/daterangepicker.css">

	<link rel="stylesheet" type="text/css" href="css/util.css">
		<link rel="stylesheet" type="text/css" href="css/new.css">
		<link rel="stylesheet" type="text/css" href="css/neww.css">

	<link rel="stylesheet" type="text/css" href="css/main1.css"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<style>
        .input{
        display: block;
        width: 90%;
        margin: 5px auto;
        text-align: center;
        color: black;
        font-family: "Montserrat";
        padding: 0;
        font-size: 15px;
        font-weight: 500;
        height: 38px;
        border: 1px solid #047aed;
        border-radius: 4px;
        background-color: #E1F5FE;
        outline: none;
        padding: 0 5px 0 5px;
        box-shadow: 0 5px 30px rgba(255, 255, 255, 0.1);}
    
    .name{
    text-align: center;
        color: red;
        font-family: "Montserrat";
        font-size: 15px;
        font-weight: 600;
        border-bottom: solid blue 3px;
        border-right: solid blue 3px;
        border-left: solid blue 3px;
        padding-right: 10px;
        padding-left: 10px;
        padding-bottom: 1px;
        border-radius: 5px;}
    
    .btn { background: #fff; padding: 6px; width: 150px; height: 40px; border: 1px solid #FF4081; margin-top: 10px; cursor: pointer; transition: 0.3s; box-shadow: 0 50px #FF4081 inset; color: #fff; font-family: "Rajdhani", sans-serif;}.btn:hover { box-shadow: 0 0 #FF4081 inset; color: #FF4081;}.btn:focus { outline: none;}
</style>	


<center>
<br><br>
<font class="name">CAMPAIGN EDITED SUCCESSFULLY</font>
<br><br><br>
<center>
<h4 style="font-weight: 600; font-size: 1.2rem; color:blue; border-bottom: solid red 1.5px; border-radius: 15px; padding-bottom:3px; width:50%;" >Camp Link</h4></b><div class="form-group"> <input type="text" readonly id="num"class="input" value="https://'.$domain.'/camp/?camp='.$sname.'">
<button class="btn"id="submit" onclick="myFunction()">Copy</button></center><hr>';
echo " <br> <b>
<h4 style='font-weight: 600; font-size: 1.2rem; color:blue; border-bottom: solid red 1.5px; border-radius: 15px; padding-bottom:3px; width:50%;'' >Refer & Earn</h4></b>";
echo " <div class='form-group'><input type='text'class='input' readonly id='num1' value='https://$domain/camp/refer.php?camp=$sname'>
<button id='submit'class='btn' onclick='myFunction1()'>Copy</button><hr>
";
echo " <br><b>
<h4 style='font-weight: 600; font-size: 1.2rem; color:blue; border-bottom: solid red 1.5px; border-radius: 15px; padding-bottom:3px; width:50%;' >Self Refer Link</h4></b> ";
echo " <div class='form-group'><input type='text'class='input' readonly id='num2' value='https://$domain/camp/create.php?camp=$sname'>
<button id='submit'class='btn' onclick='myFunction2()'>Copy</button>
";
?>

<script>
function myFunction() {
  var copyText = document.getElementById("num");
  copyText.select();
  copyText.setSelectionRange(0, 99999)
  document.execCommand("copy");
  alert("Campaign Link Copied");
}
function myFunction1() {
  var copyText = document.getElementById("num1");
  copyText.select();
  copyText.setSelectionRange(0, 99999)
  document.execCommand("copy");
  alert("Refer Link Copied");
}
function myFunction2() {
  var copyText = document.getElementById("num2");
  copyText.select();
  copyText.setSelectionRange(0, 99999)
  document.execCommand("copy");
  alert("Self Refer Link Copied");
}

</script>
<?php
}