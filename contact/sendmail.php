<?php
if($_SERVER['REQUEST_METHOD'] == 'POST'){
	$name = stripslashes($_REQUEST['name']);
	$from = stripslashes($_REQUEST['emailaddress']);
	$to = "webmaster@a1webconsulting.com,wwoc_98@yahoo.com,karim@wonderfulworldofcooking.com";
	$subject = "wonderfulworldofcooking.com: comment";
	$message = "Name: $name<br />From: $from<br />Message: ".stripslashes($_REQUEST['comment']);

	$emailmessage =  $message."<br /><br />"
		."URL: ".$_SERVER["HTTP_HOST"].$_SERVER['REQUEST_URI']."<br />"
		."ipaddress: ".$_SERVER['REMOTE_ADDR']."<br />"
		."browser: ".$_SERVER['HTTP_USER_AGENT']."<br />";
	if( isset($_SERVER['HTTP_REFERER'])) {$emailmessage .= "referrer: ".$_SERVER['HTTP_REFERER']."<br />"; }

	include('Mail.php'); // FYI - Mail.php is part of PEAR

	$smtp = Mail::factory('smtp',
		array ('host' => "secure.emailsrvr.com",
			'auth' => true,
			'username' => "no-reply@a1webconsulting.com",
			'password' => "wA5ubrAvad6h")
		);

	$headers = array( 
		"From" => $from,
		"Subject" => $subject,
		"MIME-Version" => "1.0",
		"Content-type" => "text/html; charset=iso-8859-1"
	);

	$mail = $smtp->send($to, $headers, $emailmessage);

	//mail("karim@wonderfulworldofcooking.com", $subject, stripslashes($message), "From: $email\r\n");
	//mail("webmaster@a1webconsulting.com", $subject, stripslashes($message), "From: $email\r\n");
	header( "Location: thankyou.php" );

}