<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","HeadType","AdmFeeMinInst"];
    if (ADM_FEES_BASED_ON_CLG_STATUS=="True") 
    {
        array_push($ArrBlank, "ClgStat");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    if (ADM_FEES_BASED_ON_CLG_STATUS=="True") 
    {
        $FacOnClick = 'ajax_combo3("AdmsnFeesMasterSave.php","#AdmsnFeesMaster","#TdClgStatus","",".body_overlay","Faculty")';
    }
    else
    {
        $FacOnClick = 'ajax_combo3("AdmsnFeesMasterSave.php","#AdmsnFeesMaster","#TdCourse","",".body_overlay","Faculty")';
    }
    select_faculty("","1","","","form-control input-sm",$disabled,$FacOnClick);
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","HeadType","AdmFeeMinInst"];
    if (ADM_FEES_BASED_ON_CLG_STATUS=="True") 
    {
        array_push($ArrBlank, "ClgStat");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    if (ADM_FEES_BASED_ON_CLG_STATUS=="True") 
    {
        SelectCodes($Codecondition,"1","form-control input-sm","ClgStat",'ajax_combo3("AdmsnFeesMasterSave.php","#AdmsnFeesMaster", "#TdCourse", "", ".body_overlay", "ClgStat")',"1","College Status","ClgStat","");
        $Codecondition="";
    }
    else
    {
        select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AdmsnFeesMasterSave.php","#AdmsnFeesMaster","#TdBranch","",".body_overlay","Course")');
    }
}
elseif($_REQUEST['spcl_value']=='ClgStat')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","HeadType","AdmFeeMinInst"];
   
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AdmsnFeesMasterSave.php","#AdmsnFeesMaster","#TdBranch","",".body_overlay","Course")');
}
elseif($_REQUEST['spcl_value']=='Course')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch","EmId","HeadType","AdmFeeMinInst"];
   
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AdmsnFeesMasterSave.php","#AdmsnFeesMaster","#TdExam","",".body_overlay","Branch")');
}

elseif($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId"];
    
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AdmsnFeesMasterSave.php","#AdmsnFeesMaster","#SubjectList","",".body_overlay","ShowSubjectList")');
}

elseif($_REQUEST['spcl_value']=='ShowSubjectList')
{
    ?>
    <script>$(".abc").hide();
        $("input[name='AdmCategory[]']").prop("checked",false);
        $("input[name='AdmFeeMinInst[]']").val("");
    </script>
    <?php
    if($EmId!="")
    {
        ?><script>$(".abc").show();</script><?php
    }

    $ClgStatCondi="";
    if (ADM_FEES_BASED_ON_CLG_STATUS=="True") 
    {
        $ClgStatCondi = " and ClgStat='$ClgStat'";
    }

    // Mamta
    $PipeCat=get_val("SELECT AdmCategory FROM `AdmFeeMaster` where SnNo='$sel_session' and FcId='$sel_faculty' and CfCoId='$sel_course' and CfBrId='$sel_branch' and EmId='$EmId' and AdmFeeStat='1' and EntryStat='1' $ClgStatCondi limit 1","AdmCategory");

    $GetMinInst =get_val("select AdmFeeMinInst from AdmFeeMaster where SnNo='$sel_session' and FcId='$sel_faculty' and CfCoId='$sel_course' and CfBrId='$sel_branch' and EmId='$EmId' and AdmFeeStat='1' and EntryStat='1' $ClgStatCondi limit 1","AdmFeeMinInst");

    $GetHeadType = get_val("select AdmFeeCmpHd from AdmFeeMaster where SnNo='$sel_session' and FcId='$sel_faculty' and CfCoId='$sel_course' and CfBrId='$sel_branch' and EmId='$EmId' and AdmFeeStat='1' and EntryStat='1' $ClgStatCondi limit 1","AdmFeeCmpHd");
    $ArrHeadType='"'.implode('","',array_filter(explode("|",$GetHeadType))).'"';

    ?><script>$("#HeadType").val([<? echo $ArrHeadType; ?>]);</script><?php

    $ArrayMinInst = array_filter(explode('|',$GetMinInst));

    $ArrayCat = array_filter(explode('|',$PipeCat));
    foreach ($ArrayCat as $IndexCat => $CatId) 
    {
        $MinInstPerc = (int)$ArrayMinInst[$IndexCat];
        ?>
            <script>
                $("#AdmFeeMinInst_<?php echo $CatId; ?>").val("<?php echo $MinInstPerc;?>");
                $("#AdmCategory_<?php echo $CatId; ?>").prop('checked',true);
            </script>
        <?
    }

    $GetAdmFeeId =get_val("select AdmFeeId from AdmFeeMaster where SnNo='$sel_session' and FcId='$sel_faculty' and CfCoId='$sel_course' and CfBrId='$sel_branch' and EmId='$EmId' and AdmFeeStat='1' and EntryStat='1' $ClgStatCondi limit 1","AdmFeeId");

    
    if($GetAdmFeeId and $GetMinInst)
    {
        ?>
        <script type="text/javascript">
            $("#btn_save").val("Update");
            $('#btn_save').attr('onclick','return ajax_combo3("AdmsnFeesMasterSave.php","#AdmsnFeesMaster","#SaveMsg","",".body_overlay","UpdateFees","<? echo $GetAdmFeeId; ?>");');
        </script>
        <?
    }
    else
    {
        ?>
        <script>
            $("#btn_save").val("Save");
            $('#btn_save').attr('onclick','return ajax_combo3("AdmsnFeesMasterSave.php","#AdmsnFeesMaster","#SaveMsg","",".body_overlay","SaveFees")');
        </script>
        <?
    }
    require("AdmsnFeesMasterTbl.php");
}
elseif($_REQUEST['spcl_value']=='UpdateFees')
{
    // echo "<pre>"; print_r($_POST);

    $GetAdmFeeId = $_REQUEST['del_id'];

    $ClgStatCondi="";
    if (ADM_FEES_BASED_ON_CLG_STATUS=="True") 
    {
        $ClgStatCondi = " and ClgStat='$ClgStat'";
    }

    $GetFeeSchmId =get_val("SELECT FeeSchmId from AdmFeeMaster where SnNo='$sel_session' and FcId='$sel_faculty' and CfCoId='$sel_course' and CfBrId='$sel_branch' and EmId='$EmId' and AdmFeeStat='1' and EntryStat='1' $ClgStatCondi limit 1","FeeSchmId");

    $ValidArray=['sel_session','sel_faculty','sel_course','sel_branch','EmId','HeadType','AdmFeeMinInst'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-close', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }

    $IsDepend = ReferentialIntegrity('AdmFeeStructure','FeeSchmId','FeeSchmId',$GetFeeSchmId,'1',' and AdmFeeStat="1" and EntryStat="E"');

    if($IsDepend=="False" AND $IsInRange)
    {
        // Validate Installment Amount For Cat
        foreach ($AdmCategory as $CatIndex => $CheckBoxCat) 
        {
            $CatWiseInstAmt = $AdmFeeMinInst[$CatIndex];
            $FocusInput = "AdmFeeMinInst_".$CheckBoxCat;
            if ($CatWiseInstAmt == '') 
            {
                
                $CatName = get_val("SELECT CatCode from CtCatMaster where PCatId='0' and IsActive='1' and CatId = '$CheckBoxCat' LIMIT 1","CatCode");
                new_alert('fa fa-check', 'WARNING', 'Please Enter Installment Amount For '.$CatName.' Category...!', 'Red', 'close','','','',$FocusInput);
                exit();
            }
            if (in_array($CatWiseInstAmt,range(0, 100))) 
            {
                $IsInRange = True;
            }
            else
            {
                $IsInRange = False;
                ?>
                <script>$("#AdmFeeMinInst_<?php echo $CheckBoxCat; ?>").val("");</script>
                <?php
                new_alert('fa fa-close', 'WARNING', 'Installment Must Be Less Than Or Equal To 100...!', 'Red', 'close','','','',$FocusInput);
                exit();
            }
        }

        $AdmFeeMinInst = array_filter($AdmFeeMinInst);
        $AdmFeeCmpHd="|".implode("|",$HeadType)."|";
        $PipAdmCategory="|".implode("|",$AdmCategory)."|";
        $PipAdmFeeMinInst="|".implode("|",$AdmFeeMinInst)."|";
        $SqlUpdate="UPDATE AdmFeeMaster set AdmFeeCmpHd='$AdmFeeCmpHd' , AdmFeeMinInst='$PipAdmFeeMinInst' where SnNo='$sel_session' and FcId='$sel_faculty' and CfCoId='$sel_course' and CfBrId='$sel_branch' and EmId='$EmId' and AdmFeeId ='$GetAdmFeeId' limit 1";
        $ResUpdate=fexecute($SqlUpdate);
        if ($ResUpdate) 
        {
            new_alert('fa fa-check', 'SUCCESS', 'Details Updated Successfully...!', 'Green', 'close');
            exit();
        }
        else
        {
            new_alert('fa fa-close', 'WARNING', 'Unable to Update Details ...!', 'Red', 'close','','','');
            exit();
        }   
    }
    else
    {
        new_alert('fa fa-close', 'WARNING', 'This Scheme Aready In Use...!', 'Red', 'close','','','');
        ?>
        <script>
        $("input[name='AdmCategory[]']").prop("checked",false);
        $("input[name='AdmFeeMinInst[]']").val("");
        </script>
        <?php
        exit();
    }

}
elseif($_REQUEST['spcl_value']=='SaveFees')
{
    // echo "<pre>"; print_r($_POST);
    $ValidArray=['sel_session','sel_faculty','sel_course','sel_branch','EmId','HeadType','AdmCategory','AdmFeeMinInst'];
    $ValidArrMsg = ['Academic Session','Faculty','Course','Branch','Exam','Head Type','Student Category','Mini Installment'];
    if (ADM_FEES_BASED_ON_CLG_STATUS=="True") 
    {
        array_push($ValidArray, "ClgStat");
    }
    foreach($ValidArray as $index => $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter '.$ValidArrMsg[$index].'...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }
    //echo "<pre>"; print_r($AdmCategory); print_r($HidAdmCategory); print_r($AdmFeeMinInst);
    foreach ($HidAdmCategory as $CatIndex => $HidSinCatId) 
    {
        if (in_array($HidSinCatId,$AdmCategory)) 
        {
            $CatWiseInstAmt = $AdmFeeMinInst[$CatIndex];
            $FocusInput = "AdmFeeMinInst_".$HidSinCatId;
            if ($CatWiseInstAmt == '') 
            {
                
                $CatName = get_val("SELECT CatCode from CtCatMaster where PCatId='0' and IsActive='1' and CatId = '$HidSinCatId' LIMIT 1","CatCode");
                new_alert('fa fa-check', 'WARNING', 'Please Enter Installment Amount For '.$CatName.' Category...!', 'Red', 'close','','','',$FocusInput);
                exit();
            }
            if (in_array($CatWiseInstAmt,range(0, 100))) 
            {
                $IsInRange = True;
            }
            else
            {
                $IsInRange = False;
                ?>
                <script>$("#AdmFeeMinInst_<?php echo $HidSinCatId; ?>").val("");</script>
                <?php
                new_alert('fa fa-close', 'WARNING', 'Installment Must Be Less Than Or Equal To 100...!', 'Red', 'close','','','',$FocusInput);
                exit();
            }
            # code...
        }
    }
   
    $SnSrNo=GetSnSrNo($sel_session);
	if(sizeof($ArrFees)=='0')
	{
		new_alert('fa fa-check', 'WARNING', 'Please Select AnyOne CheckBox...!', 'Red', 'close','','','');
		exit();
	}
    elseif (sizeof($ArrFees)>'1') 
    {
        new_alert('fa fa-check', 'WARNING', 'Please Select Only One CheckBox...!', 'Red', 'close','','','');
        exit();
    }

	if ($ArrFees AND $IsInRange) 
	{
        $ClgStatCondi="";
        if (ADM_FEES_BASED_ON_CLG_STATUS=="True") 
        {
            $ClgStatCondi = " and ClgStat='$ClgStat'";
        }
        $SqlUpdate="update AdmFeeMaster set AdmFeeStat='0',EntryStat='0' where SnNo='$sel_session' and FcId='$sel_faculty' and CfCoId='$sel_course' and CfBrId='$sel_branch' and EmId='$EmId' $ClgStatCondi";
        $ResUp=fexecute($SqlUpdate);

        $AdmFeeMinInst = array_filter($AdmFeeMinInst);
        $AdmFeeCmpHd="|".implode("|",$HeadType)."|";
        $PipAdmCategory="|".implode("|",$AdmCategory)."|";
        $PipAdmFeeMinInst="|".implode("|",$AdmFeeMinInst)."|";
		foreach ($ArrFees as $Fkey => $Fess) 
		{
			$SqlIns="INSERT INTO `AdmFeeMaster`(`AdmFeeId`, `SnNo`, `SnSrNo`, `FcId`, `CfCoId`, `CfBrId`, `EmId`, `FeeSchmId`, `AdmFeeCmpHd`,`AdmFeeMinInst`,`AdmFeeStat`, `EntryStat`, `EntryBy`, `EntryFlag`,`ClgStat`,`AdmCategory`) VALUES ('','$sel_session','$SnSrNo','$sel_faculty','$sel_course','$sel_branch','$EmId','$Fess','$AdmFeeCmpHd','$PipAdmFeeMinInst','1','1','$login_id','$TimeStamp','$ClgStat','$PipAdmCategory')";
			$ResIns=fexecute($SqlIns);
		}
        $ValidArray=['sel_branch','EmId','HeadType','AdmFeeMinInst'];
        
        foreach($ValidArray as $HtmlEle)
        {
            ?><script>$("#<?php echo $HtmlEle; ?>").val("");</script><?php
        }
        ?>
        <script>
        $("input[name='AdmCategory[]']").prop("checked",false);
        $("input[name='AdmFeeMinInst[]']").val("");
        </script>
        <?php
	}
    ?>
    <script>
        ajax_combo3("AdmsnFeesMasterSave.php","#AdmsnFeesMaster","#SubjectList","",".body_overlay","ShowSubjectList");
    </script>
    <?php

    if($ResIns)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Admission Fees Saved Successfully...!', 'Green', 'close');
		exit();
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Admission Fees...!', 'Red', 'close');
		exit();
    }
}
elseif($_REQUEST['spcl_value']=='EditHeadType')
{
    $ClgStatCondi="";
    if (ADM_FEES_BASED_ON_CLG_STATUS=="True") 
    {
        $ClgStatCondi = " and ClgStat='$ClgStat'";
    }
    $GetHeadType =get_val("select AdmFeeCmpHd from AdmFeeMaster where SnNo='$sel_session' and FcId='$sel_faculty' and CfCoId='$sel_course' and CfBrId='$sel_branch' and EmId='$EmId' and AdmFeeStat='1' and EntryStat='1' $ClgStatCondi limit 1","AdmFeeCmpHd");
    $ArrHeadType=array_filter(explode("|", $GetHeadType));
    $SqlHeadTyp="select CdId,CdDesc from codes where CdType='HeadType'";?>
    <label>Head Type</label>
    <select name="HeadType[]" id="HeadType" class="form-control input-sm" multiple="multiple" required="">
        <?
        $ResHeadTyp=fexecute($SqlHeadTyp);
        while($GetHeadTyp=farray_fetch($ResHeadTyp))
        {
            //extract($GetHeadTyp);
            $aa1 = $GetHeadTyp['CdId'];
            $aa2 = $GetHeadTyp['CdDesc'];
            ?><option <? if(in_array($aa1,$ArrHeadType)){?> selected <?}?> value="<?=$aa1;?>"><?=$aa2;?></option><?
        }
        ?>
    </select>
    <?
}
?>