<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php"
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title><?php echo $site_name; ?> - Wierzbicki &amp; Stephenson - Court Reporters</title>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta name="keywords" content="<?php echo $site_keywords; ?>" />
	<meta name="description" content="<?php echo $site_keywords; ?>" />
	<meta name="author" content="<?php echo $site_author; ?>" />
	<link rel="shortcut icon" href="http://www.a1webconsulting.com/favicon.ico" type="image/x-icon" />
	<link type="text/css" rel="Stylesheet" href="/assets/styles/<?php echo $site_key; ?>.css" />
</head>
<body>
	<div id="wrapper">
	
<?php include "header.php" ?> 

<?php include "nav-top.php" ?> 

<div id="banner">
	<img src="/assets/images/banner-1.jpg" alt="Pensacola's Premiere Court Reporting Service" />
</div>

<div id="content">
	<h1>Welcome to Wierzbicki &amp; Stephenson<br /><small>Court Reporting Service</small></h1>
	<p style="background: url(/assets/images/content-background-2.jpg) top left no-repeat; padding: 1em 2em 0 170px; height: 300px;">At Wierzbicki &amp; Stephenson, each of our eleven Registered Professional Court Reporters on staff  are certified even though the state of Florida does not require certification.  With our company, you are getting a quality service performed by professionals who really know what they are doing.  Our performance  goals are  accuracy and timeliness. With over 22 years in the court reporting business, we have the experience and skills necessary to get the job done well.</p>
	<br style="clear: both;" />
</div>

<?php include "footer.php" ?> 

</div>

</body>
</html>