<?php

// Mailer.php
class Mailer {

    // Send Approval Email
    public static function sendApprovalEmail($email) {
        $subject = "Membership Approved";
        $message = "Dear Member,\n\nYour membership application has been approved. You can now access your dashboard.\n\nThank you.";
        $headers = "From: no-reply@yourdomain.com";

        if (mail($email, $subject, $message, $headers)) {
            return true;
        } else {
            return false;
        }
    }

    // Send Rejection Email (optional, if you want to notify the member about rejection)
    public static function sendRejectionEmail($email) {
        $subject = "Membership Rejected";
        $message = "Dear Member,\n\nYour membership application has been rejected. Please contact support for more details.\n\nThank you.";
        $headers = "From: no-reply@yourdomain.com";

        if (mail($email, $subject, $message, $headers)) {
            return true;
        } else {
            return false;
        }
    }
}

?>
