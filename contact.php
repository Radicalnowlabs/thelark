<?php require_once("header.php");?>

<!--header ends here  -->
<div class="container">
    
    
		<div id="page-header" style="background:url(images/sliders/hotel.JPG) no-repeat top center;">
			<h2>Contact Us</h2>
		</div>

		<!-- BEGIN .content-wrapper -->
		<div class="content-wrapper clearfix">
			
			<!-- BEGIN .main-content -->
			<div class="main-content left-main-content page-content">
				
				<div id="google-map" style="height: 275px;"></div>

				<script type="text/javascript">

					var latlng = new google.maps.LatLng(12.82134,77.6878347);
					var myOptions = {
						zoom: 14,
						center: latlng,
						scrollwheel: true,
						scaleControl: false,
						disableDefaultUI: false,
						mapTypeId: google.maps.MapTypeId.ROADMAP
					};

					mapContent = new google.maps.Map(document.getElementById("google-map"),myOptions);
					var contentStringContent = '<div class="gmap-content"><h2>Lark Hotel</h2><p></p></div>';
					var infowindowContent = new google.maps.InfoWindow({
						content: contentStringContent
					});

					var markerContent = new google.maps.Marker({
						position: latlng, 
						map: mapContent
					});

					google.maps.event.addListener(markerContent, 'click', function() {
						infowindowContent.open(mapContent,markerContent);
					});

				</script>
				
				<h3 class="title-style1">Directions<span class="title-block"></span></h3>
				
				<p><strong>From Airport:</strong><ol><li>Get on Bangalore - Hyderabad Hwy/NH 7 from Kempegowda International Airport Rd.</li>
				<li>Continue on Bangalore - Hyderabad Hwy/NH 7. Drive from Outer Ring Rd/National Highway 4 to East of NGEF Layout, </li>
				<li>Take 100 Feet Rd.</li>
				</ol></p>
				
				<p><strong>From Railway station:</strong>
				  <ol>
				  <li>Get on NICE Bangalore Mysore Expressway from Tank Bund Rd and Mysore Rd.</li>
				  <li>Follow NICE Bangalore Mysore Expressway and NICE Ring Rd to Service Rd in Konappana Agrahara. Exit from NICE Ring Rd.</li>
				  <li>Take NH 7 to your destination in RS Gardens, Bommasandra</li>
				  </ol>
				</p>
				
				
				
				<hr class="space4" />
				
				<h3 class="title-style1">Email Us<span class="title-block"></span></h3>
				
				<hr class="space1" />
				
				<form action="thanks.php" id="commentform" method="post">
					<input type="hidden" name="contact" value="contact" />
					<div class="field-row">
						<label for="contact_name">Name <span>*</span></label>
						<input type="text" name="contact_name" id="contact_name" class="text_input" value="" required/>
					</div>

					<div class="field-row">
						<label for="email">Email <span>*</span></label>
						<input type="text" name="email" id="email" class="text_input" value=""  required/>		
					</div>

					<div class="field-row">
						<label for="site_url">Mobile<span>*</span></label>
						<input type="text" name="phone_number" id="site_url" class="text_input" value="" />		
					</div>

					<div class="field-row">
						<label for="message_text">Comment <span>*</span></label><br/>
						<textarea name="message" id="message_text" class="text_input" cols="40" rows="1" value=""></textarea>
					</div>

					<input class="button2" type="submit" value="Submit Comment" id="submit" name="submit" style="margin-bottom:20px">

				</form>
				
			<!-- END .main-content -->	
			</div>
				
			<!-- BEGIN .sidebar -->
			<div class="sidebar right-sidebar">
					
				<!-- BEGIN .widget -->
				<div class="widget" style="padding:0 20px 20px">
					
					<h4 class="title-style3">Reservations<span class="title-block"></span></h4>
						
					<!-- BEGIN .widget-reservation-box -->
					<div class="widget-reservation-box" style="background:#000">
							
							<?php require_once("check-availablity-widget.php");?>						
					<!-- END .widget-reservation-box -->
					</div>
					
				<!-- END .widget -->
				</div>
					
				<!-- BEGIN .widget -->
				<div class="widget">
					
					<h4 class="title-style3">Contact Details<span class="title-block"></span></h4>
						
					<ul class="contact_details_list">
						<li class="phone_list"><strong>Phone:</strong> <a href="tel:08042047433">+91-08042047433</a><br/><a href="tel:08042047434">+91-08042047434</a></li>
						<li class="phone_icon"><strong>Mobile:</strong><a href="tel:09900045939">+91-9900045939</a><br/><a href="tel:09900045839">+91-9900045839</a></li>
						<li class="email_list"><strong>Email:</strong> enquiries.thelark@gmail.com</li>
						<li class="address_list"><strong>Address:</strong> <br/>
							The Lark<br />
							#19, Vidya Nagar, 5th Cross<br />
							Bommasandra,<br />
							Bangalore-99<br />
							Ph-080-42047433/34
						</li>
					</ul>
					
				<!-- END .widget -->
				</div>
					
			<!-- END .sidebar -->	
			</div>
				
		<!-- END .content-wrapper -->
		</div>

</div>
<!-- ----------------------------------BEGIN #footer ---------------------------->
<?php require_once("footer.php");?>
