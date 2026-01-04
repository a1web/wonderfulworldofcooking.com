<?php 
$imagegallery = '<div class="imagegallery">'."\n";

$imagespath = "images/"; # Location of big versions 
$thumbspath    = "images/thumbs/"; # Location of small versions
$cols   = 1; # Number of columns to display 
$descriptionsfile   = "descriptions.txt"; 
$counter = 0;

$fh = fopen($descriptionsfile, "r"); 

while(!feof($fh)) 
{ 
	if($counter > 0){
		$temp = explode(";", $line); 
	  $description[$temp[0]] = $temp[2]; 
	  $imagegallery = $imagegallery.'<a href="image.php?id='.$temp[0].'">';
	  $imagegallery = $imagegallery.'<img src="images/'.$temp[0].'" alt="'.$temp[1].'" />';
	  $imagegallery = $imagegallery.'</a>';
	  unset($temp); 
  }
	  $line=fgets($fh); 
  $counter +=1;
}
$imagegallery = $imagegallery.'</div>';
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
			padding:0;
			width:358px;
			height:400px;
			overflow:auto;
		}
		.imagegallery div {
			padding:0 4px 0 4px;
		}
	.imagegallery img{
		width: 85px;
		h:*;
		padding:2px;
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
