<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$uniq_id=$_SESSION['uniq_id'];
$stage=$_REQUEST['stage'];
$ArrOfStuRgNo=$_SESSION['ArrOfStuRgNo'];


$ArrOfStuAcadEmId=$_SESSION['ArrOfStuAcadEmId'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d');
$AfId=base64_decode($_REQUEST['A']);


$SnName=GetSnName($SnNo);
$ExmName=GetExmName($ExmId);
$ExmSrNo=GetExmSrNo($ExmId);
$EmName=GetEmName($EmId);
$ShId=GetShId($SnNo,$ExmId,$EmId);

//To Calculate Exam Form Fees...


//To Check If Student Have Already Filled Exam Form Or Not...
// $SqlExmForm="select EfId, EfPayStat, EfPrefCent from ExamForms where SnNo='$SnNo' and ExmId='$ExmId' and EfShId='$ShId' and EfEmId='$EmId' and EfCgId='$CgId' and EfRgId='$RgNo' and AfId='$AfId' limit 1";
// $ResExmForm=fexecute($SqlExmForm);
// $GetExmForm=farray_fetch($ResExmForm);
// extract($GetExmForm);
// $ChkExamForm=$EfId;
// $PayStat=$EfPayStat;

// if(SESSION_CALENDAR=="True" and $ChkExamForm=="")
// {
// 	DataEntryStat($ExmId, $EmId, "2", $CurrentDate, $ExtraParam, "0", "Exam Form Filling Date Is Closed...!");
// }
?>
<html>
<head>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<meta http-equiv="Content-type" content="text/html;charset=UTF-8">
</head>
<body>
  
        <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
        <div class="container">
<div class="row">
  <div class="menu">
    <ul class="collapse navbar-collapse nav navbar-nav navbar-left" >
      <? 
    $sql_tab="select * from Tab_menu where module='$sturoleid' ";
    $res_tab=fexecute($sql_tab);
	while($row=farray_fetch($res_tab))
    {
        $tab_id=$row['tab_id'];
        $tab_name=$row['tab_name'];
        $tab_icon=$row['tab_icon'];
        $tab_pages=$row['pages'];
        $url=$row['url'];
		    $new_url[]=$row['url'];
	  if($m_mode=='add')
        {   ?>
			
			<li id="<?echo $tab_id?>" <?if($stage==$tab_id){?>class="active"<?}?>><a href="<?echo $url .'&mode='.$m_mode.'';?>"><?echo $tab_name?></a></li>
		<?}
    	else
    	{  ?>
    	 	
    	 	<!--<li id="<?echo $tab_id?>" <?if($stage==$tab_id){?>class="active"<?}?>><a href="<?echo $url.'&mode='.$m_mode.'&uniq_id='. $uniq_id.'';?>"><?echo $tab_name?></a></li>-->
			<li class="tabs-title text-center" id="<?echo $tab_id?>"><a href="<?echo $url;?>&A=<? echo base64_encode($AfId);?>" aria-selected=""><i class="<? echo $tab_icon; ?>" style="color: grey;"></i>
			<p> <? echo $tab_name?></p>
			</a>
			</li>
		<?}
	}?>
	</ul>
	</div>
	 <br>
  
<!-- personal Detail -->
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="page-content inset" style="min-height:auto !important; padding:0px 20px 0px 20px !important;">
  <form name="FormTabMenu" id="FormTabMenu" method="post" enctype="multipart/form-data" autocomplete="off">

<div id="tabs-1" class="tabContent" >
	<div class="col-md-12 fd">
		<?
        if($stage=='tabs1')
        {
			$pers_details=get_val("select pages from Tab_menu where url='$new_url[0]' and module='$sturoleid' ","pages");
			include($pers_details);// pers_details.php
        }
		?>
    </div>
</div>
<div id="tabs-2" class="tabContent">
	<div class="col-md-12 fd ">
		<?if($stage=='tabs2')
		{
			$auth_details=get_val("select pages from Tab_menu where url='$new_url[1]' and module='$sturoleid' ","pages");
			include($auth_details);//auth_details.php
		}
		?>
	</div>
</div>
<div id="tabs-3" class="tabContent">
	<div class="col-md-12 fd ">
		<?if($stage=='tabs3')
		{
			/* $doc_details=get_val("select pages from Tab_menu where url='$new_url[2]' and module='$role' ","pages");
			include($doc_details); *///doc_details.php
			$doc_details=get_val("select pages from Tab_menu where url='$new_url[1]' and module='$sturoleid' ","pages");
			include($doc_details);//doc_details.php
		}
		?>
	</div>
</div>
     
</form>
</div>
<?
    require("TabStudThesisFetchData.php");
    
?>
</div>

        <div id="DivResponse"></div>
		<div id="status"></div>

</body>
</body>
</html>