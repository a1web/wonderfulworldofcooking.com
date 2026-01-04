<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php"; ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>Food of Wonderful World of Cooking Restaurant and Tea Room in Carrollton, Texas</title>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<meta name="author" content="Stan Carver II" />
<meta name="description" content="Wonderful World of Cooking Tea Room restaurant is located in Old Downtown Carrollton Texas. Enjoy our hearty meals and our wonderful desserts. Wonderful World of Cooking Tea room is also available for your special events." />
<meta name="keywords" content="wonderful world of cooking,tea room,tearoom,restaurant,carrollton,texas,restuarant,dining,apricot tea,old downtown carrollton" />
<link rel="shortcut icon" href="<?php echo $site_favicon; ?>" type="image/x-icon" />
<link href="/assets/styles/wwoc.css" rel="stylesheet" type="text/css" />
</head>
<body>
<div id="wrapper_container">
	<div id="wrapper">
    	<div id="header_container">
      		<?php include "header.php"; ?>
    	</div>
    	<div id="content_container">
      		<div id="content">
   	  	  	  	<div class="nav_column">
   	    			<?php include "nav.php"; ?>
              	</div>
                <div class="center_column">
                	<div class="box_beige">
                    	<div class="box_beige_food_inner">
                        	<img src="/assets/images/hdr_ourclients.gif" alt="" />
                            <a href="/assets/images/soup_salad_sandwich.jpg" class="preview" title="Soup Salad Sandwich"><img src="/assets/images/pics-027.jpg" alt="Bowl of Soup" /></a>
							<p>Come in and see why our loyal customers love dining with us. A nice friendly atmosphere with delicious menu items await you.</p> 
                    	</div>
                    </div>
                    <div class="box_marroon">
                    	<div class="box_marroon_food_inner">
                        	<img src="/assets/images/1txt2.jpg" alt="" />
                            <a href="/assets/images/chicken_broccoli_crepes.jpg" class="preview" title="Chicken and Broccoli Crepes"><img src="/assets/images/pics_chicken.jpg" alt="chicken dinner" /></a>
                            <h2>Chicken and Broccoli Crepes</h2>
                            <p>This tempting entree´ is a shredded chicken breast with broccoli and cream sauce filling.</p>
                            <a href="/assets/images/beef_stroganoff.jpg" class="preview" title="Beef Stroganoff"><img src="/assets/images/pic_stroganoff.jpg" alt="stroganoff dinner" /></a>
                            <h2>Beef Stroganoff</h2>
                            <p>Sirloin tips of Beef served over noodles with our tasty sour cream sauce</p>
                    	</div>
                    </div>
            	</div>
                <div class="right_column">
                	<div class="box_sand_food">
                    	<div class="box_sand_food_inner">
                        	<img src="/assets/images/hdr_ourfood.gif" alt="Our Food" />
                            <p>Meals prepared fresh daily with only the finest ingredients are sure to please the most discerning of appetites.</p>
                    	</div>
                    </div>
                    <div class="box_sand_food">
                    	<div class="box_sand_food_inner">
                        	<img src="/assets/images/hdr_weoffer.gif" alt="We Offer" />
                            <a href="/assets/images/chicken_enchiladas.jpg" class="preview" title="Chicken Enchiladas"><img src="/assets/images/pic_enchilada.jpg" alt="Chicken Enchilada Dinner" /></a>
                            <h2>Green Chicken Enchiladas</h2>
                            <p>This dish is topped with a variety of cheeses, picante, sour cream ,verde sauce, and tortilla chips</p>
                            <a href="/assets/images/soup_salad_sandwich.jpg" class="preview" title="Soup Salad Sandwich"><img src="/assets/images/pic_soup.jpg" alt="Soup Dinner" /></a>
                            <h2>Soup, Salad, and Sandwiches</h2>
                            <p>Choose from a variety of soups and chicken, tuna, or egg salad sandwiches as well as garden salad with our raspberry vinaigrette dressing.</p>
                    	</div>
                    </div>
            	</div>
            </div>
    	</div>
    	<div id="footer_container">
      		<?php include "footer.php"; ?>
		</div>
  	</div>
</div>
<?php include "google-analytics.php"; ?>
<script type='text/javascript' src='http://ajax.googleapis.com/ajax/libs/jquery/1.4.1/jquery.min.js'></script>
<script type='text/javascript' src='/assets/scripts/tooltip.js'></script>
</body></html>