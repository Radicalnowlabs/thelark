<?php 
	require_once 'header.php'; 
	require_once 'mail.php'; 	
?>
<?php 
	//get the lead data and trigger the mail here 
	//var_dump($_POST);
	triggermail($_POST);
?>
			<div class="slider">
				<ul class="slides">
					
					<li>
						<img src="images/sliders/hotel5.JPG" alt="" />
						<div class="slider-caption-wrapper">
							<div class="slider-caption">
								<p class="colour-caption medium-caption">Thanks for your enquiry </p>
								<div class="clearboth"></div>
								<p class="dark-caption large-caption">We will get back to you soon.<br/>
								  <a href="/" style="color:#ffffff;font-size:20px">Go to HOME page</a>
								</p>
							</div>
						</div>
					</li>
					
					
					
					
					
				</ul>
			<!-- END .slider -->
			</div>
<?php require_once 'footer.php';?>
