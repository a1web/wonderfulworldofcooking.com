<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<style type="text/css">
	.imagegallery img{
		width: 85px;
		h:*;
	}
</style>
</head>
<body>
<?php
# Read description file of images
$descriptionsfile = "descriptions.txt"; 
$counter = 0;
$currentindex = -1;

$fh=fopen($descriptionsfile, "r"); 

while(!feof($fh)) 
{ 
	if($counter > 0){
	  $temp = explode(",", $line); 
	  $description[$temp[0]] = $temp[1]; 
	  echo $temp[0];
		echo '<br />'."\n"; 
	  echo $temp[1];
		echo '<br />'."\n"; 
		if($id == $temp[0]){
			echo 'found<br />';
		}
	  unset($temp); 
  }
	  $line=fgets($fh); 
  $counter +=1;
}

?>
<?php 

$imagespath = "images/"; # Location of big versions 
$thumbspath    = "thumbs/"; # Location of small versions
$text   = "image_gallery_descriptions.txt"; 

# Read directory of images
if ($handle = opendir($imagespath)) { 
   while (false !== ($file = readdir($handle))) { 
       if ($file != "." && $file != ".." && $file != rtrim($thumbspath,"/")) { 
           $files[] = $file; 
       } 
   } 
   closedir($handle); 
} 

echo '<div class="imagegallery">'."\n";
foreach($files as $file) 
{ 
  	echo '<img src="'.$imagespath.$file.'" alt="" />';
	echo '<br />'."\n"; 
} 
echo '</div>';
?>
<?php include "google-analytics.php"; ?>
</body></html>