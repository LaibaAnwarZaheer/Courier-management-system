
<?php
function sendSMS($number, $message, $flash = false){
    // SMS send logic
    // $result = ... actual sending code ...

    // Return full message instead of just OK
    return "SMS to $number: $message"; 
}
?>
