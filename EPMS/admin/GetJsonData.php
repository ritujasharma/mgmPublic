<?
$PayLoad=$_POST['PayLoad'];
$DecodePayLoad=json_decode($PayLoad, true);
$DecodePayLoad=json_decode($DecodePayLoad, true);
$Master=$DecodePayLoad['Master'];
?>