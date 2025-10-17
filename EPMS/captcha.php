<?php
if(session_id() == '' || !isset($_SESSION) || session_status() === PHP_SESSION_NONE) 
{
    session_start();
}
unset($_SESSION["vercode"]);
function GenerateString($length_of_string) {
      
    // String of all alphanumeric character
    $str_result = '23456789ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz';
  
    // Shuffle the $str_result and returns substring
    // of specified length
    return substr(str_shuffle($str_result), 0, $length_of_string);
}
$text = GenerateString(6);

// $text = rand(10000,99999); 
$_SESSION["vercode"] = $text; 
$height = 30; 
$width = 70;   
$image_p = imagecreate($width, $height); 
$black = imagecolorallocate($image_p, 210, 6, 6); 
$white = imagecolorallocate($image_p, 255, 255, 255); 
$font_size = 5;
imagestring($image_p, $font_size, 10, 6, $text, $white); 
imagejpeg($image_p, null, 80); 
?>