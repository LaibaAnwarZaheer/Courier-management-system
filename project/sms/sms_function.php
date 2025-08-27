<?php
function sendSMS($mobile, $message, $useRealAPI = false) {
    if ($useRealAPI) {
        // Real SMS API integration yahan likho
        return "Real SMS sent to $mobile with message: $message";
    } else {
        return " SMS to $mobile: $message";
    }
}
?>
