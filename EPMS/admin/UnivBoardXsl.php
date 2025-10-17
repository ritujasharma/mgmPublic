<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=UnivBoardMaster.xls");  
header("Pragma: no-cache");  
header("Expires: 0");
?>
<table border="1" style="border-collapse: collapse;">
<tr>
    <th width="4%" style="text-align:center">Sr No.</th>
    <th>Type</th>
    <th style="text-align: center;">Code</th>
    <th align="left"><?if($UnivBoardType==2){echo "Board";}else{echo "University";}?> Name</th>
    <th align="left"> Category</th>
    <th>Country</th>
    <th>State</th>
    <th>District</th>
</tr>
<?
$Condition="";
if($sel_cntry!='')
{
     $Condition=$Condition." and UnivBoardCountry='$sel_cntry'";
    if($sel_state!='')
    {
         $Condition=$Condition." and UnivBoardState='$sel_state'";
        if($sel_district!='')
        {
             $Condition=$Condition." and UnivBoardDist='$sel_district'";
        }
    }
}
    $count=0;
    $SqlFetch="select * from UnivBoardMaster where UnivBoardType='$UnivBoardType' and UnivBoardStat='1' $Condition";
    $ResFetch=fexecute($SqlFetch);
    while($GetFetch=farray_fetch($ResFetch))
    {
        extract($GetFetch);
        $GetUnivBoard=get_val("select CdDesc from codes where CdId='$UnivBoardType' and CdType='UnivBoard' limit 1","CdDesc");
        $GetCate=get_val("select CdDesc from codes where CdId='$UnivBoardCate' and CdType='UBCate' limit 1","CdDesc");
        $GetCntry=get_val("select CountryName from CtCountryMaster where CountryId='$UnivBoardCountry'","CountryName");
        $GetState=get_val("select StateName from CtState where StateId='$UnivBoardState'","StateName");
        $GetDis=get_val("select DsName from Districts where CfDsId='$UnivBoardDist'","DsName");
?>
        <tr>
                <td style="text-align: center;"><?echo ++$count;?></td>
                <td><?echo $GetUnivBoard;?></td>
                <td align="center"><?echo $UnivBoardCode;?></td>
                <td><?echo $UnivBoardName;?></td>
                <td align="left"><?echo $GetCate;?></td>
                <td align="center"><?echo $GetCntry;?></td>
                <td align="center"><?echo $GetState;?></td>
                <td align="center"><?echo $GetDis;?></td>
        </tr>
<?
    }

?>
</table>