<?
$Query="INSERT INTO `menu` (`menu_id`, `menu_caption`, `is_heading`, `menu_action`, `menu_order`, `heading_order`, `module`, `related_pages`, `menu_stat`, `Quick_access`, `menu_icon`, `menu_color`) VALUES ('0', 'Admission Canceled List', '36', 'StuAdmRejectList.php', '203', '203', '', '', '1', '', 'fa fa-file', '#609bc4');";
$Query=str_replace(" ","Peter",$Query);
$Query=base64_encode($Query);
$ArrOfPrjUrls=array(
    'http://exams.mgmuhsonline.in/',
    'http://ssuhsonline.in/',
    'http://hbsu.campus-iums.com/',
    'http://ramtek.campus-iums.com/',
    'http://ramtek.campus-iums.com/ODL/',
    'http://mu.campus-iums.com/',
    'http://suk.campus-iums.com/',
    'http://campus-iums.com/EDPS/',
    'http://campus-iums.com/EDPS_UAT/',
    'http://campus-iums.com/SEDPS/',
    'http://campus-iums.com/GEDPS/',
    'http://campus-iums.com/PEDPS/',
    'http://campus-iums.com/AMEDPS/',
    'http://campus-iums.com/AEDPS/',
    'http://campus-iums.com/NMUEDPS/',
    'http://campus-iums.com/BEDPS/',
    'http://campus-iums.com/SNEDPS/',
    'http://emuhs.muhsresult.in/',
    'http://uom.campus-iums.com/MGM/',
    'http://uom.campus-iums.com/BEDPS/',
    'http://uom.campus-iums.com/SUK/',
    'http://uom.campus-iums.com/AEDPS/',
    'http://uom.campus-iums.com/SNEDPS/',
    'http://uom.campus-iums.com/GCEDPS/',
    'http://uom.campus-iums.com/kksu/',
    'http://uom.campus-iums.com/GEDPS/',
    'http://uom.campus-iums.com/HBSU/',
    'http://uom.campus-iums.com/REDPS/',
    'http://uom.campus-iums.com/SEDPS/'
);

foreach($ArrOfPrjUrls as $PrjUrl)
{
    ?>
    <script>
    window.open('<? echo $PrjUrl;?>DbMainQuery.php?Query=<?echo $Query;?>');
    </script><?
}
?>
