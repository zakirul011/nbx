<?php
if($_POST) {
    $data = $_POST['datastring'];

    $to = "mike@designnearme.com";
	//$to1 = "dawid@nextblockexpo.com";
	//$to2 = "igor@nextblockexpo.com";
    
    $name = $_POST["name"];
    $email = $_POST["email-address"];
    $phone = $_POST["phone"];
    $job_title = $_POST["job_title"];
    $company = $_POST["company"];
    $team_size = $_POST["team_size"];

    $main_reason = $_POST["main_reason"];
    $privacy_checkbox = $_POST["privacy_checkbox"];
    $newsletter_check = $_POST["newsletter_check"];

    // Use PHP To Detect An Ajax Request
    if(!isset($_SERVER['HTTP_X_REQUESTED_WITH']) AND strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
   
        // Exit script for the JSON data
        $output = json_encode(
        array(
            'type'=> 'error',
            'text' => 'Request must come from Ajax'
        ));
       
        die($output);
    }
   
    // Checking if the $_POST vars well provided, Exit if there is one missing
    if(!isset($name) || !isset($email) || !isset($company)) {
        
        $output = json_encode(array('type'=>'error', 'text' => '<span><i class="fa fa-times-circle"></i></span> Input fields are empty!'));
        die($output);

    }

    // Anti-spam field, if the field is not empty, submission will be not proceeded. Let the spammers think that they got their message sent with a Thanks ;-)
    /*if(!empty($_POST["userChecking"])) {
        $output = json_encode(array('type'=>'error', 'text' => '<i class="fa fa-check-circle"></i> Thanks for your submission'));
        die($output);
    }*/
   
    // PHP validation for the fields required
    if(empty($name)) {
        $output = json_encode(array('type'=>'error', 'text' => '<span><i class="fa fa-times-circle"></i></span>Error on 1st field :<br>Name too short or not specified.'));
        die($output);
    }
    
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $output = json_encode(array('type'=>'error', 'text' => '<span><i class="fa fa-check-circle"></i></span>Error on 2nd field :<br>Please enter a valid email address.'));
        
        die($output);
    }
    if(empty($company)) {
        $output = json_encode(array('type'=>'error', 'text' => '<span><i class="fa fa-times-circle"></i></span>Error on company field :<br>Please enter comapny name.'));
        die($output);
    }

    // To avoid too small message, you can change the value of the minimum characters required. Here it's <20
    if($privacy_checkbox != 'checkedd') {
        $output = json_encode(array('type'=>'error', 'text' => '<span><i class="fa fa-times-circle"></i></span>Please read and accept the terms and conditions.'));
        die($output);
    }

   if ($team_size != '0'){
    $team_size = "<tr>
                    <td width='100%' align='left' style='padding-bottom:20px;'>
                        <div>
                            <h3>Team Size</h3>
                            <p>".$team_size."</p>
                        </div>
                    </td>
                </tr>";

   }else{
    $team_size ='';
   }

   if ($newsletter_check == 'Yes'){
    $newsletter_check = "<tr>
                    <td width='100%' align='left' style='padding-bottom:20px;'>
                        <div>
                            <h3>Do you want to sign up for the NBX Newsletter?</h3>
                            <p>".$newsletter_check."</p>
                        </div>
                    </td>
                </tr>";

   }else{
    $newsletter_check ='';
   }

   if ($main_reason != '0'){
    $main_reason = "<tr>
                    <td width='100%' align='left' style='padding-bottom:20px;'>
                        <div>
                            <h3>Main reason to exhibit</h3>
                            <p>".str_replace('_', ' ', $main_reason)."</p>
                        </div>
                    </td>
                </tr>";

   }else{
    $main_reason ='';
   }
  
   
    // Proceed with PHP email
    $headers = 'MIME-Version: 1.0' . "\r\n";
    $headers .= 'Content-type:text/html;charset=UTF-8' . "\r\n";
    $headers .= 'From: Next Block Expo <support@nextblockexpo.com>' . "\r\n"; // As an example, the 'From' address should be set to something like 'noreply@yourdomain.com' in order to be based on the same domain as the form.
    $headers .= 'Reply-To: '.$_POST["email-address"]."\r\n";
    
    'X-Mailer: PHP/' . phpversion();
    
    // Body of the Email received in your Inbox
    $emailcontent = "
    <head>
        <meta name='viewport' content='width=device-width, initial-scale=1, maximum-scale=1'>
    </head>
    <body style='font-family:Verdana;background:#f2f2f2;color:#606060;'>

        <style>
            h3 {
                font-weight: normal;
                color: #999999;
                margin-bottom: 0;
                font-size: 14px;
            }
            a , h2 {
                color: #6534ff;
            }
            p {
                margin-top: 5px;
                line-height:1.5;
                font-size: 14px;
            }
        </style>

        <table cellpadding='0' width='100%' cellspacing='0' border='0'>
            <tr>
                <td>
                    <table cellpadding='0' cellspacing='0' border='0' align='center' width='100%' style='border-collapse:collapse;'>
                        <tr>
                            <td>

                                <div>
                                    <table cellpadding='0' cellspacing='0' border='0' align='center'  style='width: 100%;max-width:600px;background:#FFFFFF;margin:0 auto;border-radius:5px;padding:50px 30px'>
                                        <tr>
                                            <td width='100%' colspan='3' align='left' style='padding-bottom:0;'>
                                                <div>
                                                    <h2>New message</h2>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width='100%' align='left' style='padding-bottom:30px;'>
                                                <div>
                                                    <p>Hello, you've just received a new message via Become NBX Partner form on your website.</p>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width='100%' align='left' style='padding-bottom:20px;'>
                                                <div>
                                                    <h3>Name & Surname</h3>
                                                    <p>$name</p>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width='100%' align='left' style='padding-bottom:20px;'>
                                                <div>
                                                    <h3>Email Address</h3>
                                                    <p>$email</p>
                                                </div>
                                            </td>
                                        </tr>
                                         <tr>
                                            <td width='100%' align='left' style='padding-bottom:20px;'>
                                                <div>
                                                    <h3>Phone Number</h3>
                                                    <p>$phone</p>
                                                </div>
                                            </td>
                                        </tr>
                                         <tr>
                                            <td width='100%' align='left' style='padding-bottom:20px;'>
                                                <div>
                                                    <h3>Job Title</h3>
                                                    <p>$job_title</p>
                                                </div>
                                            </td>
                                        </tr>
                                         <tr>
                                            <td width='100%' align='left' style='padding-bottom:20px;'>
                                                <div>
                                                    <h3>Company</h3>
                                                    <p>$company</p>
                                                </div>
                                            </td>
                                        </tr>
                                        $team_size

                                       $main_reason
                                       $newsletter_check
                                        
                                    </table>
                                </div>

                                <div style='margin-top:30px;text-align:center;color:#b3b3b3'>
                                    <p style='font-size:12px;'>2022 Next Block Expo. All rights reserved.</p>
                                </div>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </body>";
    $subject = "Partner Registration From Website";

    $Mailsending = mail($to, $subject, $emailcontent, $headers);
	//$Mailsending = mail($to1, $subject, $emailcontent, $headers);
	//$Mailsending = mail($to2, $subject, $emailcontent, $headers);
   
    if(!$Mailsending) {

        
        //If mail couldn't be sent output error. Check your PHP email configuration (if it ever happens)
        $output = json_encode(array('type'=>'error', 'text' => '<span><i class="fa fa-times-circle"></i></span>Oops! Looks like something went wrong<br>Please check your PHP mail configuration.'));
        die($output);
        
    } else {
        $output = json_encode(array('type'=>'message', 'text' => '<span><i class="fa fa-check-circle"></i></span><strong>Thank you for submitting your interest in becoming Next Block Expo 2022 partner! You will receive an email with sponsorship & exhibition details shortly  - let’s connect and discuss a further opportunity.'));
        die($output);
    }
}
?>