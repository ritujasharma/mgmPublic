<?
ob_start(); 
require("../shared/shared_files.php");
if ($_SESSION['CgId']!='') 
{
	$sel_college=$_SESSION['CgId'];
}
$sub_name=get_val("select EsName from " . TABLE_ACADSUB ." where CfFacId='$sel_faculty' and CfCoId='$sel_course' and DeptLvl='$sel_level' and DeptId='$sel_dept' and Id='$sel_subject' limit 1","EsName");
$ArrCtCourseLvl=['2','3','5'];
$ArrSubId=array_filter(explode("|", $sel_subject));
$ArrCgId=array_filter(explode("|", $sel_college));

	// Subject Wise Teacher List...
	$ArrOne=$ArrSubId;
    $ArrTwo=$ArrCgId;
    $MainLabel="Subject Name";
	$SubLabel="College Name";

$ArrCoLvl=array_filter(explode("|", $sel_level));//7-7-2020
$CntCoLvl=sizeof($ArrCoLvl); // $ArrCoLvl

unset($TempArrCoLvlId); unset($TempArrCoLvlId);
$SqlLevelName="select LevelName,LevelId from CtCourseLevel where LevelId in  ( '" . implode($ArrCoLvl, "', '") . "' )";
$ResLevel=fexecute($SqlLevelName);
while ($DataLevel=farray_fetch($ResLevel)) 
{
	$TempArrCoLvlName[]=$DataLevel['LevelName'];
	$TempArrCoLvlId[]=$DataLevel['LevelId'];
}

$SqlAcadCoId="select distinct(CfCoId) from CtAcadSub where Id in  ( '" . implode($ArrSubId, "', '") . "' )";
$ResAcad=fexecute($SqlAcadCoId);//unset($ArrCoIdN);
while ($AcadData=farray_fetch($ResAcad)) 
{
	$ArrCoIdN=$AcadData['CfCoId'];
	if (count($ArrSubId) > '1') 
	{
		$GetSubId="select distinct(CurrAcadTeachSub) from TeacherAcad where AcadCourse='$ArrCoIdN'";
		$ResSub=fexecute($GetSubId);//unset($ArrCurrAcadSub);
		while ($DataSub=farray_fetch($ResSub)) 
		{
			$ArrCurrAcadSub[]=$DataSub['CurrAcadTeachSub'];
		}
	}
	elseif($sel_subject!='')
	{
		$ArrCurrAcadSub=$ArrSubId;
	}
}

$ArrForCgId=array();
$ArrForCgName=array();
$ArrForSubId=array();
$ArrForSubName=array();

$SqlCtPostMaster="select PostName,PostId from CtPostMaster ";
$ResSqlCtPostMaster=fexecute($SqlCtPostMaster);
unset($ArrPostName); unset($ArrPostId);
while ($DataResSqlCtPostMaster=farray_fetch($ResSqlCtPostMaster)) 
{
	$ArrPostName[]=$DataResSqlCtPostMaster['PostName'];
	$ArrPostId[]=$DataResSqlCtPostMaster['PostId'];
}

//$AppointName=get_val("select AptName from CtAppointMaster where AptId='$AppointStat' limit 1","AptName");

$SqlCtAppointMaster="select AptName,AptId from CtAppointMaster";
$ResCtAppointMaster=fexecute($SqlCtAppointMaster);
unset($ArrAptName); unset($ArrAptId);
while ($DataResCtAppointMaster=farray_fetch($ResCtAppointMaster)) 
{
	$ArrAptName[]=$DataResCtAppointMaster['AptName'];
	$ArrAptId[]=$DataResCtAppointMaster['AptId'];
}

//$CategoryName=get_val("select CdDesc from codes where CdType='CS' and CdId='$Category' limit 1","CdDesc");
$Sqlcodes="select CdDesc,CdId from codes where CdType='CS'";
$Rescodes=fexecute($Sqlcodes);
unset($ArrCdDesc); unset($ArrCdId);
while ($DataRescodes=farray_fetch($Rescodes)) 
{
	$ArrCdDesc[]=$DataRescodes['CdDesc'];
	$ArrCdId[]=$DataRescodes['CdId'];
}


$SqlCtDesigMaster="select DesName,DesId from CtDesigMaster";
$ResultCtDesigMaster=fexecute($SqlCtDesigMaster);
 unset($ArrMasterDesId); unset($ArrMasterDesName); 
while($RowResultCtDesigMaster=farray_fetch($ResultCtDesigMaster))
{
	$ArrMasterDesId[]=$RowResultCtDesigMaster['DesId'];
	$ArrMasterDesName[]=$RowResultCtDesigMaster['DesName'];
}

$ArrMaster1CoId=array_filter(explode("|", $sel_course));
$SqlCourses="select CoName,CoCode from Courses where EntryStat='1' ";
$ResultSqlCourses=fexecute($SqlCourses);
unset($ArrMasterCoName); unset($ArrMasterCoCode); 
while($RowResultSqlCourses=farray_fetch($ResultSqlCourses))
{
	$ArrMasterCoName[]=$RowResultSqlCourses['CoName'];
	$ArrMasterCoCode[]=$RowResultSqlCourses['CoCode'];
}

?>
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
</style>
<div class="col-md-12 abc">
<?
    foreach ($ArrOne as $SingleCgId => $ArrOneValue) 
	{
		
		//foreach ($ArrCurrAcadSub as $Subkey => $Subvalue) 
		foreach ($ArrTwo as $Subkey => $ArrTwoValue) 
		{
            $CgIdvalue=$ArrTwoValue;
			$Subvalue=$ArrOneValue;
            
           $Sql="select * From TeacherProfile where CfFacId='$sel_faculty' and IsRelieved='0' and TeacherId in(select TeacherId from TeacherExp where ExpTeachSub='$Subvalue' ) and CgId='$CgIdvalue'";
           //$Sql="select * From TeacherProfile where CfFacId='$sel_faculty' and IsRelieved='0' and TeacherId in(select TeacherId from TeacherAcad where CurrAcadTeachSub='$Subvalue' ) and CgId='$CgIdvalue'";
            $Result=fexecute($Sql);
            //$count=0;
            $cnt=fnum_rows($Result);
            if($cnt > 0)
            {
                if (in_array($CgIdvalue, $ArrForCgId)) 
                {
                    $SubName=$ArrForCgName[array_search($CgIdvalue, $ArrForCgId)];
                }
                else
                {
                    $SubName=get_val("select CgName from Colleges where CgId='$CgIdvalue' limit 1","CgName");
                    $ArrForCgName[]=$SubName;
                    $ArrForCgId[]=$CgIdvalue;
                }
                
                if (in_array($Subvalue, $ArrForSubId)) 
                {
                    $MainName=$ArrForSubName[array_search($Subvalue, $ArrForSubId)];
                }
                else
                {
                    $MainName=get_val("select EsName from CtAcadSub where Id='$Subvalue' limit 1","EsName");
                    $ArrForSubName[]=$MainName;
                    $ArrForSubId[]=$Subvalue;
                }	
                ?>
                <div><p><b><? 
                    $MainNameForSubjectNColg=$MainName;
                    $SubMainNameForSubjectNColg= $SubName;
                ?>
                <div> 
                    <p><b>
                        <?
                        echo $MainLabel." : ".$MainNameForSubjectNColg; ?>
                        </b>
                    </p>
                </div>
                <div class="table-responsive">
                    <table id="myTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th style="text-align:center">Sr No.</th>
                                <th>Name Of College</th>
                                <th>Full Name of The Teacher </th>
                                <th>Subject Name</th>
                                <th>Current Post</th>
                                <th colspan='3'>Qualification (UG, PG & Super Spl)</th>
                                <th colspan='2'>Total Teaching Approved Experience</th>
                                <th>Deparment</th>
                                <th>Mobile</th><th>E-mail</th><th>Age</th>
                                <th>Aadhaar Number</th><th>DOB</th>

                                <!-- <th style="text-align:center">Sr No.</th>
                                <th>Name Of College</th>
                                <th>Full Name of The Teacher </th>
                                <th colspan='3'>Qualification (UG, PG)</th>
                                <th colspan='2'>Total Exp UG and PG</th>
                                <th>Department</th>
                                <th>Subject Name</th>
                                <th>Designation</th>
                                <th>Mobile</th>
                                <th>E-mail</th>
                                <th>Age</th>
                                <th>Aadhaar Number</th>
                                <th>DOB</th> -->
                            </tr>
                            <tr>
                                <th></th><th></th><th></th><th></th><th></th><th>UG</th><th>PG</th><th>Superspeciality</th><th>UG</th><th>PG</th><th></th><th></th><th></th><th></th><th></th><th></th>
                                            <!-- <th>Remarks (If debarred, specify) (Yes/No)</th> -->
                                        <!--  <th style="text-align:center">Action</th> -->
                            </tr>
                        </thead>
                        <tbody id="myTableBody" ><?
                                $CrntPost=''; $AppointStat=''; $ApprovStat=''; $ApprovLetr=''; $ApprovDate=''; $PgApprov=''; $RecogLetr=''; $RecogDate='';
                                while($Row=farray_fetch($Result))
                                {
                                    extract($Row);
                                    //$CrntDesig1=get_val("select DesigId from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='$sel_level' and CgId='$CgIdvalue' order by Id DESC limit 1","DesigId");
                                    //$CrntDesig1=get_val("select DesigId from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId in  ( '" . implode($ArrCoLvl, "', '") . "' ) and CgId='$CgIdvalue' order by Id DESC limit 1","DesigId");
                                    $CrntDesig1=get_val("select ExpDesig from ". TABLE_TEXP ." where TeacherId='$TeacherId' order by Id DESC limit 1","ExpDesig");
                                    $JoinDat=get_val("select DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='$sel_level' and CgId='$CgIdvalue' order by Id DESC limit 1","DtOfJoin");
                                    if ($JoinDat!='0000-00-00' and $JoinDat!="") {
                                        
                                        $JoinD=date("d-m-Y", strtotime($JoinDat));
                                    }else{ $JoinD=""; }
                                    $AppointStat=get_val("select AppointStat from TeacherAcad where TeacherId='$TeacherId' limit 1","AppointStat"); 
                                    $AptName=get_val("select AptName from CtAppointMaster where AptId='$AppointStat' limit 1","AptName");
                                    //$TotExp=get_val("select TotExp from TeacherAcad where TeacherId='$TeacherId'  limit 1","TotExp");
                                    $QualPasYr=get_val("select QualPasYr from TeacherQual where TeacherId='$TeacherId'  limit 1","QualPasYr");
                                    $Qual=get_val("select Qual from TeacherQual where TeacherId='$TeacherId'  limit 1","Qual");
                                    $Qualfica=get_val("select CoName from Courses where CoCode='$Qual' limit 1","CoName");
                                    if ($sel_level=='2') {
                                        $approv="UgApprov";
                                    }elseif ($sel_level=='3') {
                                        $approv="PgApprov";
                                        $CntCouRecog=get_val("select CntCouRecog from TeacherAcad where TeacherId='$TeacherId' limit 1","CntCouRecog");
                                        $PgGuide=get_val("select PgGuide from TeacherAcad where TeacherId='$TeacherId' limit 1","PgGuide");
                                    }
                                    $PgApprov=get_val("select $approv from TeacherAcad where TeacherId='$TeacherId' limit 1",$approv);
                                    if ($PgApprov==1 or $PgApprov==3 or $PgApprov==4 or $CntCouRecog==1 or $PgGuide==1) {
                                        $PgApprov="Yes";
                                        $CntCouRecog="Yes";
                                        $PgGuide="Yes";
                                    }else{
                                        $PgApprov="No";
                                        $CntCouRecog="No";
                                        $PgGuide="No";
                                    }
                                    $sql_pre="select * from TeacherExp where TeacherId='$TeacherId'";
                                    unset($Arr_ExpLvl);unset($Arr_ExpDesig);unset($Arr_ExpIsAppr);
                                    $res_pre=fexecute($sql_pre);
                                    while ($data_pre=farray_fetch($res_pre)) 
                                    {
                                        $TeacherId=$data_pre['TeacherId'];
                                        $muhs_apr=$data_pre['ExpIsAppr'];
                                        if ($muhs_apr=='1' or $muhs_apr=='3' or $muhs_apr=='4') 
                                        {
                                            $Arr_ExpLvl[]=$data_pre['ExpLvl'];
                                            $Arr_ExpDesig[]=$data_pre['ExpDesig'];
                                            $Arr_ExpIsAppr[]=$data_pre['ExpIsAppr'];
                                        }
                                    }
                                    //Create a DateTime object using the user's date of birth.
                                    $age="";
                                    if ($Dob!='0000-00-00' and $Dob!="") 
                                    {
                                        $dob = new DateTime($Dob);    
                                        //We need to compare the user's date of birth with today's date.
                                        $now = new DateTime();
                                        
                                        //Calculate the time difference between the two dates.
                                        $difference = $now->diff($dob);
                                    
                                        //Get the difference in years, as we are looking for the user's age.
                                        $age = $difference->y;
                                    }
                                    
                                    $sub_name=get_val("select EsName from " . TABLE_ACADSUB ." where CfFacId='$sel_faculty' and Id='$Subvalue' limit 1","EsName");
                                    $College_name=get_val("select CgName from Colleges where CgId='$CgIdvalue' limit 1","CgName");
                                    echo "<tr><td>".++$count."</td>
                                    <td>".$College_name."</td><td>".$FullName." ".$MiddleName." ".$LastName."</td>";?>
                                    <td><? echo $sub_name; ?></td>
                                    <td><? echo $CrntDesigname=get_val("select DesName from CtDesigMaster where DesId='$CrntDesig1' limit 1","DesName");?>   
                                    </td>
                        
                                    <? 
                                        foreach($ArrCtCourseLvl as $CourseLvl)
                                        {
                                            $Id=''; $Qual=''; $QualPasYr='';
                                            $Sql="select Id, Qual, QualPasYr from TeacherQual where QualType='$CourseLvl' and TeacherId='$TeacherId' limit 1";
                                            $Res=fexecute($Sql);
                                            $Data=farray_fetch($Res);
                                            extract($Data);
                                            if($Id!='')
                                            {
                                                $CoName=get_val("select CoName from Courses where CoCode='$Qual' limit 1","CoName");
                                                $Qualification=$CoName." (".$QualPasYr.")";
                                            }
                                            else
                                            {
                                            $Qualification='NA'; 
                                            }
                                            ?> <td><? echo $Qualification; ?></td> <?
                                        }
                                    ?>
                                    <td>
                                    <? 
                                        $ArrlvlUG=['2'];
                                        unset($Arr_ExpTot); unset($ArrYrs); unset($ArrMnt); unset($ArrDay);unset($Arr_EExpTot);
                                         $Sql_Exp="select Id,ExpTot from TeacherExp where TeacherId='$TeacherId' and ExpLvl  in ( '" . implode($ArrlvlUG, "', '") . "' )";
                                        $Res_Exp=fexecute($Sql_Exp);
                                        while ($Exp=farray_fetch($Res_Exp)) 
                                        {
                                            extract($Exp);
                                            $Arr_EId[]=$Id;
                                            $EExpTot=$ExpTot;
                                            unset($ArrYrs);
                                            $EExpTot=str_replace("^","",$EExpTot);
                                            $EExpTot=str_replace("-","|",$EExpTot);
                                            $Arr_ExpTot=(explode("|",$EExpTot));
                                            $ArrYrs[]=$Arr_ExpTot[0];
                                            $ArrMnt[]=$Arr_ExpTot[1];
                                            $ArrDay[]=$Arr_ExpTot[2];
                                            $TotYr='';
                                            unset($TotYr);
                                            $TotYr=array_sum($ArrYrs);
                                            $TotMnt=array_sum($ArrMnt);
                                            $TotDay=array_sum($ArrDay);
    
                                            $Mnt=$TotMnt%12;
                                            $RemMnt=$TotMnt-$Mnt;
                                            $ExtYr=$RemMnt/12;
                                            $TotYr=$TotYr+$ExtYr;
                                            
                                            if($TotYr<10){ $TotYr="0".$TotYr; }
                                            if($Mnt<10){ $Mnt="0".$Mnt; }
                                            if($Days<10){ $Days="0".$Days; }
                                            
                                            $EExpTot=$TotYr." Y - ".$Mnt." M - ".$Days." D";
                                            $Arr_EExpTot[]=$EExpTot;
                                        }
                                        foreach($Arr_EId as $ekey => $evalue)
                                        {
                                            if($evalue!="")
                                            {
                                                echo $totug= $Arr_EExpTot[$ekey];
                                            }
                                            else
                                            {
                                                   echo $totug="NA";
                                            }
                                         }
                                    ?>
                                    </td>
                                    <td>
                                    <? 
                                       $ArrlvlPG=['3'];
                                       unset($Arr_ExpTot); unset($ArrYrs); unset($ArrMnt); unset($ArrDay);unset($Arr_EExpTot);
                                       $Sql_Exp="select Id,ExpTot from TeacherExp where TeacherId='$TeacherId' and ExpLvl  in ( '" . implode($ArrlvlPG, "', '") . "' )";
                                      $Res_Exp=fexecute($Sql_Exp);
                                      while ($Exp=farray_fetch($Res_Exp)) 
                                      {
                                          extract($Exp);
                                          $Arr_EId[]=$Id;
                                          $EExpTot=$ExpTot;
                                          unset($ArrYrs);
                                          $EExpTot=str_replace("^","",$EExpTot);
                                          $EExpTot=str_replace("-","|",$EExpTot);
                                          $Arr_ExpTot=(explode("|",$EExpTot));
                                          $ArrYrs[]=$Arr_ExpTot[0];
                                          $ArrMnt[]=$Arr_ExpTot[1];
                                          $ArrDay[]=$Arr_ExpTot[2];
                                          $TotYr='';
                                          unset($TotYr);
                                          $TotYr=array_sum($ArrYrs);
                                          $TotMnt=array_sum($ArrMnt);
                                          $TotDay=array_sum($ArrDay);
  
                                          $Mnt=$TotMnt%12;
                                          $RemMnt=$TotMnt-$Mnt;
                                          $ExtYr=$RemMnt/12;
                                          $TotYr=$TotYr+$ExtYr;
                                          
                                          if($TotYr<10){ $TotYr="0".$TotYr; }
                                          if($Mnt<10){ $Mnt="0".$Mnt; }
                                          if($Days<10){ $Days="0".$Days; }
                                          
                                          $EExpTot=$TotYr." Y - ".$Mnt." M - ".$Days." D";
                                          $Arr_EExpTot[]=$EExpTot;
                                      }
                                      foreach($Arr_EId as $ekey => $evalue)
                                      {
                                          if($evalue!="")
                                          {
                                              echo $totpg= $Arr_EExpTot[$ekey];
                                          }
                                          else
                                          {
                                                 echo $totpg="NA";
                                          }
                                      }
                                    ?>
                                    </td>
                                    <td>
                                        <?
                                        $ArrCoLvl=array_filter(explode("|", $sel_level));
                                        $condition=" DeptFac='$sel_faculty' and DeptUgPg in ( '" . implode($ArrCoLvl, "', '") . "' ) and DeptId='$sel_dept'";
                                        echo $DeptName=get_val("select DeptName from CtDeptMaster where $condition limit 1","DeptName");
                                       ?>
                                    </td>
                                    <td style="text-align:center"><?php echo $Mobile;?></td>
                                    <td ><?php echo $EmailId;?></td>
                                    <td align="center"><? echo $age; ?></td>
                                    <td><?echo $Aadhaar;?></td>
                                    <td><?echo date("d/m/Y", strtotime($Dob));?></td>
                                </tr><?  
                                }//while($Row=farray_fetch($Result))
                           ?>
                        </tbody>
                    </table>
                </div>
			<?
            }
        }
	}
?>
</div>
