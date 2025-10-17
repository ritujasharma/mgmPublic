<? 
$CgId_sess=$_SESSION['CgId'];
if ($CgId_sess) {
	$College_name=get_val("select CgName from Colleges where CgId='$CgId_sess' limit 1","CgName");
	$cond="and CgId='$CgId_sess'";
}
$CgId_arr=$_REQUEST['CgId_arr'];
?>
<style>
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
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}

</style>

    <div class="table-responsive" style="border:0px;">
    <table class="table table-hover" id="mytable">
    <thead>
    <tr>
        <th width="4%">Sr. No.</th>
        <th width="28%">Full Name of The Teacher</th>
        <th width="5%" style="text-align: center;">Mobile</th>
        <th width="5%">E-mail</th>
        <th width="3%" style="text-align:center">Age</th>
        <th width="5%" style="text-align:center"> 
            <input type="button" style="width:80px;" id="TeacherIdArr" value="Select" class="btn btn-primary btn-xs"  style="padding-top:0px;padding-bottom:0px;" data-toggle="tooltip" data-placement="top" title="Select One CheckBox At a Time" /><!-- onClick="do_this();" -->
        </th>
    </tr>
    </thead>
<?

foreach ($CgId_arr as $key => $value) 
{
    $sql="select * From TeacherProfile where CfFacId='$AcadSelFaculty' and IsRelieved='0' and TeacherId in(select TeacherId from TeacherAcad where AcadCourse='$AcadCourse' and AcadDeptLvl='$sel_level' and CurrAcadTeachSub='$sel_subject' ) and CgId='$value'";
    $sql_res=fexecute($sql);
    $Count=fnum_rows($sql_res);
    if($Count>0)
    {
        while ($data=farray_fetch($sql_res)) 
        {
            extract($data);
            $CrntDesig1=get_val("select DesigId from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='$sel_level' and CgId='$CgId' order by Id DESC limit 1","DesigId");
            $JoinDat=get_val("select DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='$sel_level' and CgId='$CgId' order by Id DESC limit 1","DtOfJoin");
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
            
            $College_name=get_val("select CgName from Colleges where CgId='$value' limit 1","CgName");
            echo "<tr><td width='4%'>".++$count."</td><td width='28%'>".$FullName." ".$MiddleName." ".$LastName."</td>";?>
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
                    
                }
            ?>

            
            <? 
                
                unset($Arr_ExpLvlUg);
                unset($ArrExpDesigUg);
                unset($ArrApprovedIdUg);
                unset($ArrCrntDesigUg);
                unset($ArrJoinDateUg);
                $ArrApprovedIdUg=['1','3','4'];
                $Sql_Exp="select distinct(ExpDesig) from TeacherExp where TeacherId='$TeacherId' and ExpLvl='2' and ExpIsAppr in ( '" . implode($ArrApprovedIdUg, "', '") . "' )";
                $Res_Exp=fexecute($Sql_Exp);
                while ($Exp=farray_fetch($Res_Exp)) 
                {
                    extract($Exp);
                    $ArrExpDesigUg[]=$ExpDesig; 
                }
                $CrntDesig=get_val("select DesigId from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='2' and CgId='$CgId' order by Id DESC limit 1","DesigId");
                $JoinDate=get_val("select DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='2' and CgId='$CgId' order by Id DESC limit 1","DtOfJoin");
                $Arr_ExpLvlUg=['2'];
                $ArrCrntDesigUg[]=$CrntDesig;
                $ArrJoinDateUg[]=$JoinDate;
                $total_exp_ug=CalculateExperience($TeacherId,$Arr_ExpLvlUg,$ArrExpDesigUg,$ArrApprovedIdUg,$ArrCrntDesigUg,$ArrJoinDateUg);
                //echo $total_exp_ug; 
            ?>
            
            
            <? 
                unset($Arr_ExpLvlPg);
                unset($ArrExpDesigPg);
                unset($ArrApprovedIdPg);
                unset($ArrCrntDesigPg);
                unset($ArrJoinDatePg);
                $ArrApprovedIdPg=['1','3','4'];
                $Sql_Exp="select distinct(ExpDesig) from TeacherExp where TeacherId='$TeacherId' and ExpLvl='3' and ExpIsAppr in ( '" . implode($ArrApprovedIdPg, "', '") . "' )";
                $Res_Exp=fexecute($Sql_Exp);
                while ($Exp=farray_fetch($Res_Exp)) 
                {
                    extract($Exp);
                    $ArrExpDesigPg[]=$ExpDesig; 
                }

                $CrntDesig=get_val("select DesigId from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='3' and CgId='$CgId' order by Id DESC limit 1","DesigId");
                $JoinDate=get_val("select DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='3' and CgId='$CgId' order by Id DESC limit 1","DtOfJoin");
                $Arr_ExpLvlPg=['3'];
                $ArrCrntDesigPg[]=$CrntDesig;
                $ArrJoinDatePg[]=$JoinDate;
                $total_exp_pg=CalculateExperience($TeacherId,$Arr_ExpLvlPg,$ArrExpDesigPg,$ArrApprovedIdPg,$ArrCrntDesigPg,$ArrJoinDatePg);
                //echo $total_exp_pg; 
                

            ?>
            
            <td width="5%" style="text-align:center"><?php echo $Mobile;?></td>
            <td width="5%" ><?php echo $EmailId;?></td>
            <td width="3%" align="center"><? echo $age; ?></td>
            <td width="5%" align="center">
                <input type="checkbox" onclick="return validation(<? echo $TId;?>);" value="<? echo $TId; ?>" name="TeacherIdCkhArr[]" id="CkhArr_<? echo $TId; ?>" class="example"></td>
            <input type="hidden" name="HidTchId[]" value="<? echo $TId; ?>">
        </tr><?  
        }
    }
}   ?></table>
    </div>
</div>

    