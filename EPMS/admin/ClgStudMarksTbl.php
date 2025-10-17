<?
    $ShowPagination=1;
    require_once("../shared/shared_files.php");
    $RevalMode=$_POST['RevalMode'];
    date_default_timezone_set('Asia/Kolkata');
    $TimeStamp=date('Y-m-d h:i:sa');
    
    $SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);

    session_start();

    if (PARAM_CONFIG_MODE=='BATU') { $SeatNoTitle = 'Unique no.'; }
    if (PARAM_CONFIG_MODE=='MGM') {  $IfDataComingFromExamForm = 'EfRollNo, '; }
    else{ $SeatNoTitle = 'Seat no.'; }

    if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
    if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
    $login_id=$_SESSION['login_id'];
    $check_login=$_SESSION['UsrRoleId'];
    
    

    if($RevalMode=='Reval' and $_SESSION['CgId']=='')
    {
        $UsrRoleId=$_SESSION['UsrRoleId'];
        $UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");

        $SqlWrkFlwMaster="select WrkFlwPId, WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='6' and WrkFlwRole='$UsrRoleAutoId'";
        $ResWrkFlwMaster=fexecute($SqlWrkFlwMaster);
        while($GetWrkFlwMaster=farray_fetch($ResWrkFlwMaster))
        {
            extract($GetWrkFlwMaster);
            $GetOrderOfThisRole=$WrkFlwOrder;
            $GetWrkFlwPId=$WrkFlwPId;
        }
    }

    if($_SESSION['CgId']=="")
    {
        $CgId=$sel_college;
    }
    
    if($SelSubSection!='')
    {
        $EndOfSeq=$SelSubSection;
    }
    $ChildEsId=GetChildEsId($EndOfSeq);

    $SqlExamSub="select EsPassMarks, EsMaxMarks from ExamSub where EsId='$EndOfSeq' limit 1";
    $ResExamSub=fexecute($SqlExamSub);
    $DataExamSub=farray_fetch($ResExamSub);
    extract($DataExamSub);

    //show all the heads if candidate failed as subject level setting
    $SqlExamSub="select EsConfig from ExamSub where EsId='$sel_subject' limit 1";
    $ResExamSub=fexecute($SqlExamSub);
    $GetExamSub=farray_fetch($ResExamSub);
    extract($GetExamSub);
    $DecodedEsConfig=json_decode($EsConfig);
    $DontMarkFailIfAbsent=$DecodedEsConfig[0]->DontMarkFailIfAbsent;
    $AppearAllHeadIfFailAtSubject=$DecodedEsConfig[0]->AppearAllHeadIfFailAtSubject;

    if(MARKS_FAIL_LEVEL=='HEAD' and $AppearAllHeadIfFailAtSubject!=1)
    {
        $SqlExmFormData="select RgNo as FRgNo, ExmId as FExmId from CtStuMarksMaster where RgNo IN (select EfRgId from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCgId='$CgId' and EfAprEsId like '%|$sel_subject|%') and ExmSrNo<'$ExmSrNo' and ChildEsId='$ChildEsId' and PassFailStat='1'";
        $ResExmFormData=fexecute($SqlExmFormData);
        while($GetExmFormData=farray_fetch($ResExmFormData))
        {
            extract($GetExmFormData);
            $ArrOfAlreadyPassed[$FRgNo]=$FRgNo;
            $ArrOfAlreadyPassedExmId[$FRgNo]=$FExmId;
        }
        
        //code to bring candidates for marks entry if they are failed in higher head and passed in lower head
        $SqlExamSubPart="select EsPassMarks as EsPassMarksPart from ExamSub where EsId='$SelPart' limit 1";
        $ResExamSubPart=fexecute($SqlExamSubPart);
        $DataExamSubPart=farray_fetch($ResExamSubPart);
        extract($DataExamSubPart);

        if($HigherIndex==3){
            if($EsPassMarksPart>0){
                $ParentFailArrChildEsIdExplode=array_filter(explode("|",$ChildEsId));
                $HigherIndex=sizeof($ParentFailArrChildEsIdExplode);

                foreach($ParentFailArrChildEsIdExplode as $EachHeadIndex => $EachHead){
                    if($EachHeadIndex!=1 and $EachHeadIndex!=$HigherIndex){
                        $ParentFailArrOfChildEsId[]=GetChildEsId($EachHead);
                    }
                }

                $SqlCheckMarks="select RgNo as DRgNo, ExmId as DExmId, PassFailStat as DPassFailStat from CtStuMarksMaster where ExmSrNo<'$ExmSrNo' and ChildEsId in ( '" . implode($ParentFailArrOfChildEsId, "', '") . "' ) and RgNo in ( '" . implode($ArrOfAlreadyPassed, "', '") . "' )";
                $ResCheckMarks=fexecute($SqlCheckMarks);
                while($GetCheckMarks=farray_fetch($ResCheckMarks))
                {
                    extract($GetCheckMarks);
                    if($ArrOfAlreadyPassedExmId[$DRgNo]==$DExmId and $DPassFailStat==0){
                        unset($ArrOfAlreadyPassed[$DRgNo]);
                    }
                }
            }
        }
    }

    // //fetching Roles
    // $sql_role_ids="select role_id from RoleMaster";
    // $res_role_id=fexecute($sql_role_ids);
    // while($get_rol_ids=farray_fetch($res_role_id))
    // {
    //     $role_ids_array[] = $get_rol_ids['role_id'];
    // }
    if(ASGN_COLG_MARK_ENTRY_USER=='1' and $_SESSION['CgId']!="" and $RevalMode!='Reval' and $check_login=="R77")
    {
        $ChkMeChildEsId=get_val("select MeChildEsId from MarksEntryUser where MeExmId='$ExmId' and MeEmId='$EmId' and MeCgId='$CgId' and MeLoginId='$login_id' and MeChildEsId='$ChildEsId' and MeStat='1' limit 1","MeChildEsId");
        if($ChildEsId!=$ChkMeChildEsId)
        {
            echo "<font color='red'><center>Dear User, You Are Not An Authorized Person To Do The Marks Entry For Selected Combination...!</center></font>";
            ?><script>
                $("#btn_print").prop("disabled",true);
                $("#btn_print_blnk").prop("disabled",true);
                $("#btn_save").prop("disabled",true);
                $("#MarkExcel").prop("disabled",true);
                //$("#btn_prcprint").prop("disabled",true);
            </script><?
            die();
        }
    }

    if ($CentId!="")  // for muhs
    {
       $CgId=$CentId;
       $RoleId=get_val("select RoleId from CtAssignRole where TeId='$TId' and Centre_type='PR' and AcptStat='Y' and Batch='1' and SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and EmId='$EmId' and EsId='$sel_subject' order by id DESC limit 1","RoleId");
    }



    //Batch Wise Marks Entry For External Practical...
    $BatchCondition="";
    $CenterCondition="and a.CgId='$CgId'";    //College Wise Students... (If Other Than External Practical)
    $CheckPartType=$PEsThPr=get_val("select EsThPr from ExamSub where EsId='$SelPart' limit 1","EsThPr");
    $HEsThPr=get_val("select EsThPr from ExamSub where EsId='$SelHead' limit 1","EsThPr");
    if($PEsThPr=="EX" and ($HEsThPr=="PR" or $HEsThPr=="OR") and MARK_ENTRY_BATCH_MODE=="True")
    {
        if(PARAM_CONFIG_MODE=='MGM' and $_SESSION['CgId']!='')
        {
            $HideStudentName='True';
        }

        if ($TId!='' and $RoleId=='R10') 
        {
            $SqlBatchMaster="SELECT Batch FROM `CtScheduleBatch` WHERE SnNo='$sel_session' and FcId='$sel_faculty' and CoId='$sel_course' and EmId='$EmId'  and EsId='$sel_subject' and CentreId='$CgId' and TId='$TId' and ExmId='$ExmId' and EntryStat='1' and Date='$CurrentDate' "; 
           // for assigned batch for that teacher
            $ResBatchMaster=fexecute($SqlBatchMaster);unset($ArrBatch);
            while($DataBatchMaster=farray_fetch($ResBatchMaster))
            {
                extract($DataBatchMaster);
                $ArrBatch[]=$Batch;
                $Batch_name=$Batch;
                ?><input type="hidden" name="PrintBatch[]" value="<? echo $Batch;?>"><?
            }
            
        }
        else
        {
            $SqlBatchMaster="select Batch_name from BatchMaster where From_date='$CurrentDate' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Centre_id='$CgId' and EntryStat='1'";
            $ResBatchMaster=fexecute($SqlBatchMaster);unset($ArrBatch);
            while($DataBatchMaster=farray_fetch($ResBatchMaster))
            {
                extract($DataBatchMaster);
                $ArrBatch[]=$Batch_name;
            }
            if (empty($ArrBatch)) // 07/10/24 added below code for cross center student practical marks entry yogeeraj borge
            {
                $get_cgid_sql="select CenterId from CtAssign_student_pr where SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CgId='$CgId'";
                $res_get_cg_id = fexecute($get_cgid_sql);unset($array_of_get_cent_id);
                while($data_get_cg_id=farray_fetch($res_get_cg_id))
                {
                    $array_of_get_cent_id[]=$data_get_cg_id['CenterId']; 
                }
                $SqlBatchMaster="select Batch_name from BatchMaster where From_date='$CurrentDate' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Centre_id in ( '" . implode($array_of_get_cent_id, "', '") . "' ) and EntryStat='1'";
                $ResBatchMaster=fexecute($SqlBatchMaster);unset($ArrBatch);
                while($DataBatchMaster=farray_fetch($ResBatchMaster))
                {
                    extract($DataBatchMaster);
                    $ArrBatch[]=$Batch_name;
                }
                $cent_condition = "and CentreId in ( '" . implode($array_of_get_cent_id, "', '") . "' )";
            }
            else{
                $cent_condition = "and CentreId='$CgId'";
            }
        }
        if (!empty($ArrBatch)) 
        {
            $SqlCtAssignBatch="select Studid from CtAssignBatch where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' $cent_condition and Batch in ( '" . implode($ArrBatch, "', '") . "' )";
            $ResCtAssignBatch=fexecute($SqlCtAssignBatch);
        }
        unset($ArrBatchRgNo);
        while($DataCtAssignBatch=farray_fetch($ResCtAssignBatch))
        {
            extract($DataCtAssignBatch);
            $ArrBatchRgNo[]=$Studid;
        }
        
        $BatchCondition=" and a.RgNo in ( '" . implode($ArrBatchRgNo, "', '") . "' ) and a.CgId = '$CgId'"; // don't comment batchcondtition.
    }
    if ($check_login=="R99") 
    {
    	$BatchCondition="";
    	$Batch_name="";
    }
    
    if($CheckPartType=='IN')
    {
		$CurrentPg='ClgStudMarksSave.php';
		if(in_array($CurrentPg,$CondPhpArrr))
		{
			$ExmSrNo=GetExmSrNo($ExmId);
			$Key=array_search($CurrentPg,$CondPhpArrr);
			$CondId=$CondIdsArrr[$Key];
			$WrkFlwId=CheckCondWrkFLwId($ExmSrNo,$EmId,$CondId);
		}
		
		if(SESSION_CALENDAR=="True" and $RevalMode!='Reval')
		{
			DataEntryStat($ExmId, $EmId, "6", $CurrentDate, $ExtraParam, "0", "Internal Marks Entry Date Is Closed...!");
		}
		
		$condition="  where a.ElgStat=1 and  a.WrkFlwId='$WrkFlwId' and a.RgNo NOT IN ( '" . implode($ArrOfAlreadyPassed, "', '") . "' ) and a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.AfId!=0 and a.Extra1 like '%|$sel_subject|%' $CenterCondition $BatchCondition order by a.RgNo";
		$sql="select a.AfId, a.RgNo from CtStuWrkFlwElgMaster as a $condition";
    }
    elseif($CheckPartType!='IN' and $CheckPartType!="")
    {
        if (PARAM_CONFIG_MODE=="MGM") 
        {
			if(SESSION_CALENDAR=="True" and $HEsThPr!="PR" and $RevalMode!='Reval')
			{
				DataEntryStat($ExmId, $EmId, "7", $CurrentDate, $ExtraParam, "0", "External Marks Entry Date Is Closed...!");
			}
       	}
       	else
       	{
       		if(SESSION_CALENDAR=="True" and $RevalMode!='Reval')
			{
				DataEntryStat($ExmId, $EmId, "7", $CurrentDate, $ExtraParam, "0", "External Marks Entry Date Is Closed...!");
			}
       	}
        if ($CentId!="") // for muhs
        {
            $ClbCentId=get_val("select ClbCentId from PracticalTimeTable where CgId='$CgId' and EntryStat='1' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and EmId='$EmId' and SubId='$sel_subject' limit 1","ClbCentId");
            $ClubCenter=array_filter(explode("|", $ClbCentId));
            array_unshift($ClubCenter,$CgId);
            $CenterCondition="and a.CgId in ( '" . implode($ClubCenter, "', '") . "' )";
        }
        if($PEsThPr=="EX" and ($HEsThPr=="PR" or $HEsThPr=="OR"))
        {
            $OrderBycond="b.EfRollNo";
            if (PARAM_CONFIG_MODE=='MGM') { $StyleForNamePrn="display:none;"; }
        }
        else
        {
            $OrderBycond="a.RgNo";
        }
		$WrkFlwId='5';
        $condition="  where a.ElgStat=1 and a.WrkFlwId='$WrkFlwId' and a.ExmId=b.ExmId and a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.AfId!=0 and a.Extra1 like '%|$sel_subject|%' and b.EfRgId NOT IN ( '" . implode($ArrOfAlreadyPassed, "', '") . "' ) and b.SnNo='$sel_session' and b.ExmId='$ExmId' and b.EfEmId='$EmId' $CenterCondition $BatchCondition";
        $sql="select a.AfId, a.RgNo, b.EfRollNo, b.EfId from CtStuWrkFlwElgMaster as a inner join ExamForms as b on a.RgNo=b.EfRgId $condition order by $IfDataComingFromExamForm $OrderBycond ASC";
    }
    
    //if marks entry to done after the hallticket approval i.e. in traditioanl syllabus internal marks entry is also done after hllticket approval
    if($WrkFlwId=='')
    {
        $condition="  where a.ElgStat=1 and a.WrkFlwId='5' and a.SnNo='$sel_session' and b.EfEmId='$EmId' and a.ExmId=b.ExmId and a.ExmId='$ExmId' and a.EmId='$EmId' and a.AfId!=0 and a.Extra1 like '%|$sel_subject|%' and b.EfRgId NOT IN ( '" . implode($ArrOfAlreadyPassed, "', '") . "' ) $CenterCondition $BatchCondition";
        $sql="select a.AfId, a.RgNo, b.EfRollNo, b.EfId from CtStuWrkFlwElgMaster as a inner join ExamForms as b on a.RgNo=b.EfRgId $condition order by $IfDataComingFromExamForm a.RgNo ASC";
    }
    
    if($RevalMode=='Reval')
    {

        $SqlRevalStudents="select a.RgNo from CtStuRevalRequest as a inner join CtStuRevalReqChild as b on a.RevalId=b.RevalId where a.ExmId='$ExmId' and a.EmId='$EmId' and a.CgId='$CgId' and b.EsId='$sel_subject' and b.ReqFor!='1' and b.ChildEsId='$ChildEsId'";
        $ResRevalStudents=fexecute($SqlRevalStudents);
        while($GetRevalStudents=farray_fetch($ResRevalStudents))
        {
            extract($GetRevalStudents);
            $ArrOfRevalRgNo[]=$RgNo;
        }
        $condition="  where a.ElgStat=1 and a.WrkFlwId='5' and a.SnNo='$sel_session' and a.ExmId='$ExmId' and b.ExmId='$ExmId' and a.EmId='$EmId' and a.AfId!=0 and a.Extra1 like '%|$sel_subject|%' and b.EfRgId IN  ( '" . implode($ArrOfRevalRgNo, "', '") . "' ) $CenterCondition $BatchCondition";
        $sql="select a.AfId, a.RgNo, b.EfRollNo, b.EfId from CtStuWrkFlwElgMaster as a inner join ExamForms as b on a.RgNo=b.EfRgId and a.ExmId=b.ExmId $condition order by $IfDataComingFromExamForm a.RgNo ASC";
    }

    //echo "<br><br>".$sql;
    
    $perPage = new PerPage("60");
    $paginationlink = "ClgStudMarksTbl.php?page=";
    $formid='#StudMarks';
    $responseid='#StudentMarksList';
    $loaderclass='.body_overlay';
    $page = 1;
    if(!empty($_REQUEST["page"])) {
        $page = $_REQUEST["page"];
    }
    $start = ($page-1)*$perPage->perpage;
    if($start < 0) { $start = 0; }
    $Query =  $sql . " limit " . $start . "," . $perPage->perpage; 
    if(empty($rowcount)) {
        $Result  = mysqli_query($conn,$sql);
        $rowcount=mysqli_num_rows($Result);
    }
    
    ?><script>
        $("#rowcount").val('<? echo $rowcount; ?>');
    </script><?
    $perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
?>
<table id="myTable" class="table table-hover">
    <thead>
    <?
        if($Batch_name!="")
        {
    ?>
        <tr>
           <th style="text-align:center; color:red;" colspan="5">
                <strong>Batch Date : </strong><?$BatchDate=strtotime($CurrentDate); echo date("d-m-Y", $BatchDate);?>  |  <strong>Batch Name : </strong><?echo $Batch_name;?>
            </th>
        </tr>
    <?
        }
    ?>
        <tr>
            <th style="text-align:center">Sr. No.</th>
            <th style="text-align:center;<?echo $StyleForNamePrn;?>">PR No.</th>
            <th style="text-align:center;"><?php echo $SeatNoTitle; ?></th>
            <th style="<?echo $StyleForNamePrn;?>">Student Name</th>
            <th style="text-align:center">
                Marks ( <span style="color:red;"><? echo $EsPassMarks." / ".$EsMaxMarks; ?></span> )
            </th>
            <? if($RevalMode=='Reval' and $GetOrderOfThisRole>1){?>
            <th style="text-align:center">
            <input type="button" style="width:100px;" id="toggle" value="Approve All" class="btn btn-primary btn-xs" onClick="ThAttendDoThis()" />
            </th>
            <? } elseif($RevalMode=='Reval'){?>
            <th style="text-align:center">Status</th>
            <? } ?>
        </tr>
    </thead>
    <tbody>
        <?
            $res=fexecute($Query);
            $count=0;
			if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
            {
                $NameColumns="FullName";
            }
			elseif(PARAM_CONFIG_MODE=='MGM')
			{
				$NameColumns="Name";
			}
			else
			{
				$NameColumns="concat(Name,' ',Father,' ',CfLastName)";
            }
				
            while($data=farray_fetch($res))
            {
                extract($data);
                //echo "<br>".get_val("select EfId from ExamForms where SnSrNo='$SnSrNo' and ExmSrNo='$ExmSrNo' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfRgId='$RgNo' limit 1","EfId");
                
                //$EfRollNo=get_val("select EfRollNo from ExamForms where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfRgId='$RgNo' and AfId='$AfId'","EfRollNo");

                $Queryicrregnforms="select  $NameColumns as FullName, CfIsProv from icrregnforms where RgNo='$RgNo' and CfCoId='$sel_course' limit 1";
				$ResQueryicrregnforms=fexecute($Queryicrregnforms);
				$DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
				$StudentName=$DataQueryicrregnforms['FullName'];
				$CfIsProv=$DataQueryicrregnforms['CfIsProv'];
                $PROV_PRN_IDENTIFIER='';
                
                if($HideStudentName=='True')
                {
                    $FullName="********";
                }

				if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
				{
					$PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
                }
                $ArrMarkRgNo[]=$RgNo;
                $ArrMarkAfId[]=$AfId;
                ++$count;
        ?>
                <tr>
                    <td style="text-align:center"><?echo $start+$count;?></td>
                    <td style="text-align:center"><?echo $PROV_PRN_IDENTIFIER.$RgNo;?></td>
                    <td style="text-align:center"><?echo $EfRollNo;?></td>
                    <td><?echo $StudentName;?></td>
                    <td style="text-align:center">
                        <input class="RevalMarksApprov CheckT" type="textbox" size="10" name="M_<? echo $AfId;?>" id="M_<?echo $AfId;?>" value="<? echo $Marks; ?>" <?echo $Readonly;?>  />
                    </td>
                    <? if($RevalMode=='Reval'  and $GetOrderOfThisRole>1){?>
                    <td style="text-align:center">
                        <input class="ApprovMarksChkBox" type='checkbox' name='ApprovRevalMarks[]' id='<? echo 'Chk_'.$AfId; ?>' value='<? echo $RgNo;?>'>
                    </td>
                    <? } elseif($RevalMode=='Reval'){?>
                    <td style="text-align:center">
                        <span style='color:green;font-weight:bold;' name='<? echo 'ApprovTxtBox'.$AfId?>' id='<? echo 'ApprovTxtBox'.$AfId?>'></span>
                    </td>
                    <? } ?>
                    <input type="hidden" name="HidRgNo[]" id="HidRgNo[]" value="<? echo $RgNo;?>">
                    <input type="hidden" name="HidAfId[]" id="HidAfId[]" value="<? echo $AfId;?>">
                    <input type="hidden" name="HidEfId[]" id="HidEfId[]" value="<? echo $EfId;?>">
                    <input type="hidden" name="OM_<? echo $AfId;?>" id="OM_<?echo $AfId;?>" value="<? echo $Marks; ?>" />
                </tr>
        <?
            }

            if($CheckPartType=='IN' and MARKS_FAIL_LEVEL=='SUBJECT')
            {
                $QueryCond="ExmSrNo<='$ExmSrNo'";
            }
            elseif($CheckPartType=='EX' and MARKS_FAIL_LEVEL=='SUBJECT')
            {
                $QueryCond="ExmId='$ExmId'";
            }
            elseif(MARKS_FAIL_LEVEL=='HEAD')
            {
                $QueryCond="ExmSrNo='$ExmSrNo'";
            }
            else
			{
				$QueryCond="ExmId='$ExmId'";
			}

            $PrevMarksFound="False";
            $TableName = " CtStuMarksMaster ";
            $RevalCond = " and EntryFlag='E'";
            if($RevalMode=='Reval')
            {
                $RevalCond = " and IsReval='1'";
                $TableName = " CtStuMarksMasterPostReval ";
            }
            
            $SqlObtMarks="select MarksId, ExmSrNo, ObtMarks, RgNo, PassFailStat, EntryFlag from $TableName where $QueryCond and EmId='$EmId' and EsId='$sel_subject' and ChildEsId='$ChildEsId' and RgNo in ( '" . implode($ArrMarkRgNo, "', '") . "' ) $RevalCond order by MarksId desc";
            $ResObtMarks=fexecute($SqlObtMarks);
            while($GetObtMarks=farray_fetch($ResObtMarks))
            {
                $StudRgNo=$GetObtMarks['RgNo'];
                if(!in_array($StudRgNo,$ArrMarksFetchedRgNo))
                {
                    $MarksId=$GetObtMarks['MarksId'];
                    $StudObtMarks=$GetObtMarks['ObtMarks'];
                    $StudExmSrNo=$GetObtMarks['ExmSrNo'];
                    $EntryFlag=$GetObtMarks['EntryFlag'];
                    $ArrMarksFetchedRgNo[]=$StudRgNo;
                    $IndexOfRgNo=array_search($StudRgNo,$ArrMarkRgNo);
                    $StudAfId=$ArrMarkAfId[$IndexOfRgNo];

                    ?>
                    <input type='hidden' name='HidRevalRgNo[]' id='HidRevalRgNo[]' value='<? echo $StudRgNo; ?>'>
                    <input type='hidden' name='HidRevalMkId[]' id='HidRevalMkId[]' value='<? echo $MarksId; ?>'>
                    <input type='hidden' name='HidEntryFlag[]' id='HidEntryFlag[]' value='<? echo $EntryFlag; ?>'>
                    <?

                    if($StudObtMarks=="-11.11" or $StudObtMarks=="-11")
                    {
                        $StudObtMarks="AB";
                    }

                    if($StudObtMarks=="-12")
                    {
                        $StudObtMarks="NA";
                    }

                    if($StudObtMarks=="-13")
                    {
                        $StudObtMarks="UF";
                    }

                    if(SHOW_MARKS_MODE=='INTEGER' and $StudObtMarks!='AB' and $StudObtMarks!='NA'  and $StudObtMarks!='UF')
                    {
                        $StudObtMarks=intval($StudObtMarks);
                    }

                    if($StudExmSrNo!=$ExmSrNo)
                    {
                        $PrevMarksFound="True";
                        ?>
                        <input type="hidden" name="HidPrevRgNo[]" id="HidPrevRgNo[]" value="<? echo $StudRgNo;?>">
                        <?
                    }
                    else 
                    {
                        ?>
                        <script>
                            <?
                                if($TId!='' and $StudObtMarks!='')
                                {
                                    ?>
                                    $("#<? echo 'OM_'.$StudAfId;?>").css({"color" : "transparent", "text-shadow" : " 0 0 8px #000"});
                                    $("#<? echo 'OM_'.$StudAfId;?>").attr("readonly",true);
                                    $("#<? echo 'OM_'.$StudAfId;?>").attr("hidden",true);
                                    <?
                                }
                            ?>
                            $("#<? echo 'OM_'.$StudAfId;?>").val("<? echo $StudObtMarks; ?>");
                        </script>
                        <?
                    }
                    ?>
                    <script>
                        <?
                            if($TId!='' and $StudObtMarks!='')
                            {
                                ?>
                                $("#<? echo 'M_'.$StudAfId;?>").css({"color" : "transparent", "text-shadow" : " 0 0 8px #000"});
                                $("#<? echo 'M_'.$StudAfId;?>").attr("readonly",true);
                           		$("#<? echo 'M_'.$StudAfId;?>").attr("hidden",true);
                                <?
                            }
                        ?>
                        $("#<? echo 'M_'.$StudAfId;?>").val("<? echo $StudObtMarks; ?>");
                    </script>
                    <?
                    if($EntryFlag<$GetWrkFlwPId)
                    {
                        ?><script>$("#<? echo 'Chk_'.$StudAfId;?>").hide();</script><?
                        ?><script>$("#<? echo 'Chk_'.$StudAfId;?>").val('');</script><?
                    }
                    elseif($EntryFlag=='E' or $EntryFlag>$GetWrkFlwPId)
                    {
                        ?><script>$("#<? echo 'Chk_'.$StudAfId;?>").attr("checked",true);</script><?
                    }
                    ?><script>$("#<? echo 'ApprovTxtBox'.$StudAfId;?>").text("Not Approved");</script><?
                    if($RevalMode=='Reval' and $EntryFlag=='E')
                    {
                        ?><script>$("#<? echo 'M_'.$StudAfId;?>").attr("readonly",true);</script><?
                        ?><script>$("#<? echo 'ApprovTxtBox'.$StudAfId;?>").text("Approved");</script><?
                    }
                }
            }

            if($PrevMarksFound=='True' and MARKS_FAIL_LEVEL=='SUBJECT')
            {
                new_alert('fa fa-check', 'SUCCESS', 'Dear User Please Click On Save Button To Save Marks, This Marks Fetched From Previous Examination...!', 'Green', 'close');
            }

            if($count==0)
            {
        ?>
                <tr>
                    <td style="text-align:center;color:red" colspan="5">No Records Found...!</td>
                </tr>
				<script>$("#btn_print").prop("disabled",true);$("#btn_print_blnk").prop("disabled",true);$("#btn_save").prop("disabled",true);</script>
        <?
            }
            else
            {
        ?>
                <script>$("#btn_print").prop("disabled",false);$("#btn_print_blnk").prop("disabled",false);$("#btn_save").prop("disabled",false);</script>
        <?
            }
        ?>
    </tbody>
</table>
<input type='hidden' name='page_href' id='page_href' value='<? echo $page; ?>'>
<?
if(!empty($perpageresult))
{
    ?> 
    <font style='color:red;font-weight:bold;float:right'>Note: Please Click On Save Button To Save Marks Before Moving To Next Page.</font>
    <br>
    <br>
    <div id="pagination"><? echo $perpageresult; ?></div> <?
}

if($RevalMode=='Reval'  and $GetOrderOfThisRole>1)
{
?>
    <script>$(".RevalMarksApprov").attr("readonly",true);</script>
    <script>$("#btn_save").val("Approve");</script>
<?
}

?><script>$("#btn_save").show();</script><?php
$SqlCheckHigherExam="select ShId, ShExmId from Schedules where ShExmId>$ExmId and ShEmId=$EmId limit 1";
$ResCheckHigherExam=fexecute($SqlCheckHigherExam);
while($GetCheckHigherExam=farray_fetch($ResCheckHigherExam)){
    extract($GetCheckHigherExam);
    // if($ShId!=''){
    //     new_alert('fa fa-check', 'WARNING', 'Marks Entry Disabled As Higher Examination <b>'.GetExmName($ShExmId).'</b> Is Already Available...!', 'Red', 'close','','','',$Element);
    //     ?><script>//$("#btn_save").hide();</script><?php
    // }
}
?>