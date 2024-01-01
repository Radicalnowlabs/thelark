<?php require_once("header.php") ;?>
<!-----------------------------header ends -------------------->
		<div id="page-header" style="background:url(images/accomodation/header.jpg) no-repeat top center;">
			<h2>Executive Room</h2>
		</div>

		<!-- BEGIN .content-wrapper -->
		<div class="content-wrapper clearfix">
			
			<!-- BEGIN .main-content -->
			<div class="main-content left-main-content">
				
				<!-- BEGIN .slider -->
				<div class="slider accommodation-slider">
					<ul class="slides">

						<li>
							<img src="images/accomodation/room1.JPG" alt="" />
						</li>

						<li>
							<img src="images/accomodation/room2.JPG" alt="" />
						</li>

						<li>
							<img src="images/accomodation/room3.JPG" alt="" />
						</li>

					</ul>
				<!-- END .slider -->
				</div>
				
				<div class="page-content">	
					<h3 class="title-style1">Room Description<span class="title-block"></span></h3>
					<p>
					The Executive Rooms have impressive  views and every conceivable modern comfort. The interiors in their simplicity, style and keen attention to detail, showcase all that is finest in Indian craftsmanship and contemporary design.These rooms feature one King Size bed or two Single beds, electronic safe, mini bar and an LCD television. Rooms facing the central atrium are also available.Approxmately 280 square feet.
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
									<td data-title="Column 1"><strong>Bed:</strong> One king size bed / Two single beds</td>
									<td data-title="Column 1"><strong>Free Internet:</strong> Yes</td>
								</tr>
								<tr>
									<td data-title="Column 2"><strong>Occupancy:</strong> 2 Persons</td>
									<td data-title="Column 2"><strong>Breakfast Included:</strong> Yes (Continental)</td>
								</tr>
								<tr>
									<td data-title="Column 3"><strong>Size:</strong> 280 sqf</td>
									<td data-title="Column 3"><strong>Gym Access:</strong> 24/7</td>
								</tr>
								<tr>
									<td data-title="Column 4"><strong>View:</strong> City</td>
									<td data-title="Column 4"><strong>Free Airport Pickup:</strong> Yes</td>
								</tr>
								<tr>
									<td data-title="Column 5"><strong>Ensuite Bathroom:</strong> Yes</td>
									<td data-title="Column 5"><strong>Room Service:</strong> Yes</td>
								</tr>
							</tbody>
						</table>	
						
					</div>
					
					<div id="tabs-tab-title-2" class="page-content"><p>INR 8,000/-</p></div>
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
							
						<form class="booking-form" name="bookroom" action="#" method="post">
							
							<div class="room-price-widget">
								<p class="from">Room Tariff</p>
								<h3 class="price">INR 8,000</h3>
								<p class="price-detail">Per Night</p> 
							</div>
							
							<input type="text" id="datefrom" name="book_date_from" value="Check In" class="datepicker">
							<input type="text" id="dateto" name="book_date_to" value="Check Out" class="datepicker">
							
							<div class="select-wrapper">
								<select id="adults" name="book_room_adults">
									<option value="none">Adults</option>
									<option value="0">0</option>
									<option value="1">1</option>
									<option value="2">2</option>
									<option value="3">3</option>
									<option value="4">4</option>
									<option value="5">5</option>
								</select>
							</div>
							
							<div class="select-wrapper">
								<select id="children" class="styled" name="book_room_children">
									<option value="none">Children</option>
									<option value="0">0</option>
									<option value="1">1</option>
									<option value="2">2</option>
									<option value="3">3</option>
									<option value="4">4</option>
									<option value="5">5</option>
								</select>
							</div>

							<input class="bookbutton" type="submit" value="Check Availability" />

						</form>
						
					<!-- END .widget-reservation-box -->
					</div>
					
				<!-- END .widget -->
				</div>
					
				<!-- BEGIN .widget -->
				<div class="widget">
					
					<h4 class="title-style3">Direct Reservations<span class="title-block"></span></h4>
						
					<ul class="contact_details_list">
						<li class="phone_list"><strong>Phone:</strong> +91 - 9036014223</li>
						<li class="fax_list"><strong>Fax:</strong> +80 XXXXXXXX</li>
						<li class="email_list"><strong>Email:</strong> info@thelarkhotel.com</li>
					</ul>
	

				<!-- END .widget -->
				</div>
					
			<!-- END .sidebar -->	
			</div>
				
		<!-- END .content-wrapper -->
		</div>
		
		
<!-- ----------------------------------BEGIN #footer ---------------------------->
<?php require_once("footer.php") ;?>