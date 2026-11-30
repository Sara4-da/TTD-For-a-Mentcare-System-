<?php


//red
//function isValid($email){
  //  return false;
//}


//green
//function isValid($email){
  //  return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
//}


//refactory 
function isValid($email){
    $result = filter_var($email, FILTER_VALIDATE_EMAIL);
    return $result !== false ;
}
?>