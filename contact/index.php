<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php"; ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>Contact Wonderful World of Cooking Restaurant and Tea Room in Carrollton, Texas</title>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<meta name="author" content="" />
<meta name="description" content="Wonderful World of Cooking Tea Room restaurant is located in Old Downtown Carrollton Texas. Enjoy our hearty meals and our wonderful desserts. Wonderful World of Cooking Tea room is also available for your special events." />
<meta name="keywords" content="wonderful world of cooking,tea room,tearoom,restaurant,carrollton,texas,restuarant,dining,apricot tea,old downtown carrollton" />
<link rel="shortcut icon" href="<?php echo $site_favicon; ?>" type="image/x-icon" />
<link href="/assets/styles/wwoc.css" rel="stylesheet" type="text/css" />
<script type='text/javascript' src='http://ajax.googleapis.com/ajax/libs/jquery/1.4.1/jquery.min.js'></script>
<script type='text/javascript' src='http://ajax.microsoft.com/ajax/jquery.validate/1.6/jquery.validate.pack.js'></script>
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
                        	<img src="/assets/images/hdr_contact.gif" alt="Contact Us" />
                            <p style="margin-bottom:1em;">Fill out the contact form below to receive some coupons with excellent discounts on your next visit to our <a href="http://www.wonderfulworldofcooking.com/">restaurant in Carrollton Texas</a>.</p>
                            <form id="contactform" name="contactform" method="get" action="sendmail.php">
															<table cellpadding="0" cellspacing="0">
																<tr>
																	<td><label for="name">Name:</label></td>
																	<td><input id="name" name="name" type="text" maxlength="50" size="40" /></td>
																</tr>
																<tr>
																	<td><label for="emailaddress">Email:</label></td>
																	<td><input id="emailaddress" name="emailaddress" type="text" maxlength="50" size="40" /></td>
																</tr>
																<tr>
																	<td><label for="comment">Comment:</label></td>
																	<td><textarea class="textarea" id="comment" name="comment" cols="80" rows='2'></textarea></td>
																</tr>
																<tr>
																	<td></td>
																	<td>
																		<input type="submit" value="submit" />
																		<input type="reset" value="reset" />
																	</td>
																</tr>
															</table>
														</form>
                        </div>
                    </div>
                </div>
<script type="text/javascript">
<!--
$(document).ready(function() {
	$("#contactform").attr("method", "post");
	$("#name").focus();
	$("#contactform").validate({
		rules: {
			name: {
				required: true,
				minlength: 2
			},
			emailaddress: {
				required: true,
				email: true
			},
			comment: {
				required: true,
				minlength: 2
			}
		},
		messages: { 
					name: "Enter your name.",
					emailaddress: "Enter your email address.",
					comment: "Enter your reason for contacting us."
		}
	});
});
//-->
</script>
								<div class="center_column_contact" style="width:360px;">
                    <div class="box_marroon" style="width:335px;">
                    	<div class="box_marroon_food_inner" style="width:300px;">
                        	<img src="/assets/images/hdr_contactinfo.gif" alt="Contact Info" />
                            <h2>Old Downtown Carollton </h2>
                            <p>is a charming part of our city in which shoppers and diners alike can find unique opportunities to visit interesting stores and restaurants. You won’t find the typical “chains” in this historical district, only enchanting shops and quaint dining establishments.</p>
                            <blockquote><p>“Wonderful World of Cooking has been my favorite restaurant/tea room for many years. The food is fabulous and the atmosphere is very relaxed and friendly.” - Beverly Adair.</p></blockquote>
                    	</div>
                    </div>
            	</div>
              <!--div class="right_column_contact">
                    <div class="box_sand_food">
                    	<div class="box_sand_food_inner">
												<img src="/assets/images/hdr_address.gif" alt="Our Address" />
												<p>At Broadway Place Located on Old Downtown Carrollton Square</p>
												<p>1014 South Broadway Suite 110, Carrollton, Texas 75006<br />(972) 242-0636 </p>
                        <p>We would love to hear about your dining experience. Please give a brief description of what you ordered and how you enjoyed it. </p>
                    	</div>
                    </div>
            	</div-->
            </div>
    	</div>
    	<div id="footer_container">
      		<?php include "footer.php"; ?>
		</div>
  	</div>
</div>
<?php include "google-analytics.php"; ?>
</body></html>
