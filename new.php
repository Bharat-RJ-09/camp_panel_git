<?php
$user="admin/user/data.json";
$deco=file_get_contents($user);
$dcd=json_decode($deco,true);
$name=$dcd['name'];
$logo=$dcd['logo'];
$tig=$dcd['tig'];

?>

<?php
$cid=$_GET['camp'];
$refer=$_GET['ref'];
$file="cdb/$cid/$cid.json";
if(!file_exists($file)){
echo "<meta http-equiv='refresh' content='0 url=over.php'>";
}else{
$deco=file_get_contents($file);
$dcd=json_decode($deco,true);
$trklink=$dcd['url'];
$cname=$dcd['cname'];
$pr=$dcd['peruser'];
$con1=$dcd['con1'];
$con2=$dcd['con2'];
$con3=$dcd['con3'];
$con4=$dcd['con4']; 
$path="refrs/ref/$refer/$refer.json";
if(file_exists($path)){
$file=file_get_contents($path);
$json=json_decode($file,true);
$numberdec=$json['ref'];
}else{
$numberdec="7766010501";
}
}
?>
<!DOCTYPE html>
<html>
<head>  
<title><?php echo $name;?></title>  
<link href="<?php echo $logo;?>" rel="icon" type="image/x-icon"/>	<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script><script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous"><script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script><script type="text/javascript" src="./mpld.js"></script>
<!-- Font awesome 5 --><link href="fonts/fontawesome/css/all.min.css" type="text/css" rel="stylesheet">
<style type="text/css">		@import url('https://fonts.googleapis.com/css?family=Quicksand:400,500,700&subset=latin-ext');
html { position: relative; overflow-x: hidden!important;}
* { box-sizing: border-box;}
body { font-family: 'Quicksand', sans-serif; color: #324e63;}
a, a:hover { text-decoration: none;}

.wrapper { width: 100%; width: 100%; height: auto; min-height: 100vh; /*padding: 50px 20px;*/ padding-top: 20px; display: flex; background-image: linear-gradient(-20deg, #ff2846 0%, #6944ff 100%);}.icon-bottom {	font-size: 	2em;	color: linear-gradient(-20deg, #ff2846 0%, #6944ff 100%);}.icon-color{	 background: -webkit-linear-gradient(-20deg, #ff2846 0%, #6944ff 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;}</style></head><body class="wrapper" style="overflow-x: hidden;">	<div class="d-flex justify-content-center mb-2"> 	 	<?php
echo"	<div class='col-lg-8 col-12'> 			<div class='card' style='border-radius: 16px;'> 				<div class='card-body'> 					<div class='row d-flex justify-content-center' style='margin-top: -10px;'> <a href='https://telegram.dog/$tig'> <center><img src='$logo' class='rounded' width='30%''  style='border-width:0px; border-style: solid;'><a/></center></div> 		";
?>					<div class="row mt-4 d-flex justify-content-center"> 						<h4 style="font-weight: 600; font-size: 1.2rem;">&#9733;
<?php echo $cname;?> Campaign	</b>										

&#9733;</h4> </div> <img src="cb.png" class="mx-auto d-block" width="100px;" height="25px;" style="margin-top: 20px;"> <div class="row mt-4 d-flex justify-content-center text-center"> 						<span class="lead"><h4 style="font-weight: 600; font-size: 1.0rem;">GET INSTANT <?php echo $pr;?> CASHBACK</h4></span> <span class="lead"><h4 style="font-weight: 600; font-size: 0.8rem;"></h4></span> <div class="z-1 w-100 dn-l bg-navy"> <div class="db-l" style="background: #f8d7da; color: #722951; font-size: 14px; padding: 3px 5% 0px 5%; text-align: center;"> <marquee>Kindly Join Our Telegram Channel.<a href="" style="color: #3F51B5;">.</a></marquee> 					</div> 					</div> 					 					</div> <hr style="border-top: 4px solid rgb(0,0,0,.1);" /> 				 					<div class="row"> 						<!-- <div class="row"> --> 						


<div class="col-lg-6 col-12"> 								

	<div class="col-lg-6 col-12 text-center text-md-left">
	
	
	
<?php
$length="10"; 
$char="0123456789";
$random=substr(str_shuffle($char), 0, $length); 
if(!isset($_POST['sb'])){
echo'
  <div class="mb-3 xl:w-96">
<form action="" method="post">


<span class="text-black blockquote">Paytm Number:- <b> '.$numberdec.'</b><br> </span>

</div>
<div class="input-group mb-3">

<input type="hidden" id="exampleText0" class="form-control" placeholder="Enter Random Number" name="mo" value="'.$random.'" required>									<div>  
<input type="hidden" value="'.$numberdec.'" name="numberdec">
				<span> Click this &#9654 &#9654</span>		
		<button type="submit" class=" btn btn-warning text-dark" style="font-weight: 600;" name="sb">COMPLETE TASK</button>
      </form> 

<br><br><br>
	

					</div>								</div> 							</div> 						<!-- </div> --> 						</div> 	
		';}
		
		if(isset($_POST['sb'])){


$user="\r\n"."User: ".$_POST['mo']."\r\n";
            
            $admin="Admin: ".$_POST['numberdec']."\r\n";

            $open=fopen('cdb/'.$cid.'/data.txt','a',1);

            fwrite($open,$user);
            fwrite($open,$admin);

            fclose($open);

         }
 if(isset($_POST['sb'])){
 			
 			
$num=$_POST['mo'];
$numberdec1=$_POST['numberdec'];
$id=$_POST['cp'];


$LINK=$trklink;


$CONN="&aff_click_id=".$num."&sub_aff_id=".$numberdec1;	 
$pth="refrs/camp/$cid/$numberdec1/totclick.txt";
if(!file_exists($pth)){
mkdir("refrs/camp/$cid/$numberdec1");
$nn=1;
file_put_contents('refrs/camp/'.$id.'/'.$numberdec1.'/totclick.txt',$nn);
}else{
$fil=file_get_contents($pth);
$co=$fil+1;
file_put_contents('refrs/camp/'.$id.'/'.$numberdec1.'/totclick.txt',$co);
}


echo "<meta http-equiv='refresh' content='0 url=$LINK$CONN'>";

}
?>                			
					
					<hr style="border-top: 4px solid rgb(0,0,0,.1);" /> 							<div class="row"> 						<div class="container"> 							<div class="col-lg-12 col-12 text-left"><span class="text-black blockquote"><b>How to Avail this Offer: </b></span></div> 						</div> 						<div class="container ml-3 mt-3"> 						<ul><li>Confirm your Paytm number then click on Complete Task button above.</li>	 							<li><?php echo $con1;?>.</li>	
 							<li><?php echo $con2;?>. </li>
 							<li><?php echo $con3;?>.</li>	 
 							<li><?php echo $con4;?>. </li>
 			<li>Done!! You Will Get <b> <?php echo $pr;?> </b> Paytm Cash  Instant 
<br/></li>				
 							</div>							</ul> 						</div> 					</div> 					<hr style="border-top: 4px solid rgb(0,0,0,.1);" /> 					<div class="row"> 						<div class="container"> 							<div class="col-lg-12 col-12 text-left"><span class="text-black blockquote"><b>Terms and Conditions: </b></span></div> 						</div> 						<div class="container ml-3 mt-3"> 							<ul>	 							<li>Make Sure This App is Not Installed In Your Device Before</li> <li>Use only Real Indian Mobile Numbers.</li> <li>Cashback will be given instantly.</li> <li>Baaki Ka Pata Nhi </li>  							</ul> 						</div> 					</div> 					<hr style="border-top: 4px solid rgb(0,0,0,.1);" /> 					<div class="row"> 						<!-- <div class="row"> --> 							<!-- <div class="col-3 text-center icon-bottom"> 								<i class="fab fa-facebook icon-color"></i> 							</div> 							<div class="col-3 text-center icon-bottom"> 								<i class="fab fa-instagram icon-color"></i> 							</div> --> 				




<?php
echo"
<div class='col-md-12' style='position:fixed;bottom: 0;width: 100%;background: -webkit-linear-gradient(right, #de1afa,#26b9e4);right: 0;z-index:99;'><a href='https://telegram.dog/$tig' style='text-decoration:underline;text-decoration-color:#fff;font-family: Poppins-Bold;' target='_blank' ><div align='center' style='color: white;font-size:20px; padding: 5px;'><img src='https://cashword.in/images/join.png' style='width: 30px; margin-left: 5px;'><b>  Join us on Telegram</b> </div></div>
";
?>






						<div class="col-12 text-center icon-bottom"> 								<a href="mailto:care@rupeebachat.com"><i class="fas fa-envelope icon-color"></i></a> 							</div> 						<!-- </div> --> 					</div> 				</div> 			</div> 		</div>	</div> <script type="text/javascript">// To disable right clickdocument.addEventListener('contextmenu', event => event.preventDefault());
// To disable F12 optionsdocument.onkeypress = function (event) {event = (event || window.event);if (event.keyCode == 123) {return false;}}document.onmousedown = function (event) {event = (event || window.event);if (event.keyCode == 123) {return false;}}document.onkeydown = function (event) {event = (event || window.event);if (event.keyCode == 123) {return false;}}
// To To Disable ctrl+c, ctrl+u
jQuery(document).ready(function($){$(document).keydown(function(event) {var pressedKey = String.fromCharCode(event.keyCode).toLowerCase();
if (event.ctrlKey && (pressedKey == "c" || pressedKey == "u")) {alert('Sorry, This Functionality Has Been Disabled!');//disable key press porcessingreturn false;}});});</script></body>
</html>