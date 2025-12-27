<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php"
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>Contact<?php echo $site_name; ?>-  Wierzbicki &amp; Stephenson</title>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<meta name="keywords" content="<?php echo $site_keywords; ?>" />
<meta name="description" content="<?php echo $site_description; ?>" />
<meta name="author" content="<?php echo $site_author; ?>" />
<link rel="shortcut icon" href="http://www.a1webconsulting.com/favicon.ico" type="image/x-icon" />
<link type="text/css" rel="Stylesheet" href="/assets/styles/<?php echo $site_key; ?>.css" />
<script type="text/javascript" src="/assets/scripts/prototype.js"></script>
<script type="text/javascript" src="/assets/scripts/livevalidation_prototype.js"></script>
</head>
<body>
<div id="wrapper">
	<?php include "header.php" ?>
	<?php include "nav-top.php" ?>
	<?php include "banner.php" ?>
	<div id="content">
		<h1>Contact Wierzbicki &amp; Stephenson</h1>
		<p>Located at 220 West Garden Street, Suite 801, Pensacola, Florida,  Wierzbicki &amp; Stephenson serves the Escambia, Santa Rosa, Okaloosa and Walton counties in Northwest Florida.  We also have a satellite office located at 348 Miracle Strip Parkway, Suite 11, Ft. Walton Beach, Florida.</p>
		<table>
			<tr>
				<td style="background: url(/assets/images/content-background-4.jpg) top left no-repeat; padding: 0 2em 0 170px; height: 300px; white-space:nowrap;"><?php echo $site_name ?><br/>
					<?php echo $site_mailingaddress ?><br />
					<?php echo $site_phone ?><br />
					<br />
					<script language="javascript" type="text/javascript">
<!--
// Copyright © 2005 Voormedia - WWW.VOORMEDIA.COM
var i,y,x="3c6120687265663d226d61696c746f3a77737265706f7274696e674070656e7361636f6c61636f7572747265706f7274696e672e636f6d223e656d61696c3c2f613e";y='';for(i=0;i<x.length;i+=2){y+=unescape('%'+x.substr(i,2));}document.write(y);//--></script>
				</td>
				<td><form id="emailform" name="emailform" action="/sendmail.php?redirect_url=thankyou.html" method="post">
						<table>
							<tr>
								<td><label for="name">Name:<span class="form-required" title="This field is required.">*</span></label></td>
								<td><input type="text" id="name" name="name" maxlength="255" /></td>
							</tr>
							<tr>
								<td><label for="email">Email:<span class="form-required" title="This field is required.">*</span></label></td>
								<td><input type="text" id="email" name="email" maxlength="255" /></td>
							</tr>
							<tr>
								<td><label for="subject">Subject:</label></td>
								<td><select id="subject" name="subject">
										<option>Testimonial</option>
										<option>General</option>
									</select></td>
							</tr>
							<tr>
								<td><label for="message">Message:<span class="form-required" title="This field is required.">*</span></label></td>
								<td><textarea cols="30" rows="5" name="message" id="message"></textarea></td>
							</tr>
							<tr>
								<td colspan="2"><input type="checkbox" id="carboncopy" name="carboncopy" />
									<label for="carboncopy">Send a copy of this email to yourself?</label></td>
							</tr>
							<tr>
								<td></td>
								<td><input type="submit" value="Send Message" onclick="return LiveValidation.massValidate([ name, email, message]);" />
									<input type="button" id="resetbut" name="resetbut" value="Reset" onclick="resetForm();"  />
								</td>
							</tr>
							<tr>
								<td id="notice" colspan="2">Notice:  Please do not include any confidential or sensitive information in this form. This form sends information by non-encrypted e-mail which is not secure.</td>
							</tr>
						</table>
					</form>
					<br />
					<div id="update_div" style="display:none;"></div></td>
			</tr>
		</table>
		<div style="clear:both;"> </div>
	</div>
	<?php include "footer.php" ?>
</div>
<script type="text/javascript">
<!--
var name = new LiveValidation( 'name', { validMessage: "", wait: 1000, failureMessage: "Must enter your name."  } );
name.add( Validate.Presence );
var email = new LiveValidation( 'email', { validMessage: "", wait: 1000, failureMessage: "Must enter a valid email address."  }  );
email.add( Validate.Presence );
email.add( Validate.Email );
var message = new LiveValidation( 'message', { validMessage: "", wait: 1000, failureMessage: "Must enter a message what this correspondence is regarding."  }  );
message.add( Validate.Presence );

document.emailform.name.focus();
// -->
</script>
</body>
</html>
