<?php 
set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
include "global.php"; 
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>Map to Wonderful World of Cooking Restaurant and Tea Room in Carrollton, Texas</title>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<meta name="author" content="Stan Carver II" />
<meta name="description" content="" />
<meta name="keywords" content="directions to wonderful world of cooking,map to wonderful world of cooking" />
<link rel="shortcut icon" href="<?php echo $site_favicon; ?>" type="image/x-icon" />
<link type='text/css' rel='Stylesheet' href='/assets/styles/<?php echo $site_key; ?>.css' />
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4/jquery.min.js"></script> 
<script type="text/javascript" src="http://ecn.dev.virtualearth.net/mapcontrol/mapcontrol.ashx?v=6.2"></script> 
</head>
<body id="homepage">
<div id="wrapper_container">
	<div id="wrapper">
    	<div id="header_container">
      		<?php include "header.php"; ?>
    	</div>
    	<div id="content_container">
      		<div id="content">
					<div id="map_container" style="position:relative;height:454px;width:652px;"><div id="map" style="position:relative;height:454px;width:652px;">Map to Wonderful World of Cooking 1014 South Broadway, Suite 110, Carrollton, Texas 75006</div></div>
<script type="text/javascript">
<!--
var map = null;
var mapshape;
var maplayer;
			
function LoadVEMap(){
	map = new VEMap('map');
	
	//http://msdn.microsoft.com/en-us/library/bb412546.aspx
	//http://msdn.microsoft.com/en-us/library/bb412515.aspx
	map.LoadMap(new VELatLong(32.953138, -96.908497), 17 ,VEMapStyle.Shaded ,false);
	maplayer = new VEShapeLayer();
	map.AddShapeLayer(maplayer);

	//Add a pushpin to the new layer
	mapshape = new VEShape(VEShapeType.Pushpin, map.GetCenter());
	mapshape.SetTitle('Wonderful World of Cooking');
	mapshape.SetDescription('dining in historic downtown carrollton');
	maplayer.AddShape(mapshape); 
}

$(document).ready(function() {
	LoadVEMap();
});
			
//-->
</script>

            </div>
    	</div>
    	<div id="footer_container">
      		<?php include "footer.php"; ?>
		</div>
  	</div>
</div>
<?php include "google-analytics.php"; ?>
</body></html>