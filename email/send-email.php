<?php
// Sanitize user input
$name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8');
$company = htmlspecialchars($_POST['company'], ENT_QUOTES, 'UTF-8');
$industry = htmlspecialchars($_POST['industry'], ENT_QUOTES, 'UTF-8');
$service = htmlspecialchars($_POST['service'], ENT_QUOTES, 'UTF-8');
$entropySize = htmlspecialchars($_POST['entropySize'], ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($_POST['message'], ENT_QUOTES, 'UTF-8');

// Set the recipient email address and subject
$to = 'micky.multani@gmail.com';  // Your recipient email address
$subject = 'Enterprise Inquiry from HavocHive Website';

// Create the email headers
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= "From: HavocHive <social@havochive.com>" . "\r\n";

// Create the email body
$body = "
<html>
<body>
<h2>Enterprise Inquiry</h2>
<p><strong>Name:</strong> {$name}</p>
<p><strong>Email:</strong> {$email}</p>
<p><strong>Company:</strong> {$company}</p>
<p><strong>Industry:</strong> {$industry}</p>
<p><strong>Service of Interest:</strong> {$service}</p>
<p><strong>Entropy Size:</strong> {$entropySize}</p>
<p><strong>Message:</strong> {$message}</p>
</body>
</html>
";

// Send the email
if (mail($to, $subject, $body, $headers)) {
    echo json_encode(['success' => true, 'message' => 'Your inquiry has been sent successfully.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to send email.']);
}
?>
