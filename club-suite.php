<?php require_once("header.php");?>
<!-----------------------------header ends -------------------->
		<div id="page-header" style="background:url(images/accomodation/header.jpg) no-repeat top center;">
			<h2>Club Suite</h2>
		</div>

		<!-- BEGIN .content-wrapper -->
		<div class="content-wrapper clearfix">
			
			<!-- BEGIN .main-content -->
			<div class="main-content left-main-content">
				
				<!-- BEGIN .slider -->
				<div class="slider accommodation-slider">
					<ul class="slides">

						<li>
							<img src="images/accomodation/room3.JPG" alt="" />
						</li>

<!--						<li>
							<img src="images/accomodation/room2.JPG" alt="" />
						</li>

						<li>
							<img src="images/accomodation/room1.JPG" alt="" />
						</li>
-->
					</ul>
				<!-- END .slider -->
				</div>
				
				<div class="page-content">	
					<h3 class="title-style1">Room Description<span class="title-block"></span></h3>
					<p>
					The Deluxe Suite is tastefully decorated to capture the spirit of luxurious living and delightful entertainment. Experience an environment designed to entertain your every sense, highlighted by striking views, eye-catching artworks, richly textured fabrics, superior fixtures and exceptional amenities.The Deluxe Suite is a 500 sq feet suite that features elegant wooden furnishings, a bedroom with one King size bed and a separate living area. A walk- in closet, a plush granite bathroom, an electronic safe and an LCD TV add to the aura of unmatched luxury.  
					</p>
				</div>
				
				<hr class="space1" />
				
				<div id="tabs">
					<ul class="nav clearfix">
						<li><a href="#tabs-tab-title-1">Room Overview</a></li>
						<li><a href="#tabs-tab-title-2">Room Tariff</a></li>
					</ul>
					
					<div id="tabs-tab-title-1" class="page-content">
						
						<table>
							<tbody>
								<tr>
									<td data-title="Column 1"><strong>Bed:</strong> One king size bed </td>
									<td data-title="Column 1"><strong>Free Internet:</strong> Yes</td>
								</tr>
								<tr>
									<td data-title="Column 2"><strong>Occupancy:</strong> 2 Persons</td>
									<td data-title="Column 2"><strong>Breakfast Included:</strong> Yes (Continental)</td>
								</tr>
								<tr>
									<td data-title="Column 3"><strong>Size:</strong> 500 sqf</td>
									<td data-title="Column 4"><strong>View:</strong> City</td>
								</tr>
								<tr>
									<td data-title="Column 5"><strong>Ensuite Bathroom:</strong> Yes</td>
									<td data-title="Column 5"><strong>Room Service:</strong> Yes</td>
								</tr>
							</tbody>
						</table>	
						
					</div>
					
                                            <div id="tabs-tab-title-2" class="page-content"><p>
                                                <ul><li>INR 3000/- Per Night(* Excl. of all taxes)        </li></ul>
                                        </p></div>
					<div id="tabs-tab-title-3" class="page-content"><p></p></div>
				</div>
				
			<!-- END .main-content -->	
			</div>
				
			<!-- BEGIN .sidebar -->
			<div class="sidebar right-sidebar">
					
				<!-- BEGIN .widget -->
				<div class="widget">
					
					<h4 class="title-style3">Reserve This Room<span class="title-block"></span></h4>
						
					<!-- BEGIN .widget-reservation-box -->
					<div class="widget-reservation-box" style="background:#000">
							<div class="room-price-widget">
								<p class="from">Room Tariff</p>
								<h3 class="price">INR 3,000</h3>
								<p class="price-detail">Per Night</p> 
							</div>
							
						<?php require_once("check-availablity-widget.php");?>						
					<!-- END .widget-reservation-box -->
					</div>
					
				<!-- END .widget -->
				</div>
					
				<!-- BEGIN .widget -->
				<div class="widget">
					
					<h4 class="title-style3">Direct Reservations<span class="title-block"></span></h4>
						<?php include_once 'direct-reservation-widget.php';?>
				<!-- END .widget -->
				</div>
					
			<!-- END .sidebar -->	
			</div>
				
		<!-- END .content-wrapper -->
		</div>
		
<!-- ----------------------------------BEGIN #footer ---------------------------->
<?php require_once("footer.php");?>		
