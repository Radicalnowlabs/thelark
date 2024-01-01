<?php require_once("header.php");?>
<!-----------------header ends here ------------>
		<div id="slider">
			
			<!-- BEGIN .slider -->
			<div class="slider">
				<ul class="slides">
					
					<li>
						<img src="images/sliders/hotel1.JPG" alt="" />
						<div class="slider-caption-wrapper">
							<div class="slider-caption">
								<p class="colour-caption medium-caption">Cozy beds and excellent view</p>
								<div class="clearboth"></div>
								<p class="dark-caption large-caption">Mix business and pleasure<br/> at The Lark Hotel</p>
							</div>
						</div>
					</li>
					
				</ul>
			<!-- END .slider -->
			</div>
			
			
			
			
			<!-- BEGIN .home-reservation-box -->
			<!-- BEGIN .widget -->
				<div class="widgethomereservation">
					<!-- BEGIN .widget-reservation-box -->
					<div class="widget-reservation-box">
						<?php require_once("check-availablity-widget.php");?>	
												
					<!-- END .widget-reservation-box -->
					</div>
				<!-- END .widget -->
				</div>
			
		</div>

		<!-- BEGIN .content-wrapper -->
		<div class="content-wrapper clearfix">
			
			<!-- BEGIN .clearfix -->
			<div class="clearfix">
				
				
				<!-- BEGIN .one-third -->
				<div class="one-third clearfix">
					<h3 class="title-style1">The Lark Hotel<span class="title-block"></span></h3>
					<p style="text-align: justify">
The Lark Hotel is a world class living destination for corporate, business and leisure travellers.Situated between Bommasandra Industrial Area and Electronic City, Bangalore, The Lark has 24 fully furnished and spacious rooms that provide comfort and personalized services. Every room is equipped with modern amenities, providing bespoke accommodation for corporate clientele.
					</p>
				<!-- END .one-third -->	
				</div>
			 <!-- BEGIN .one-third -->
                                <div class="one-third clearfix">
                                        <h3 class="title-style1">Services & Amenities <span class="title-block"></span></h3>
					
                                        
                                        <ul class="list-style1">
                                                <li>24x7 Front Desk</li>
                                                <li>Room Services</li>
                                                <li>Bauquet hall</li>
                                                <li>Multicuisine Restaurant</li>
                                                <li>Doctor on call</li>
                                                <li>24x7 Internet access</li>
                                        </ul>

                                <!-- END .one-third -->
                                </div>
	
				<!-- BEGIN .one-third -->
				<div class="one-third last-col clearfix">
					<h3 class="title-style1">Location<span class="title-block"></span></h3>
					
					<div id="google-map" style="height: 225px;"></div>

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
						var contentStringContent = '<div class="gmap-content"><h2>The LarkHotel</h2><p></p></div>';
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

				<!--	<p><a href="contact.html" class="button1">Directions</a></p>-->
					
				<!-- END .one-third -->	
				</div>
				
			<!-- END .clearfix -->
			</div>
			
			<hr class="space1" />
		<!-- END .content-wrapper -->
		</div>
		
<!-- ----------------------------------BEGIN #footer ---------------------------->
		<?php require_once("footer.php");?>
