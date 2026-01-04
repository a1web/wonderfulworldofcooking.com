<?php 
#echo $id;

# Read description file of images
$descriptionsfile = "descriptions.txt"; 
$counter = 0;
$currentindex = -1;
$previousfile = '';
$currentimagefile = '';
$currentdecription = '';
$nextfile = '';

$fh=fopen($descriptionsfile, "r"); 

while(!feof($fh)) 
{ 
	if($counter > 0){
		$temp = explode(";", $line); 
	  	$description[$temp[0]] = $temp[1]; 
	  	#echo $temp[0];
		#echo '<br />'."\n"; 
	  	#echo $temp[1];
		#echo '<br />'."\n"; 
		
		
		#stores next file once current file is found
		if($currentindex + 1 == $counter ){
			$nextfile = $temp[0];
		}
		
		if($id == $temp[0]){
			#current file found			
			$currentindex = $counter;
			$currentimagefile = $temp[0];
			$currenttitle = $temp[1];
			$currentdecription = $temp[2];
			#echo 'found<br />';
		}
		else {
			#stores previous file while current file not found
			if($currentindex == -1 ){
				$previousfile = $temp[0];
			}		
		}
	  unset($temp); 
  }
	  $line=fgets($fh); 
  $counter +=1;
}
#echo $description[0];
#echo '<br />'."\n"; 
#echo $description[1];
#echo '<br />'."\n"; 
#echo $description[2];
#echo '<br />'."\n"; 
#echo $description[3];
#echo '<br />'."\n"; 

#echo $counter;
#echo '<br />'."\n"; 
#echo $currentindex;
#echo '<br />'."\n"; 

#$imagename = 'images/test.jpg';
#$imagetitle = 'Salad Plate';
#$imagedescription =	'<b>Salad Plate</b><br />Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.';

$imageselectorcontrols = '<a href="image_gallery.php">Top</a>&nbsp;';
if($previousfile != ''){
	$imageselectorcontrols = $imageselectorcontrols.'<a href="image.php?id='.$previousfile.'">Previous</a>&nbsp;';
}
else {
	$imageselectorcontrols = $imageselectorcontrols.'<span class="navdisabled">Previous</span>&nbsp;';
}

if($nextfile != ''){
	$imageselectorcontrols = $imageselectorcontrols.'<a href="image.php?id='.$nextfile.'">Next</a>&nbsp;';
}
else {
	$imageselectorcontrols = $imageselectorcontrols.'<span class="navdisabled">Next</span>&nbsp;';
}
#	.'<h1>'.$imagetitle.'</h1>'

$imagegallery = '<div>'
	.'<img src="images/'.$currentimagefile.'" alt="" />'
	.'<p>'
	.'<b>'.$currenttitle.'</b><br />'
	.$currentdecription
	.'</p>'
	.'<h2>'.$imageselectorcontrols.'</h2>'
	.'</div>';
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
"http://www.w3.org/TR/html4/loose.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<!-- InstanceBegin template="/Templates/3col.dwt" codeOutsideHTMLIsLocked="false" -->
<head>
	<!-- InstanceBeginEditable name="doctitle" -->
	<title>Wonderful World of Cooking | Dessert</title>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<!-- InstanceEndEditable -->
<link rel="shortcut icon" href="<?php echo $site_favicon; ?>" type="image/x-icon" />
	<link href="/assets/styles/wwoc.css" rel="stylesheet" type="text/css" />
	<!-- InstanceBeginEditable name="head" -->
	<style type="text/css">
		.imagegallery{ 
			margin:0;
			width:358px;
			height:400px;
		}
		.imagegallery div {
			padding:0px 4px 0 4px;
		}
		
		.imagegallery h1{ 
			margin:0;
			padding:0;
			font-size:12px;
		}
		.imagegallery img{			 
			width: 350px;
			padding:0px;
		}
		
		.imagegallery p{ 
			width: 350px;
			margin:0;
			padding:0;
			height:130px;
			overflow:hidden;
		}
		.imagegallery h2{ 
			width: 350px;
			heigth:12px;
			margin:0;
			padding:0;
			text-align: right;
		}
		.imagegallery .navdisabled{
			color: #fff7e0;
		}

	</style>
	<!-- InstanceEndEditable -->
</head>
<body>
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
		<tr>
			<td>&nbsp;
				</td>
			<td width="687">
				<table width="687" border="0" align="center" cellpadding="0" cellspacing="0" class="main">
					<tr>
						<td class="header" colspan="3">
							<div class="headerlinks">
								<a href="/">home</a> : <a href="/sitemap.html">sitemap</a> : <a href="/assets/pdf/wwoc-2012-menu.pdf">
									menu</a></div>
						</td>
					</tr>
					<!-- InstanceBeginEditable name="Main Content" -->
					<tr>
						<td width="226" class="main_nav">
							<!-- #BeginLibraryItem "/Library/nav.lbi" -->
							<div class="nav_top">
								<a href="/about/">
									<img src="/assets/images/nav_aboutus.gif" alt="" /></a></div>
							<div class="nav_middle">
								<a href="/">
									<img src="/assets/images/nav_dessert.gif" alt="" width="164" height="14" /></a></div>
							<div class="nav_middle">
								<a href="/food/">
									<img src="/assets/images/nav_food.gif" alt="" /></a></div>
							<div class="nav_last">
								<a href="/ourkitchen/">
									<img src="/assets/images/nav_ourkitchen.gif" alt="" width="164" height="14" /></a></div>
							<div class="nav_bottom">
								<a href="/contact/">
									<img src="/assets/images/nav_contact.gif" alt="" /></a></div>
							<!-- #EndLibraryItem -->
						</td>
						<td width="53">
						</td>
						<td width="350">
							<table class="tan_rev" style="width: 186px; height: 400px;" cellpadding="4"
								cellspacing="3">
								<tr>
									<td class='imagegallery'><? echo $imagegallery ?>
									</td>
								</tr>
							</table>
						</td>
					</tr>
					<!-- InstanceEndEditable -->
					<tr>
						<td colspan="2">
							<div class="footer">
								&copy;2006 <a href="http://www.wonderfulworldofcooking.com/" title="Wonderful World of Cooking Restaurant and Tea Room">WonderfulWorldofCooking.com</a> | Site by <a href="http://www.purecreate.net" title="Purecreate - Designers of great-looking, profitable websites"
									target="_blank">Purecreate</a>
							</div>
						</td>
					</tr>
				</table>
			</td>
			<td>&nbsp;
				</td>
		</tr>
	</table>

	<script language="JavaScript" type="text/javascript" src="/assets/scripts/wz_tooltip.js"></script>
	<script src="http://www.google-analytics.com/urchin.js" type="text/javascript">
	</script>

	<script type="text/javascript">
		_uacct = "UA-122204-4";
		urchinTracker();
	</script>

</body>
<!-- InstanceEnd -->
</html>
