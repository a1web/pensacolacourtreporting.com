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

<div id="content">
	<h1>About Wierzbicki &amp; Stephenson<br /><small>Court Reporting Service</small></h1>
	<p style="background: url(/assets/images/content-background-1.jpg) top left no-repeat; padding: 1em 2em 0 170px; height: 300px;">Wierzbicki &amp; Stephenson Court Reporting Service was established in downtown Pensacola in January of 1986 by Michael J. Wierzbicki.   Wierzbicki began his court reporting career in 1977 in Detroit, Michigan.  He is a Registered Professional Reporter and became Florida’s first Certified Manager of Court Reporting Services in 1987.  He also served as president of the Florida Court Reporters Association in 2001-2002.   Cynthia Stephenson Law joined Wierzbicki as a partner in 1991, is a Registered Professional Reporter and has achieved the designation of Florida Professional Reporter.</p>
	<br style="clear: both;" />
</div>

<?php include "footer.php" ?> 

</div>

</body>
</html>