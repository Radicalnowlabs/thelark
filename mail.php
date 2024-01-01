<?php

    function triggermail($data){
//var_dump($data);
//echo $data["enquiry"];

    	//leads data 
    	//If we get data from Enquiry page 
    if($data['enquiry']=="enquiry"){
    	$name = $data['book_name_from'];
		$phone = $data['book_ph_from'];
		$email = $data['book_email_from'];
		$date_from = $data['book_date_from'];
		$date_to = $data['book_date_to'];
		$roomtype = $data['book_room_type'];

        $to = "enquiries.thelark@gmail.com";
        $subject = "Room enquiry from August";

        $message = "
                    <html>
                    <head>
                    <title>Reservation form enquiry</title>
                    </head>
                    <body>
                        <div>
                        	Name: ".$name."<br/>
                        	Phone Number".$phone."<br/>
                        	Email-Id:".$email."<br/>
                        	Date FROM: ".$date_from."<br/>
                        	Date TO: ".$date_to."<br/>
                        	Room Type: ".$roomtype."<br/>
                        </div>
                    </body>
                    </html>
                    ";
	}else{
	$to = "enquiries.thelark@gmail.com";
        $subject = "Contact request";
		$message = "
                    <html>
                    <head>
                    <title>Contact form enquiry</title>
                    </head>
                    <body>
                        <div>
                        	Name: ".$data['contact_name']."<br/>
                        	Phone Number: ".$data['phone_number']."<br/>
                        	Email-Id: ".$data['email']."<br/>
                        	Message: ".$data['message']."<br/>
                        	
                        </div>
                    </body>
                    </html>
                    ";
	}
//	echo $message;
        // Always set content-type when sending HTML email
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

        // More headers
        $headers .= 'From: <no-reply@thelark.com>' . "\r\n";
        $headers .= 'Cc: ashish.k@radicalnow.com' . "\r\n";
       if($name){
	    mail($to,$subject,$message,$headers);}
	else{}
    }
?> 
