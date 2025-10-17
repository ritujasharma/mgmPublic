<?
require_once("../shared/shared_files.php");
echo EXM_TIME_TBL_MODE;
if(EXM_TIME_TBL_MODE=="SrNo"  and PARAM_CONFIG_MODE=='MUHS')
{
    include("Hallticket1.php");
}
elseif(PARAM_CONFIG_MODE=='MGM')
{
    include("Hallticket2.php");
}
elseif(PARAM_CONFIG_MODE=='HBSU')
{
    include("HallticketHBSU.php");
}
elseif(PARAM_CONFIG_MODE=='KKSU')
{
    include("HallticketKKSU.php");
}
else
{
    include("HallticketHBSU.php");
}
?>