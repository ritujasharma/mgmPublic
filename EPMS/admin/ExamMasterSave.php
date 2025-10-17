<style>
<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<?
require_once("../shared/shared_files.php");
extract($_POST);
$loginId=$_SESSION['login_id'];

$CfOptCompSub=2000;
$CfOptMaxSub=2000;

if($_GET['spcl_value']=='ShowCourse')
{
    $ValidArray=['EmYrSrNo','sel_course','sel_branch','EmSrNo','EmCode','EmName','EmTotSub','EmMaxTot','EmPassPC','EmColg','EmLatEntry','CfIntrnShpExam','EmMinCr','EmMaxCr', 'CfIsReval', 'CfIsImprov', 'CfTotLvl', 'EmDistincPC','EmFirstClsPC','EmHighSecClsPC','EmSecClsPC','EmVal','EmValDev','EmDivFirstAtt','EmDivFirstMrk','RevalEsCount','RevalThreshold','EmRejImpr','CgpaCalcExamSrNo'];
    foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    
    $ValidArray1=['EmSrNo','EmCode'];
	foreach($ValidArray1 as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").attr("disabled",false);</script><?
	}
	
	$ValidArray2=['CfOptGrpCnt','CfCmpGrpCnt','CfOptCompSub','CfOptMaxSub'];
	foreach($ValidArray2 as $HtmlEle2)
	{
		?><script>$("#<? echo $HtmlEle2;?>").val("0");</script><?
	}

	$ValidArray3=['CfCmpGrpCnt','CfOptCompSub','CfOptMaxSub'];
	foreach($ValidArray3 as $HtmlEle3)
	{
		?><script>$("#<? echo $HtmlEle3;?>").attr("readonly",true);</script><?
	}
    ?>
	<script>
	ajax_combo3("ExamMasterSave.php","#ExmMatser","#OptionTbl","",".body_overlay","ShowOptionTbl");
	$("#abc").hide();
	$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("ExamMasterSave.php","#ExmMatser","#ShowExams","",".body_overlay","SaveExmas");');
	</script><?
    select_course("","1","","","form-control input-sm","",'ajax_combo3("ExamMasterSave.php","#ExmMatser","#td_branch","",".body_overlay","ShowBranch");ajax_combo3("ExamMasterSave.php","#ExmMatser","#td_course_yr","",".body_overlay","ShowCourseYear");',$label,$name,$value,'1',$IsAcad,$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,$IsLabel,$selectAllActive,$multicheckbox);
}

if($_GET['spcl_value']=='ShowCourseYear')
{
	$ValidArray=['EmYrSrNo','sel_branch','EmSrNo','EmCode','EmName','EmTotSub','EmMaxTot','EmPassPC','EmColg','EmLatEntry','CfIntrnShpExam','EmMinCr','EmMaxCr','CfIsReval', 'CfIsImprov', 'CfTotLvl', 'EmDistincPC','EmFirstClsPC','EmHighSecClsPC','EmSecClsPC','EmVal','EmValDev','EmDivFirstAtt','EmDivFirstMrk','RevalEsCount','RevalThreshold','EmRejImpr'];
    foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_course_year('0',$required,$size,"form-control input-sm",$disabled," and CoId='$sel_course'",$onclick,$multicheckbox,$CourseCaption." Year");
}

if($_GET['spcl_value']=='ShowBranch')
{
    $ValidArray=['sel_branch','EmSrNo','EmCode','EmName','EmTotSub','EmMaxTot','EmPassPC','EmColg','EmLatEntry','CfIntrnShpExam','EmMinCr','EmMaxCr','CfIsReval', 'CfIsImprov', 'CfTotLvl', 'EmDistincPC','EmFirstClsPC','EmHighSecClsPC','EmSecClsPC','EmVal','EmValDev','EmDivFirstAtt','EmDivFirstMrk','RevalEsCount','RevalThreshold','EmRejImpr'];
    foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    
    $ValidArray1=['EmSrNo','EmCode'];
	foreach($ValidArray1 as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").attr("disabled",false);</script><?
	}
	
	$ValidArray2=['CfOptGrpCnt','CfCmpGrpCnt','CfOptCompSub','CfOptMaxSub'];
	foreach($ValidArray2 as $HtmlEle2)
	{
		?><script>$("#<? echo $HtmlEle2;?>").val("0");</script><?
	}

	$ValidArray3=['CfCmpGrpCnt','CfOptCompSub','CfOptMaxSub'];
	foreach($ValidArray3 as $HtmlEle3)
	{
		?><script>$("#<? echo $HtmlEle3;?>").attr("readonly",true);</script><?
	}
    ?>
	<script>
	ajax_combo3("ExamMasterSave.php","#ExmMatser","#OptionTbl","",".body_overlay","ShowOptionTbl");
    $("#abc").hide();
	$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("ExamMasterSave.php","#ExmMatser","#ShowExams","",".body_overlay","SaveExmas");');
	</script><?
    select_branch("1","","","form-control input-sm","","",'ajax_combo3("ExamMasterSave.php","#ExmMatser","#ShowExams","",".body_overlay","ShowExams")',$label,'1',$IsLabel,$name);
}

if($_GET['spcl_value']=='ShowExams')
{
    $ValidArray=['EmSrNo','EmCode','EmName','EmTotSub','EmMaxTot','EmPassPC','EmColg','EmLatEntry','EmColg','EmLatEntry','CfIntrnShpExam','EmMinCr','EmMaxCr','CfIsReval', 'CfIsImprov', 'CfTotLvl', 'EmDistincPC','EmFirstClsPC','EmHighSecClsPC','EmSecClsPC','EmVal','EmValDev','EmDivFirstAtt','EmDivFirstMrk','RevalEsCount','RevalThreshold','EmRejImpr'];
    foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	$CoMarkList=get_val("SELECT CoMarkList FROM `Courses` where CfCoId='$sel_course' limit 1 ","CoMarkList");
    ?>
	<script>
    $("#abc").show();
	var CoMarkList='<? echo $CoMarkList;?>';
	var LabelChngArr=['LabelForDisti','LabelForFirstCls','LabelForHSecCls','LabelForSecCls','LabelForPassing'];
	if(CoMarkList=='2')
	{
		var LabelChngTxtArr=['Distinction Division','First Division','Second Division','Third Divison','Passing Percentage'];	
	}
	else
	{
		var LabelChngTxtArr=['Distinction Division','First Division','Second Division','Third Divison','Passing Percentage'];	
	}
	for (var i = 0, len = LabelChngArr.length; i < len; i++) 
	{
		var html = LabelChngArr[i];
		var text = LabelChngTxtArr[i];
		$("#"+html).html(text);
	} 
	$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("ExamMasterSave.php","#ExmMatser","#ShowExams","",".body_overlay","SaveExmas");');
	</script><?
    $ValidArray1=['EmSrNo','EmCode'];
	foreach($ValidArray1 as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").attr("disabled",false);</script><?
	}
	
	$ValidArray2=['CfOptGrpCnt','CfCmpGrpCnt','CfOptCompSub','CfOptMaxSub'];
	foreach($ValidArray2 as $HtmlEle2)
	{
		?><script>$("#<? echo $HtmlEle2;?>").val("0");</script><?
	}

	$ValidArray3=['CfCmpGrpCnt','CfOptCompSub','CfOptMaxSub'];
	foreach($ValidArray3 as $HtmlEle3)
	{
		?><script>$("#<? echo $HtmlEle3;?>").attr("readonly",true);</script><?
	}

	?><script>ajax_combo3("ExamMasterSave.php","#ExmMatser","#OptionTbl","",".body_overlay","ShowOptionTbl");</script><?  
    include("ExamMasterTbl.php");
    exit();
}

if($_GET['spcl_value']=='DeleteExam')
{
	$del_id=$_REQUEST['del_id'];
	$CheckDependency[]=ReferentialIntegrity("ExamSub","EsId","EsEmId","$del_id","1"," and EntryStat='1'");
	$CheckDependency[]=ReferentialIntegrity("TabStuAcademic","StuAcadId","StuAcadEmId","$del_id","1"," and StuStat='1'");
	if(!in_array('True',$CheckDependency))
	{
		$DelExam="update Exams set EntryStat='0' where EmId='$del_id' limit 1";
		$ResExam=fexecute($DelExam);
	}
	
    $ValidArray=['EmSrNo','EmYrSrNo','EmCode','EmName','EmTotSub','EmMaxTot','EmPassPC','EmColg','EmLatEntry','EmMinCr','EmMaxCr','CfIntrnShpExam','EmMaxCr', 'CfIsReval', 'CfIsImprov', 'CfTotLvl', 'EmDistincPC','EmFirstClsPC','EmHighSecClsPC','EmSecClsPC','EmVal','EmValDev','EmDivFirstAtt','EmDivFirstMrk','RevalEsCount','RevalThreshold','EmRejImpr','CgpaCalcExamSrNo','IsRemedial','sel_entry'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}

	$ValidArray1=['EmCode','EmSrNo'];
	foreach($ValidArray1 as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").attr("disabled",false);</script><?
	}

	$ValidArray2=['CfOptGrpCnt','CfCmpGrpCnt','CfOptCompSub','CfOptMaxSub','EmRgNoCnt'];
	foreach($ValidArray2 as $HtmlEle2)
	{
		?><script>$("#<? echo $HtmlEle2;?>").val("0");</script><?
	}

	$ValidArray3=['CfCmpGrpCnt','CfOptCompSub','CfOptMaxSub'];
	foreach($ValidArray3 as $HtmlEle3)
	{
		?><script>$("#<? echo $HtmlEle3;?>").attr("readonly",true);</script><?
	}

	?>
	<script>
	ajax_combo3("ExamMasterSave.php","#ExmMatser","#OptionTbl","",".body_overlay","ShowOptionTbl");
	$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("ExamMasterSave.php","#ExmMatser","#ShowExams","",".body_overlay","SaveExmas");');
	$("#EmConv").prop("checked", false);
	$("#EmSpFlag").prop("checked", false);
	$("#EmGrpClg").prop("checked", false);
	$("#IsThesisFlag").prop("checked", false);
	$("#IsRemedial").prop("checked", false);
	</script><?
	include("ExamMasterTbl.php");
	if($ResExam)
	{
		new_alert('fa fa-success', 'Success', 'Exam Details Deleted Succsessfully...!', 'Green', 'close','','','','');
		exit();
	}
	elseif(in_array('True',$CheckDependency))
    {
        new_alert('fa fa-warning', 'WARNING', 'Referential Integrity : Unable To Delete Exam Master Record...!', 'Red', 'close');
        die();
    }
	else 
	{
		new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Exam Details...!', 'Red', 'close','','','','');
		exit();
	}
}

if($_GET['spcl_value']=='EditExam')
{
    $del_id=$_REQUEST['del_id'];
	$SqlEdit="select EmYrSrNo, EmSrNo, EmCode, EmName, EmTotSub, EmMaxTot, EmPassPC, EmColg, EmLatEntry, CfIntrnShpExam, CfOptGrpCnt, CfCmpGrpCnt, CfOptCompSub, CfOptMaxSub, EmMinCr, EmMaxCr, CfIsReval, CfIsImprov, CfTotLvl, EfClassVar, EfClassVal, EmVal, EmValDev, EmDivFirstAtt, EmDivFirstMrk, EmConv, EmSpFlag,RevalEsCount , RevalThreshold,EmRgNoCnt, EmGrpClg, EmRejImpr,EmConfig from Exams where EmId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
    extract($DataEdit);

	//EmConfig
	$DecodeJsonEmConfig = json_decode($EmConfig);
	$SetIsThesis= $DecodeJsonEmConfig[0]->IsThesisFlag;
	$CgpaCalcExamSrNo= $DecodeJsonEmConfig[0]->CgpaCalcExamSrNo;
	$CgpaCalcExamSrNo= $DecodeJsonEmConfig[0]->CgpaCalcExamSrNo;
	$IsRemedial= $DecodeJsonEmConfig[0]->IsRemedial;
	$RemedialLevel= $DecodeJsonEmConfig[0]->RemedialLevel;

	if($IsRemedial=='1')
	{
		?><script>$("#sel_entry").attr("disabled",false);</script><?
	}else{
		?><script>$("#sel_entry").val(""); $("#sel_entry").attr("disabled",true);</script><?
	}

	if($SetIsThesis==1)
	{
		?><script> $('#IsThesisFlag').prop('checked',true);</script><?
	}
	elseif($SetIsThesis==0)
	{
		?><script> $('#IsThesisFlag').prop('checked',false);</script><?
	}

	$ArrEfClassVal=explode("|",$EfClassVal);
	$EmDistincPC=$ArrEfClassVal[1];
	$EmFirstClsPC=$ArrEfClassVal[2];
	$EmHighSecClsPC=$ArrEfClassVal[3];
	$EmSecClsPC=$ArrEfClassVal[4];
	
    $ValidArray=['EmYrSrNo', 'EmSrNo','EmCode','EmName','EmTotSub','EmMaxTot','EmPassPC','EmColg','EmLatEntry','CfIntrnShpExam','CfOptGrpCnt','CfCmpGrpCnt','CfOptCompSub','CfOptMaxSub','EmMinCr','EmMaxCr', 'CfIsReval', 'CfIsImprov', 'CfTotLvl', 'EmDistincPC','EmFirstClsPC','EmHighSecClsPC','EmSecClsPC','EmVal','EmValDev','EmDivFirstAtt','EmDivFirstMrk','RevalEsCount','RevalThreshold','EmRgNoCnt','EmRejImpr','CgpaCalcExamSrNo','IsRemedial','RemedialLevel'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
	}

	?><script>$("#HidEmSrNo").val("<? echo $EmSrNo; ?>");</script><?
	?><script> setTimeout($('#sel_entry').val('<?php echo $RemedialLevel; ?>'),1000);</script><?

	$ValidArray1=['EmSrNo','EmCode'];
	foreach($ValidArray1 as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").attr("disabled",true);</script><?
	}

	if($CfIsReval=="1")
	{
		?><script>$("#RevalEsCount").prop("disabled", false); $("#RevalThreshold").prop("disabled", false);</script><?
	}
	else 
	{
		?><script>$("#RevalEsCount").prop("disabled",true); $("#RevalThreshold").prop("disabled",true);</script><?
	}
	if($EmConv=="Y")
	{
		?><script>$("#EmConv").prop("checked", true);</script><?
	}
	else 
	{
		?><script>$("#EmConv").prop("checked", false);</script><?
	}

	if($EmSpFlag=="Y")
	{
		?><script>$("#EmSpFlag").prop("checked", true);</script><?
	}
	else 
	{
		?><script>$("#EmSpFlag").prop("checked", false);</script><?
	}

	if($EmGrpClg==1)
	{
		?><script>$("#EmGrpClg").prop("checked", true);</script><?
	}
	else 
	{
		?><script>$("#EmGrpClg").prop("checked", false);</script><?
	}

	
	if($CfOptGrpCnt>0)
	{
		?><script>
			$("#CfCmpGrpCnt").attr("readonly",false);
			$("#CfOptCompSub").attr("readonly",false);
			$("#CfOptMaxSub").attr("readonly",false);
		</script><?
	}?>
	<script>
	$("#del_id1").val("<? echo $del_id;?>");
	$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("ExamMasterSave.php","#ExmMatser","#ShowExams","",".body_overlay","UpdateExmas","<? echo $del_id;?>");');
	ajax_combo3("ExamMasterSave.php","#ExmMatser","#OptionTbl","",".body_overlay","ShowOptionTbl");
	</script><?
	include("ExamMasterTbl.php");	
	exit();
}

if($_GET['spcl_value']=='UpdateExmas')
{
	$EmName=trim($EmName);
    $EmName = mysqli_real_escape_string($conn, $EmName);

	$del_id=$_REQUEST['del_id'];
	//EmConfig Json Validation
        // Array of EmConfig Html elements
	$CheckEmConfig = ['IsThesisFlag'];

	$SqlRemedialLvl="select EsType from ExamSub where EsEmId=$del_id and EsConfig like '%\"RemedialExam\":1%' limit 1";
	$ResRemedialLvl=fexecute($SqlRemedialLvl);
	$GetRemedialLvl=farray_fetch($ResRemedialLvl);
	extract($GetRemedialLvl);
	if($EsType!=$sel_entry and $EsType!=''){
		new_alert('fa fa-warning', 'WARNING', 'Please check subject master before changing Remedial Exam Level...!', 'Red', 'close','','','','');
		exit();
	}
	
	$ArrOfTrueFalseValues = array();
	foreach ($CheckEmConfig as $IndexEmCon => $EmConfigHtmlEle) 
	{
		if (isset($$EmConfigHtmlEle) AND !empty($$EmConfigHtmlEle)) 
		{
			$SetTrueFalse = 1;
			$ArrOfTrueFalseValues[$EmConfigHtmlEle] = $SetTrueFalse;
		}
		else
		{
			$SetTrueFalse = 0;
			$ArrOfTrueFalseValues[$EmConfigHtmlEle] = $SetTrueFalse;
		}
	}

	$ArrOfTrueFalseValues['CgpaCalcExamSrNo'] = $CgpaCalcExamSrNo;
	$ArrOfTrueFalseValues['IsRemedial'] = $IsRemedial;
	$ArrOfTrueFalseValues['RemedialLevel'] = $sel_entry;
	$ArrEmConfig[] = $ArrOfTrueFalseValues;
	$JsonEmConfig = json_encode($ArrEmConfig);
	$CondiEmConfig = " , EmConfig = '$JsonEmConfig'";

	$HtmlArray=['EmYrSrNo','EmName','EmTotSub','EmMaxTot','EmPassPC','EmColg','EmLatEntry','CfIntrnShpExam','CfOptGrpCnt', 'EmDistincPC','EmFirstClsPC','EmHighSecClsPC','EmSecClsPC','EmRejImpr','IsRemedial'];
	if($IsRemedial=='1'){ $HtmlArray[]='sel_entry'; }
    foreach($HtmlArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("ExamMasterTbl.php");
			exit();
		}
	}

	$ArrOfCfTotLvlOg=explode(',',$CfTotLvl);
	$ArrOfCfTotLvl=array_unique(array_filter(explode(',',$CfTotLvl)));
	if(max($ArrOfCfTotLvl)>$HidEmSrNo)
	{
		new_alert('fa fa-warning', 'WARNING', 'Grand Total Exam Serial No. Should Not Be Greater Than Current Exam Serial No...!', 'Red', 'close','','','','CfTotLvl');
		exit();
	}
	elseif(min($ArrOfCfTotLvl)<1)
	{
		new_alert('fa fa-warning', 'WARNING', 'Grand Total Exam Serial No. Should Be Greater Than Zero...!', 'Red', 'close','','','','CfTotLvl');
		exit();
	}
	
	$CfTotLvl=implode(',',$ArrOfCfTotLvl);
	
	//Validation If There Are Optional Subjects For The Exam...
	if($CfOptGrpCnt>0)
	{
		$HtmlArray=['CfCmpGrpCnt','CfOptCompSub','CfOptMaxSub'];
		foreach($HtmlArray as $HtmlEle)
		{
			if($$HtmlEle<1)
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
				$SaveDetails="False";
				include("ExamMasterTbl.php");
				exit();
			}
		}

		if($CfOptMaxSub<$CfOptCompSub)
		{
			$HtmlArray=['CfOptCompSub','CfOptMaxSub'];
			foreach($HtmlArray as $HtmlEle)
			{
				?><script>$("#<?echo $HtmlEle;?>").val("");</script><?
			}
			new_alert('fa fa-warning', 'WARNING', 'Optional Maximum Subjects Should Always Be Greater Than Optional Compulsary Subjects...!', 'Red', 'close','','','','CfOptCompSub');
			$SaveDetails="False";
			include("ExamMasterTbl.php");
			exit();
		}
	}

	//Validation For Optional Subject (Compulsary / Maximum Subjects )
	$SumOpMin=0;
	$SumOpMax=0;
	for($i=1;$i<=$CfOptGrpCnt;$i++)
	{
		$OpCodeKey=chr($i+64);
		$OpCode="OpCode".$OpCodeKey;
		$OpCode=$_REQUEST[$OpCode];
		$OpMin="OpMin".$OpCodeKey;
		$OpMin=$_REQUEST[$OpMin];
		$OpMax="OpMax".$OpCodeKey;
		$OpMax=$_REQUEST[$OpMax];
		$OpSpFlag=$_REQUEST["OpSpecial".$OpCodeKey];
		$SumOpMin=$SumOpMin+$OpMin;
		$SumOpMax=$SumOpMax+$OpMax;
		$OpGrpCode=$_REQUEST["OpGrpCode".$OpCodeKey];
		$OpGrpName=$_REQUEST["OpGrpName".$OpCodeKey];
		//To Check If Compulsary Subjects Is Less Than Maximum Subject (Option Code Wise)...
		if($OpMax<$OpMin)
		{
			$HtmlArray=["OpMin".$OpCodeKey];
			foreach($HtmlArray as $HtmlEle)
			{
				?><script>$("#<?echo $HtmlEle;?>").val("");</script><?
			}
			new_alert('fa fa-warning', 'WARNING', 'Compulsary Subjects Should Be Less Than '.$OpMax.' For Option Code '.$OpCode.'...!', 'Red', 'close','','','','OpMin'.$OpCodeKey.'');
			$SaveDetails="False";
			include("ExamMasterTbl.php");
			exit();
		}
		elseif($OpSpFlag=='' or $OpGrpCode=='' or $OpGrpName=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Enter Specialization / Group Code / Group Name Details...!', 'Red', 'close','','','','');
			$SaveDetails="False";
			include("ExamMasterTbl.php");
			exit();
		}
	}
	
	//Validation For Sum Of Compulsary Subject Should Be Less Than Option Compulsary Subjects...
	if($CfOptCompSub<$SumOpMin and $CfCmpGrpCnt==0)
	{
		new_alert('fa fa-warning', 'WARNING', 'Total Compulsary Subjects Should Be Less Than '.$CfOptCompSub.'...!', 'Red', 'close','','','','OpMinA');
		$SaveDetails="False";
		include("ExamMasterTbl.php");
		exit();
	}

	//Validation For Sum Of Maximum Subject Should Be Less Than Option Maximum Subjects...
	if($CfOptMaxSub<$SumOpMax)
	{
		new_alert('fa fa-warning', 'WARNING', 'Total Maximum Subjects Should Be Less Than '.$CfOptMaxSub.'...!', 'Red', 'close','','','','OpMaxA');
		$SaveDetails="False";
		include("ExamMasterTbl.php");
		exit();
	}

	//To Validate Optional Maximum Subjects To Be Greater Than Or Equal To Total Subjects Entries In ExamSub...
	$OptSubCnt=get_val("select count(EsId) as Cnt from ExamSub where EsEmId='$del_id' and EsStrId='$sel_branch' and EsType='S' and EsOpCode!='' and and EsOpCode!='||'","Cnt");

	if($CfOptMaxSub<$OptSubCnt and $OptSubCnt!=0)
	{
		$HtmlArray=["CfOptMaxSub"];
		foreach($HtmlArray as $HtmlEle)
		{
			?><script>$("#<?echo $HtmlEle;?>").val("");</script><?
		}
		new_alert('fa fa-warning', 'WARNING', 'Already '.$OptSubCnt.' Optional Subjects Are Entered For This Exam..!', 'Red', 'close','','','','CfOptMaxSub');
		$SaveDetails="False";
		include("ExamMasterTbl.php");
		exit();
	}
	
	$EfClassVar="|DIST|FC|HSC|SC|";
	$EfClassVal="|".$EmDistincPC."|".$EmFirstClsPC."|".$EmHighSecClsPC."|".$EmSecClsPC."|";

	if($EmConv!='Y'){ $EmConv='N'; }
	if($EmSpFlag!='Y'){ $EmSpFlag='N'; }

	if($RevalThreshold > 100)
	{
		?><script>$("#RevalThreshold").val("");</script><?
        new_alert('fa fa-warning', 'WARNING', 'Revaluation Threshold should not be greater than 100...!', 'Red', 'close','','','','RevalThreshold');
		include("ExamMasterTbl.php");
		exit();
	}

	if($RevalEsCount > $EmTotSub)
	{
		?><script>$("#RevalEsCount").val("");</script><?
		new_alert('fa fa-warning', 'WARNING', 'Revaluation Subjects Count Should Not Be Greater Than Total Subjects...!', 'Red', 'close','','','','RevalEsCount');
		include("ExamMasterTbl.php");
		exit();
	}
	
	
	$UpdateExam="update Exams set EmName='$EmName', EmYrSrNo='$EmYrSrNo', EmMinCr='$EmMinCr', EmMaxCr='$EmMaxCr', EmTotSub='$EmTotSub', EmMaxTot='$EmMaxTot', EmPassPC='$EmPassPC', EmColg='$EmColg', EmLatEntry='$EmLatEntry', CfIntrnShpExam='$CfIntrnShpExam', CfOptGrpCnt='$CfOptGrpCnt', CfOptCompSub='$CfOptCompSub', CfCmpGrpCnt='$CfCmpGrpCnt', CfOptMaxSub='$CfOptMaxSub', CfIsReval='$CfIsReval', CfIsImprov='$CfIsImprov', CfTotLvl='$CfTotLvl', EfClassVar='$EfClassVar', EfClassVal='$EfClassVal', EmVal='$EmVal', EmValDev='$EmValDev', EmDivFirstAtt='$EmDivFirstAtt',EmConv='$EmConv', EmDivFirstMrk='$EmDivFirstMrk', EmSpFlag='$EmSpFlag',RevalEsCount='$RevalEsCount', RevalThreshold='$RevalThreshold',EmRgNoCnt='$EmRgNoCnt', EmGrpClg='$EmGrpClg', EmRejImpr='$EmRejImpr' $CondiEmConfig where EmId='$del_id' limit 1";
	$ResUpdate=fexecute($UpdateExam);
	
	//To Update EsOptions Table...
	$DelEsOptions="delete from EsOptions where OpEmId='$del_id'";
	$ResDelEsOptions=fexecute($DelEsOptions);

	if($ResUpdate and $CfOptGrpCnt>0)
	{
		for($i=1;$i<=$CfOptGrpCnt;$i++)
		{
			$OpCodeKey=chr($i+64);
			$OpCode="OpCode".$OpCodeKey;
			$OpCode=$_REQUEST[$OpCode];
			$OpGrpCode="OpGrpCode".$OpCodeKey;
			$OpGrpName="OpGrpName".$OpCodeKey;
			$OpGrpCode=$_REQUEST[$OpGrpCode];
			$OpGrpName=$_REQUEST[$OpGrpName];
			$OpSpFlag=$_REQUEST["OpSpecial".$OpCodeKey];
			$OpMin="OpMin".$OpCodeKey;
			$OpMin=$_REQUEST[$OpMin];
			$OpMax="OpMax".$OpCodeKey;
			$OpMax=$_REQUEST[$OpMax];
			$InsEsOptions="insert into EsOptions (`OpEmId`,`OpStrId`,`OpCode`,`OpGrpCode`,`OpGrpName`,`OpMin`,`OpMax`,`OpSpFlag`) values ('$del_id', '$sel_branch', '$OpCode','$OpGrpCode','$OpGrpName', '$OpMin', '$OpMax', '$OpSpFlag')";
    		$ResEsOptions=fexecute($InsEsOptions);
		}
	}
	
    $ValidArray1=['EmSrNo','EmCode'];
	foreach($ValidArray1 as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").attr("disabled",false);</script><?
	}
	
	$ValidArray=['EmYrSrNo','EmSrNo','EmCode','EmName','EmTotSub','EmMaxTot','EmPassPC','EmColg','EmLatEntry','CfIntrnShpExam','EmMinCr','EmMaxCr', 'CfIsReval', 'CfIsImprov', 'CfTotLvl', 'EmDistincPC','EmFirstClsPC','EmHighSecClsPC','EmSecClsPC','EmVal','EmValDev','EmDivFirstAtt','EmDivFirstMrk','RevalEsCount','RevalThreshold','del_id1','EmRejImpr','CgpaCalcExamSrNo','IsRemedial','sel_entry'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}

	?><script>$("#EmConv").prop("checked", false);</script><?
	$ValidArray2=['CfOptGrpCnt','CfCmpGrpCnt','CfOptCompSub','CfOptMaxSub','EmRgNoCnt'];
	foreach($ValidArray2 as $HtmlEle2)
	{
		?><script>$("#<? echo $HtmlEle2;?>").val("0");</script><?
	}

	$ValidArray3=['CfCmpGrpCnt','CfOptCompSub','CfOptMaxSub'];
	foreach($ValidArray3 as $HtmlEle3)
	{
		?><script>$("#<? echo $HtmlEle3;?>").attr("readonly",true);</script><?
	}
	?>
	<script>
	ajax_combo3("ExamMasterSave.php","#ExmMatser","#OptionTbl","",".body_overlay","ShowOptionTbl");
	$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("ExamMasterSave.php","#ExmMatser","#ShowExams","",".body_overlay","SaveExmas");');
	$("#EmConv").prop("checked", false);
	$("#EmSpFlag").prop("checked", false);
	$("#EmGrpClg").prop("checked", false);
	$("#IsThesisFlag").prop("checked", false);
	</script><?

    if($ResUpdate)
    {
        new_alert('fa fa-success', 'Success', 'Exam Details Updated Succsessfully...!', 'Green', 'close','','','','');
        include("ExamMasterTbl.php");
        exit();
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Exam Details...!', 'Red', 'close','','','',$HtmlEle);
        include("ExamMasterTbl.php");
        exit();
    }
}

if($_GET['spcl_value']=='SaveExmas')
{
	$EmCode=trim($EmCode);
    $EmCode = mysqli_real_escape_string($conn, $EmCode);
    $EmName=trim($EmName);
    $EmName = mysqli_real_escape_string($conn, $EmName);

	$HtmlArray=['sel_faculty','sel_course','sel_branch','EmYrSrNo','EmSrNo','EmCode','EmName','EmTotSub','EmMaxTot','EmPassPC','EmColg','EmLatEntry','CfIntrnShpExam','CfOptGrpCnt', 'EmDistincPC','EmFirstClsPC','EmHighSecClsPC','EmSecClsPC','EmRejImpr','IsRemedial'];
	if($IsRemedial=='1'){ $HtmlArray[]='sel_entry'; }
    foreach($HtmlArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("ExamMasterTbl.php");
			exit();
		}
	}

	$ArrOfCfTotLvlOg=explode(',',$CfTotLvl);
	$ArrOfCfTotLvl=array_unique(array_filter(explode(',',$CfTotLvl)));
	if(max($ArrOfCfTotLvl)>$EmSrNo)
	{
		new_alert('fa fa-warning', 'WARNING', 'Grand Total Exam Serial No. Should Not Be Greater Than Current Exam Serial No...!', 'Red', 'close','','','','CfTotLvl');
		exit();
	}
	elseif(min($ArrOfCfTotLvl)<1)
	{
		new_alert('fa fa-warning', 'WARNING', 'Grand Total Exam Serial No. Should Be Greater Than Zero...!', 'Red', 'close','','','','CfTotLvl');
		exit();
	}
	
	$CfTotLvl=implode(',',$ArrOfCfTotLvl);

	//Validation If There Are Optional Subjects For The Exam...
	if($CfOptGrpCnt>0)
	{
		$HtmlArray=['CfCmpGrpCnt','CfOptCompSub','CfOptMaxSub'];
		foreach($HtmlArray as $HtmlEle)
		{
			if($$HtmlEle<1)
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
				$SaveDetails="False";include("ExamMasterTbl.php");
				exit();
			}
		}

		if($CfOptMaxSub<$CfOptCompSub)
		{
			$HtmlArray=['CfOptCompSub','CfOptMaxSub'];
			foreach($HtmlArray as $HtmlEle)
			{
				?><script>$("#<?echo $HtmlEle;?>").val("");</script><?
			}
			new_alert('fa fa-warning', 'WARNING', 'Optional Maximum Subjects Should Always Be Greater Than Optional Compulsary Subjects...!', 'Red', 'close','','','','CfOptCompSub');
			$SaveDetails="False";
			include("ExamMasterTbl.php");
			exit();
		}
	}

	//Validation For Optional Subject (Compulsary / Maximum Subjects )
	$SumOpMin=0;
	$SumOpMax=0;
	for($i=1;$i<=$CfOptGrpCnt;$i++)
	{
		$OpCodeKey=chr($i+64);
		$OpCode="OpCode".$OpCodeKey;
		$OpCode=$_REQUEST[$OpCode];
		$OpMin="OpMin".$OpCodeKey;
		$OpMin=$_REQUEST[$OpMin];
		$OpMax="OpMax".$OpCodeKey;
		$OpMax=$_REQUEST[$OpMax];
		$SumOpMin=$SumOpMin+$OpMin;
		$SumOpMax=$SumOpMax+$OpMax;
		$OpSpFlag=$_REQUEST["OpSpecial".$OpCodeKey];
		$OpGrpCode=$_REQUEST["OpGrpCode".$OpCodeKey];
		$OpGrpName=$_REQUEST["OpGrpName".$OpCodeKey];
		//To Check If Compulsary Subjects Is Less Than Maximum Subject (Option Code Wise)...
		if($OpMax<$OpMin)
		{
			$HtmlArray=["OpMin".$OpCodeKey];
			foreach($HtmlArray as $HtmlEle)
			{
				?><script>$("#<?echo $HtmlEle;?>").val("");</script><?
			}
			new_alert('fa fa-warning', 'WARNING', 'Compulsary Subjects Should Be Less Than '.$OpMax.' For Option Code '.$OpCode.'...!', 'Red', 'close','','','','OpMin'.$OpCodeKey.'');
			$SaveDetails="False";
			include("ExamMasterTbl.php");
			exit();
		}
		elseif($OpSpFlag=='' or $OpGrpCode=='' or $OpGrpName=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Enter Specialization / Group Code / Group Name Details...!', 'Red', 'close','','','','');
			$SaveDetails="False";
			include("ExamMasterTbl.php");
			exit();
		}
	}
	//Validation For Sum Of Compulsary Subject Should Be Less Than Option Compulsary Subjects...
	if($CfOptCompSub<$SumOpMin and $CfCmpGrpCnt==0)
	{
		new_alert('fa fa-warning', 'WARNING', 'Total Compulsary Subjects Should Be Less Than '.$CfOptCompSub.'...!', 'Red', 'close','','','','OpMinA');
		$SaveDetails="False";
		include("ExamMasterTbl.php");
		exit();
	}
	//Validation For Sum Of Maximum Subject Should Be Less Than Option Maximum Subjects...
	if($CfOptMaxSub<$SumOpMax)
	{
		new_alert('fa fa-warning', 'WARNING', 'Total Maximum Subjects Should Be Less Than '.$CfOptMaxSub.'...!', 'Red', 'close','','','','OpMaxA');
		$SaveDetails="False";
		include("ExamMasterTbl.php");
		exit();
	}

	$ChkDupEmSrNo=get_val("select EmId from Exams where EmSrNo='$EmSrNo' and CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1' limit 1","EmId");
	if($ChkDupEmSrNo!='')
    {
        ?><script>$("#EmSrNo").val("");$("#EmCode").val("");</script><?
        new_alert('fa fa-warning', 'WARNING', 'Exam Sr No. Already In Use...!', 'Red', 'close','','','','EmSrNo');
		include("ExamMasterTbl.php"); 
		exit();
    }
	
    $ChkDup=get_val("select EmId from Exams where EmCode='$EmCode' and CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1' limit 1","EmId");
    if($ChkDup!='')
    {
        ?><script>$("#EmCode").val("");</script><?
        new_alert('fa fa-warning', 'WARNING', 'Exam Code Already In Use...!', 'Red', 'close','','','','EmCode');
		include("ExamMasterTbl.php");
		exit();
	}
	
	if($RevalThreshold > 100)
	{
		?><script>$("#RevalThreshold").val("");</script><?
        new_alert('fa fa-warning', 'WARNING', 'Revaluation Threshold should not be greater than 100...!', 'Red', 'close','','','','RevalThreshold');
		include("ExamMasterTbl.php");
		exit();
	}

	if($RevalEsCount > $EmTotSub)
	{
		?><script>$("#RevalEsCount").val("");</script><?
		new_alert('fa fa-warning', 'WARNING', 'Revaluation Subjects Count Should Not Be Greater Than Total Subjects...!', 'Red', 'close','','','','RevalEsCount');
		include("ExamMasterTbl.php");
		exit();
	}

	$EmCoCode=get_val("select CoCode from Courses where CfCoId='$sel_course' limit 1","CoCode");
	$EfClassVar="|DIST|FC|HSC|SC|";
	$EfClassVal="|".$EmDistincPC."|".$EmFirstClsPC."|".$EmHighSecClsPC."|".$EmSecClsPC."|";

	if($EmConv!='Y'){ $EmConv='N'; }
	if($EmSpFlag!='Y'){ $EmSpFlag='N'; }
	

	$CheckEmConfig = ['IsThesisFlag'];

	
	$ArrOfTrueFalseValues = array();
	foreach ($CheckEmConfig as $IndexEmCon => $EmConfigHtmlEle) 
	{
		if (isset($$EmConfigHtmlEle) AND !empty($$EmConfigHtmlEle)) 
		{
			$SetTrueFalse = 1;
			$ArrOfTrueFalseValues[$EmConfigHtmlEle] = $SetTrueFalse;
		}
		else
		{
			$SetTrueFalse = 0;
			$ArrOfTrueFalseValues[$EmConfigHtmlEle] = $SetTrueFalse;
		}
	}
	$ArrOfTrueFalseValues['CgpaCalcExamSrNo'] = $CgpaCalcExamSrNo;
	$ArrOfTrueFalseValues['IsRemedial'] = $IsRemedial;
	$ArrOfTrueFalseValues['RemedialLevel'] = $sel_entry;
	$ArrEmConfig[] = $ArrOfTrueFalseValues;
	$JsonEmConfig = json_encode($ArrEmConfig);

	$SqlInsert="insert into Exams (`EmId`, `EmCoCode`, `EmYrSrNo`, `EmSrNo`, `EmCode`, `EmName`, `EmStreams`, `CfBrId`, `EmLatEntry`, `EmTotSub`, `EmMaxTot`, `EmPassPC`, `EmColg`, `CfCoId`, `CfIntrnShpExam`, `CfOptGrpCnt`, `CfOptCompSub`, `CfOptMaxSub`, `EmMaxCr`, `CfIsReval`, `CfIsImprov`, `CfTotLvl`, `EntryBy`, `EntryStat`, `EntryTime`,`CfCmpGrpCnt`, `EfClassVar`, `EfClassVal`, `EmMinCr`, `EmVal`, `EmValDev`, `EmDivFirstAtt`, `EmSpFlag`, `EmConv`,`RevalEsCount`,`RevalThreshold`,`EmRgNoCnt`, `EmGrpClg`, `EmRejImpr`,`EmConfig`) values ('', '$EmCoCode', '$EmYrSrNo', '$EmSrNo', '$EmCode', '$EmName', '', '$sel_branch', '$EmLatEntry', '$EmTotSub', '$EmMaxTot', '$EmPassPC', '$EmColg', '$sel_course', '$CfIntrnShpExam', '$CfOptGrpCnt', '$CfOptCompSub', '$CfOptMaxSub', '$EmMaxCr', '$CfIsReval', '$CfIsImprov', '$CfTotLvl', '$loginId', '1', '$CurrentTime', '$CfCmpGrpCnt', '$EfClassVar', '$EfClassVal', '$EmMinCr', '$EmVal', '$EmValDev','$EmDivFirstAtt', '$EmSpFlag', '$EmConv','$RevalEsCount','$RevalThreshold','$EmRgNoCnt','$EmGrpClg', '$EmRejImpr','$JsonEmConfig')"; 
    $ResInsert=fexecute($SqlInsert);
	$EmId=get_val("select EmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EmCode='$EmCode' limit 1","EmId");
	if($ResInsert and $CfOptGrpCnt>0)
	{
		for($i=1;$i<=$CfOptGrpCnt;$i++)
		{
			$OpCodeKey=chr($i+64);
			$OpCode="OpCode".$OpCodeKey;
			$OpCode=$_REQUEST[$OpCode];
			$OpGrpCode="OpGrpCode".$OpCodeKey;
			$OpGrpName="OpGrpName".$OpCodeKey;
			$OpSpFlag=$_REQUEST["OpSpecial".$OpCodeKey];
			$OpGrpCode=$_REQUEST[$OpGrpCode];
			$OpGrpName=$_REQUEST[$OpGrpName];
			$OpMin="OpMin".$OpCodeKey;
			$OpMin=$_REQUEST[$OpMin];
			$OpMax="OpMax".$OpCodeKey;
			$OpMax=$_REQUEST[$OpMax];
			$InsEsOptions="insert into EsOptions (`OpEmId`,`OpStrId`,`OpCode`,`OpGrpCode`,`OpGrpName`,`OpMin`,`OpMax`,`OpSpFlag`) values ('$EmId', '$sel_branch', '$OpCode','$OpGrpCode','$OpGrpName', '$OpMin', '$OpMax', '$OpSpFlag')"; 
    		$ResEsOptions=fexecute($InsEsOptions);
		}
	}
    $ValidArray=['EmYrSrNo','EmSrNo','EmCode','EmName','EmTotSub','EmMaxTot','EmPassPC','EmColg','EmLatEntry','CfIntrnShpExam','EmMaxCr', 'CfIsReval', 'CfIsImprov', 'CfTotLvl', 'EmDistincPC','EmFirstClsPC','EmHighSecClsPC','EmSecClsPC','RevalEsCount','RevalThreshold','del_id1','EmRejImpr','CgpaCalcExamSrNo','IsRemedial','sel_entry'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}

	?><script>
	$("#EmConv").prop("checked", false);
	$("#EmSpFlag").prop("checked", false);
	$("#EmGrpClg").prop("checked", false);
	$("#IsThesisFlag").prop("checked", false);
	</script><?

	$ValidArray1=['CfOptGrpCnt','CfCmpGrpCnt','CfOptCompSub','CfOptMaxSub'];
	foreach($ValidArray1 as $HtmlEle1)
	{
		?><script>$("#<? echo $HtmlEle1;?>").val("0");</script><?
	}

	$ValidArray2=['CfCmpGrpCnt','CfOptCompSub','CfOptMaxSub'];
	foreach($ValidArray2 as $HtmlEle2)
	{
		?><script>$("#<? echo $HtmlEle2;?>").attr("readonly",true);</script><?
	}?><script>ajax_combo3("ExamMasterSave.php","#ExmMatser","#OptionTbl","",".body_overlay","ShowOptionTbl");</script><?

    if($ResInsert)
    {
        new_alert('fa fa-success', 'Success', 'Exam Details Saved Succsessfully...!', 'Green', 'close','','','','');
        include("ExamMasterTbl.php");  exit();
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Save Exam Details...!', 'Red', 'close','','','',$HtmlEle);
        include("ExamMasterTbl.php"); exit();
    }
}

//To Generate Exam Code Dynamically...
if($_GET['spcl_value']=='GenEmCode')
{
	if(AUTOCLGCODE=='True')
    {
		if($EmSrNo!="")
		{
			$branch_code=get_val("select branch_code from branch where CfBrId='$sel_branch' limit 1","branch_code");
			$EmCode=$branch_code."".$sel_branch."".$EmSrNo;
			?><script>
				$('#EmCode').val('<?echo $EmCode;?>');
			</script><?
		}
		else
		{
			?><script>
				$('#EmCode').val('');
			</script><?
		}
	}
}

if($_GET['spcl_value']=='ShowOptionTbl')
{
	if($CfOptGrpCnt>0)
	{?>
		<table id="myTable1" class="table table-hover">
			<thead>
                <tr>
                    <th style="text-align:center;">System Code</th>
					<th style="text-align:center;">Specialization</td>
                    <th style="text-align:center;">Group Code</th>
                    <th style="text-align:center;">Group Name</th>
                    <th style="text-align:center;">Must Choose Subject</th>
                    <th style="text-align:center;">Total Subject In Group</th>
                </tr>
            </thead>
			<tbody><?
			for($i=1;$i<=$CfOptGrpCnt;$i++)
			{
				$OpCode=chr($i+64);
				$SqlEsOptions1="select OpMin, OpMax, OpGrpCode, OpGrpName, OpSpFlag from EsOptions where OpEmId='$del_id1' and OpStrId='$sel_branch' and OpCode='$OpCode' limit 1";
				$ResEsOptions1=fexecute($SqlEsOptions1);
				$DataEsOptions1=farray_fetch($ResEsOptions1);
				extract($DataEsOptions1);?>
				<tr>
					<td style="text-align:center;"><input type="text" name="OpCode<?echo $OpCode;?>" id="OpCode<?echo $OpCode;?>" style="width:50px; height:20px;cursor: not-allowed;" value="<?echo $OpCode;?>" readonly /></td>
					<td style="text-align:center;"><?php select_specialization($refresh,"form-control input-sm"," and SpecBrId='$sel_branch'",$onclick,"",$IsMust,"OpSpecial$OpCode"); ?></td>
					<td style="text-align:center;"><input type="text" name="OpGrpCode<?echo $OpCode;?>" id="OpGrpCode<?echo $OpCode;?>" style="width:50px; height:20px;" value="<?echo $OpGrpCode;?>"  /></td>
					<td style="text-align:center;"><input type="text" name="OpGrpName<?echo $OpCode;?>" id="OpGrpName<?echo $OpCode;?>" style="width:150px; height:20px;" value="<?echo $OpGrpName;?>"  /></td>
					<td style="text-align:center;"><input type="number" name="OpMin<?echo $OpCode;?>" id="OpMin<?echo $OpCode;?>" style="width:50px; height:20px;" value="<?echo $OpMin;?>" /></td>
					<td style="text-align:center;"><input type="number" name="OpMax<?echo $OpCode;?>" id="OpMax<?echo $OpCode;?>" style="width:50px; height:20px;" value="<?echo $OpMax;?>" /></td>
				</tr><?
				$OpMin="";
				$OpMax="";
				$OpGrpCode="";
				$OpGrpName="";
				?><script>
				$('#OpSpecial<? echo $OpCode; ?> option:first').after($('<option />', { "value": 'NA', text: 'Not Applicable' }));
				$('#OpSpecial<? echo $OpCode; ?>').val('<?php echo $OpSpFlag; ?>');
				</script><?php
			}?>					
			</tbody>
		</table>
		<?
	}
}
if($_GET['spcl_value']=='ShowRevalOpt')
{
	if($CfIsReval=='1')
	{
		$disabled="";

	}else{
		?><script> $('#RevalEsCount').val(''); $('#RevalThreshold').val('100');</script><?
		$disabled="disabled";

	}
	?><label>Revaluation Subjects Count</label>
	<input type="number" name="RevalEsCount" id="RevalEsCount" value="<? echo $RevalEsCount;?>" class="form-control input-sm" <? echo $disabled;?> ><?
	?><script>ajax_combo3("ExamMasterSave.php","#ExmMatser","#DivRevalThrshl","",".body_overlay","RevlThrshld");</script><?
}

if($_GET['spcl_value']=='GenerateCgpaExamSrNo' and $EmRejImpr!=1){
	unset($ArrOfItems);
	for($item=1;$item<=$EmSrNo;$item++){
		$ArrOfItems[]=$item;
	}
	$StringItems=implode(',',$ArrOfItems);
	?><script> $('#CgpaCalcExamSrNo').val('<?php echo $StringItems; ?>');</script><?
}

if($_GET['spcl_value']=='RemedialExamDetails'){
	if($IsRemedial=='1')
	{
		?><script>$("#sel_entry").attr("disabled",false);</script><?
	}else{
		?><script>$("#sel_entry").val(""); $("#sel_entry").attr("disabled",true);</script><?
	}
}

if($_GET['spcl_value']=='RevlThrshld')
{
	if($CfIsReval=='1')
	{
		$disabled="";

	}else{
		?><script> $('#RevalEsCount').val(''); $('#RevalThreshold').val('100');</script><?
		$disabled="disabled";

	}
	?><label>Revaluation Threshold (%)</label>
	<input type="number" name="RevalThreshold" id="RevalThreshold" value="100" class="form-control input-sm" <? echo $disabled;?> ><?
}
?>