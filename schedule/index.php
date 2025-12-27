<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php"
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title><?php echo $site_name; ?>- Wierzbicki &amp; Stephenson - Court Reporters</title>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<meta name="keywords" content="<?php echo $site_keywords; ?>" />
<meta name="description" content="<?php echo $site_keywords; ?>" />
<meta name="author" content="<?php echo $site_author; ?>" />
<link rel="shortcut icon" href="http://www.a1webconsulting.com/favicon.ico" type="image/x-icon" />
<link type="text/css" rel="Stylesheet" href="/assets/styles/<?php echo $site_key; ?>.css" />
<script type="text/javascript" src="/assets/scripts/prototype.js"></script>
</head>
<body>
<div id="wrapper">
	<?php include "header.php" ?>
	<?php include "nav-top.php" ?>
	<div id="content">
		<h1>Schedule a Court Reporter</h1>
		<form action="#">
			<input type="button" value="Schedule a Hearing (or Trial)" onclick="$('scheduledeposition_form_div').style.display='none';$('schedulehearing_form_div').style.display='block';return false;" />
			<input type="button" value="Schedule a Deposition"  onclick="$('schedulehearing_form_div').style.display='none';$('scheduledeposition_form_div').style.display='block';return false;" />
		</form>
		<p>If scheduling within the next 48 hours, please call <?php echo $site_phone; ?></p>
		<div style="height: 23em;">
			<div id="schedulehearing_form_div" style="display:none;">
				<form action="/sendform.php" method="post">
					<input type="hidden" name="subject" value="Schedule Hearing" />
					<fieldset>
					<legend>Schedule Hearing (or Trial) Form</legend>
					<table>
						<tr>
							<td><label>Date Requested:</label></td>
							<td><select name="Date_month">
									<option selected="selected">January</option>
									<option>February</option>
									<option>March</option>
									<option>April</option>
									<option>May</option>
									<option>June</option>
									<option>July</option>
									<option>August</option>
									<option>September</option>
									<option>October</option>
									<option>November</option>
									<option>December</option>
								</select>
								<select name="Date_day">
									<?php for ($i = 1 ; $i <= 31; $i++) { echo "<option>$i</option>"; } ?>
								</select>
								<select name="Date_year">
									<?php for ($i = date("Y") ; $i < date("Y")+5; $i++) { echo "<option>$i</option>"; } ?>
								</select>
							</td>
						</tr>
						<tr>
							<td><label>Start Time:<br /><small>All times should be listed as Central Standard Time</small></label></td>
							<td><input type="text" maxlength="10" name="Time" /></td>
						</tr>
						<tr>
							<td><label>Estimated Length:</label></td>
							<td><select name="Duration">
									<option>15 minutes</option>
									<option>30 minutes</option>
									<option>45 minutes</option>
									<option>1 hour</option>
									<option>2 hours</option>
									<option>3 hours</option>
									<option>4 hours</option>
									<option>Half Day</option>
									<option>All Day</option>
								</select></td>
						</tr>
						<tr>
							<td><label>Judge:</label></td>
							<td><input type="text" name="Judge" />
							</td>
						</tr>
						<tr>
							<td><label>County:</label></td>
							<td><input type="text" name="County" />
							</td>
						</tr>
						<tr>
							<td><label>Scheduling Attorney:</label></td>
							<td><input type="text" maxlength="100" name="Scheduling Attorney" />
							</tr>
						<tr>
							<td><label title="Your Name">Scheduled By:</label></td>
							<td><input type="text" maxlength="100" name="Name" />
							</tr>
						<tr>
							<td><label>Phone:</label></td>
							<td><input type="text" maxlength="100" name="Phone" />
							</tr>
						<tr>
							<td><label>Email:</label></td>
							<td><input type="text" maxlength="100" name="Email" />
							</tr>
						<tr>
							<td><label>Opposing Attorney(s):</label></td>
							<td><input type="text" name="Opposing Attorney" /></td>
						</tr>
						<tr>
							<td><label>Attachment:</label></td>
							<td><input type="file" name="Attachment" />
							</tr>
						<tr>
							<td></td>
							<td><input type="submit" value="Submit" />
								<input type="reset" />
							</td>
						</tr>
					</table>
					</fieldset>
				</form>
			</div>
			<div id="scheduledeposition_form_div" style="display:none;">
				<form action="/sendform.php" method="post" enctype="multipart/form-data">
					<input type="hidden" name="subject" value="Schedule Deposition" />
					<fieldset>
					<legend>Schedule Deposition Form</legend>
					<table>
						<tr>
							<td><label>Date Requested:</label></td>
							<td><select name="Date_month">
									<option selected="selected">January</option>
									<option>February</option>
									<option>March</option>
									<option>April</option>
									<option>May</option>
									<option>June</option>
									<option>July</option>
									<option>August</option>
									<option>September</option>
									<option>October</option>
									<option>November</option>
									<option>December</option>
								</select>
								<select name="Date_day">
									<?php for ($i = 1 ; $i <= 31; $i++) { echo "<option>$i</option>"; } ?>
								</select>
								<select name="Date_year">
									<?php for ($i = date("Y") ; $i < date("Y")+5; $i++) { echo "<option>$i</option>"; } ?>
								</select></td>
						</tr>
						<tr>
							<td><label>Start Time:<br /><small>All times should be listed as Central Standard Time</small></label></td>
							<td><input type="text" maxlength="10" name="Time" /></td>
						</tr>
						<tr>
							<td><label>Attorney Requesting:</label></td>
							<td><input type="text" maxlength="100" name="Attorney" />
							</tr>
						<tr>
							<td><label>Estimated Length:</label></td>
							<td><select name="Duration">
									<option>15 minutes</option>
									<option>30 minutes</option>
									<option>45 minutes</option>
									<option>1 hour</option>
									<option>2 hours</option>
									<option>3 hours</option>
									<option>4 hours</option>
									<option>Half Day</option>
									<option>All Day</option>
								</select></td>
						</tr>
						<tr>
							<td><label>Number Of Deponents:</label></td>
							<td><select name="number_of_deponents">
									<option>1</option>
									<option>2</option>
									<option>3</option>
									<option>4</option>
									<option>5 or more</option>
								</select></td>
						</tr>
						<tr>
							<td><label>Location:</label><br /><small id="location_note" style="visibility:hidden;">Space is limited in our Ft. Walton Beach office.<br />You will receive confirmation if this location is available.</small></td>
							<td><select name="Location" onchange="locationChanged(this.selectedIndex);">
									<option>WS Pensacola office</option>
									<option>WS FWB office</option>
									<option>Other</option>
							</select>
							<input type="text" maxlength="100" id="other_location" name="Other Location" style="visibility:hidden;" /></td>
						</tr>
						<tr>
							<td><label>Video Needed?</label></td>
							<td><input type="radio" id="video_needed" name="Video" value="Video Needed" /><label for="video_needed">Yes</label>
								<input type="radio" id="no_video" name="Video" value="No Video Needed" checked="checked" /><label for="no_video">No</label>
							</tr>
						<tr>
							<td><label title="Your Name">Scheduled By:</label></td>
							<td><input type="text" maxlength="100" name="Name" />
							</tr>
						<tr>
							<td><label>Phone:</label></td>
							<td><input type="text" maxlength="100" name="Phone" />
							</tr>
						<tr>
							<td><label>Email:</label></td>
							<td><input type="text" maxlength="100" name="Email" />
							</tr>
						<tr>
							<td><label>Attachment:</label></td>
							<td><input type="file" name="Attachment" />
							</tr>
						<tr>
							<td></td>
							<td><input type="submit" value="Submit" />
								<input type="reset" /></td>
						</tr>
						<tr><td colspan="2">You will receive a verbal confirmation.</td>
						</tr>
					</table>
					</fieldset>
					<script type="text/javascript">
					<!--
					function locationChanged(idx){
						(idx==2)?$('other_location').style.visibility='visible':$('other_location').style.visibility='hidden';
						(idx==1)?$('location_note').style.visibility='visible':$('location_note').style.visibility='hidden';
					}
					//-->
					</script>
				</form>
			</div>
		</div>
		<br style="clear: both;" />
	</div>
	<?php include "footer.php" ?>
</div>
</body>
</html>
