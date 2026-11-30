
<?php
require_once 'email.php';
 function test ($destination, $expected, $actual){
    if ($expected === $actual){
        echo "Test passed for $destination\n";
    } else {
        echo "Test failed for $destination\n";
    }
 }
 test("Valid email address", true, isValid("sara@gmail.com"));
 test("Invalid email address", false, isValid("sara@gmail"));
 test("Empty email address", false, isValid(""));
 test("Email address with spaces", false, isValid("sara @gmail.com"));
