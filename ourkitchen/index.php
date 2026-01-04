<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php"; ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>The Kitchen of Food Wonderful World of Cooking Restaurant and Tea Room in Carrollton, Texas</title>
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
                <div class="top_row">
                	<div class="box_beige_about">
                    	<div class="box_beige_about_inner">
                        	<img src="/assets/images/hdr_kitchen.gif" alt="Our Kitchen" />
                            <a href="/assets/images/soup_salad_sandwich.jpg" class="preview" title="Soup Salad Sandwich"><img src="/assets/images/pic_ourkitchen.jpg" alt="Our Kitchen" /></a>
                            <p>We use only the finest ingredients to prepare our quality meals and desserts. Whether you are in the mood for fresh fruit, hearty soup, or vegetable lasagna, you will find something to tempt your appetite at Wonderful World.</p>
                        </div>
                    </div>
                </div>
                <div class="center_column_kitchen">
                    <div class="box_marroon">
                    	<div class="box_marroon_food_inner">
                        	<img src="/assets/images/hdr_cuisine.gif" alt="Our Cuisine" />
                            <a href="/assets/images/chicken_broccoli_crepes.jpg" class="preview" title="Chicken Broccoli Crepes"><img src="/assets/images/pic_cuisine.jpg" alt="Chicken Broccoli Crepes" /></a>
                            <h2>Don&rsquo;t let the tearoom setting fool you.</h2>
                            <p>You won&rsquo;t be served a skimpy array of finger sandwiches which leave you feeling hungry. The Wonderful World of Cooking Tearoom serves delicious, hearty meals such as beef stroganoff as well as beautiful, scrumptious salads, not the mention the fabulous handmade desserts. See our <a href="/assets/pdf/wwoc-2013-menu.pdf">menu</a> for a full view of our selections.</p>
                    	</div>
                    </div>
            	</div>
                <div class="right_column_kitchen">
                    <div class="box_sand_food">
                    	<div class="box_sand_food_inner">
                            <img src="/assets/images/ladies_having_tea.jpg" alt="Ladies Having Tea" />
                            <p>Let the Wonderful World of Cooking Tearoom host your next bridal shower, graduation party, or office luncheon. If you prefer, you may reserve our banquet room for your event. We offer delicious meals in pleasant surroundings. Call us to schedule your event. Your guests will love you for it.</p>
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