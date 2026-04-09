
<?php
require '../PHPMailer/class.phpmailer.php';

$SmtpServer="mail.mis.prangroup.com";
$SmtpPort=25; //default
$SmtpUser="automation@prangroup.com";
$SmtpPass="aaaaAAAA0000";

$mail = new PHPMailer;

// $mail->SMTPDebug = 3;
$mail->isSMTP();                               
$mail->Host = $SmtpServer;
$mail->SMTPAuth = false;                          
$mail->Username = $SmtpUser;                 
$mail->Password = $SmtpPass; 
$mail->CharSet = 'utf-8';                    
$mail->SMTPSecure = '';     
$mail->Port = 25;                                   
$mail->From = "automation@prangroup.com";
$mail->FromName = "PRISM-Automation";
$mail->addAddress("automation16@mis.prangroup.com", "");
$mail->isHTML(true);

$mail->Subject = "Subject Text";
$mail->Body = "<i>Mail body in HTMMail body in HTMLMail body in HTMLMail body in HTMLMail body in HTMLMail body in HTMLMail body in HTMLMail body in HTMLL</i>";
$mail->AltBody = "Mail body in HTMail body in HTMLMail body in HTMLMail body in HTMLMail body in HTMLMail body in HTMLMail body in HTMLMail body in HTMLMail body in HTMLMail body in HTMLML";

if(!$mail->send()) 
{
    echo "Mailer Error: " . $mail->ErrorInfo;
} 
else 
{
    echo "Message has been sent successfully";
}