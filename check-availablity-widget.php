<form class="booking-form" name="bookroom" action="thanks.php" method="post">
							<input type="hidden" name="enquiry" value="enquiry" >
							<input type="text" id="name" name="book_name_from" placeholder="Name" class="ipbox" required>
							<input type="text" id="phone" name="book_ph_from" placeholder="Phone Number" class="ipbox">
							<input type="text" id="email" name="book_email_from" placeholder="Email-Id" class="ipbox" required>

							<input type="text" id="datefrom" name="book_date_from" placeholder="Check In" class="datepicker" required>
							<input type="text" id="dateto" name="book_date_to" placeholder="Check Out" class="datepicker">

							<div class="select-wrapper">
								<select id="roomtype" name="book_room_type" placeholder="Room Type">
									<option value="" disabled selected>Select Room Type</option>
									<option value="Executive Suite">Executive Suite</option>
									<option value="Business Suite">Business Suite</option>
									<option value="Club Suite">Club Suite</option>
								</select>
							</div>
							
							<input class="bookbutton" type="submit" value="Send Enquiry" />

						</form>
