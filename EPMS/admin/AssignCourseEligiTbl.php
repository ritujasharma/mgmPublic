<? extract($_POST);
$Url="AssignCourseEligiSave.php";
$FormID="#AssiElg";
$ListRecPhpName="AssignCourseEligiTbl.php";
if(empty($EligiFac)){$EligiFac=$sel_faculty;}
if(empty($EligiCou)){$EligiCou=$sel_course; }
 $SnSrNo=GetSnSrNo($sel_session);
?>
<div class="panel panel-default">
    <div class="panel-body" style="background-color:#eeeeee;padding-bottom: 0px;padding-top: 0px;">
    <div class="row">
         <div class="col-md-2 form-group" id="DivFacultyS" style="float: right">
             <label>Faculty</label> <?
            $onclick='ajax_combo3("'.$Url.'","'.$FormID.'","#ListRecList","",".body_overlay","ListRecList");';
            $sql_faculty="select CfFacId, FcDesc from " . TABLE_FACULTY . " where CfFacId!='' $cond1 $condition";
            sel_property("EligiFac",$sql_faculty,"CfFacId","FcDesc", $EligiFac,"1",$required,$size,"form-control input-sm",$disabled,$onclick);?>
        </div>
        <div class="col-md-4 form-group" style="margin-top:25px;float: right">
            <input class="form-control input-sm" id="myInput" type="text" placeholder="Enter To Search...">
        </div>
     </div>
    </div>
</div>
<div class="col-md-6">
    <?php
    if($ActionTyp=='1'){ $lvlCond='2';}  if($ActionTyp=='2'){ $lvlCond='1';}

    $SqlCourses="select CfCoId, CoCode, CoName from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and IsElgDept='1' and CfCoId not in (SELECT distinct CoId FROM `CtElgCourseParent` where Level='$lvlCond' and SnNo='$sel_session' and SnSrNo='$SnSrNo' and FcId='$sel_faculty' ) and CfCoId not in (SELECT distinct CoId FROM `CtElgCourseParent` where Level='$ActionTyp' and SnNo='$sel_session' and SnSrNo='$SnSrNo' and FcId='$sel_faculty' and EntryTyp='2' )";
    $ResSqlCourses = fexecute($SqlCourses); 
    $CountSqlCourses = mysqli_num_rows($ResSqlCourses);  ?>
   
    <table id="myTable" class="table table-hover">
        <thead>
        <tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
            <th width="07%" style="padding-left:10px;">Sr.No.</th>
            <th width="68%" style="padding-left:10px;">Course Name</th>
            <th width="20%" style="text-align:center;">
            <input type="button" id="toggle1" value=" Select All "  onClick="do_this('assignCourse[]','toggle1');" class="btn btn-primary btn-xs" style="width:100px;font-color: white"/></th>
        </tr> 
        </thead>
        <tbody><?
        $m_count1='1';//unset($assignCourse);
        //$SqlChkCou="select CoId from CtElgCourseParent where SnNo='$sel_session' and SnSrNo='$SnSrNo' and FcId='$sel_faculty' and BrId='$brid' and Level='$ActionTyp'  and CoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and IsExamDept='1') ";
        $SqlChkCou="select p.CoId from CtElgCourseParent as p join CtElgCourseChild as c on p.ElgId=c.ElgId where p.SnNo='$sel_session' and p.SnSrNo='$SnSrNo' and p.FcId='$sel_faculty' and p.BrId='$brid' and p.Level='$ActionTyp'  and p.CoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and IsElgDept='1') and c.FcId='$EligiFac' and p.EntryTyp='1'";
        $ResChkCou = fexecute($SqlChkCou); unset($CfCoIdArr);
        while($DataChkCou=farray_fetch($ResChkCou))
        {
            $CfCoIdArr[]=$DataChkCou['CoId'];
        }
        
        while($DataSqlCourses=farray_fetch($ResSqlCourses))
        {
            $CfCoId=$DataSqlCourses['CfCoId'];
            $CoName=$DataSqlCourses['CoName'];?>
            <tr>
                <td width="07%" style="padding-left:10px;"><?php echo $m_count1++; ?></td>
                <td width="68%" style="padding-left:10px;"><?php echo $CoName; ?></td>
                <td width="20%" style="text-align:center;">
                    <input type="checkbox" name="assignCourse[]" value="<?php echo $CfCoId;?>"<?php if (in_array ($CfCoId,$CfCoIdArr)){ echo "checked"; }?>/>
                </td>
                <input type="hidden" name="HidParentCoId[]" id="HidParentCoId[]" value="<? echo $CfCoId; ?>">
            </tr><?
        } 
        ?>
        </tbody>
    </table>
</div>

<div class="col-md-6">
    
    <table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th width="7%" style="text-align:center">Sr No.</th>
            <!-- <th width="10%">Course Code</th> -->
            <th width="60%">Course Name</th>
            <th width="15%" style="text-align:center">
                <input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="do_this('ChkId[]','toggle');" />

            </th>
        </tr>
    </thead>
    <tbody id="myTableBody">
        <?
       
        //$ElgId=get_val("select ElgId from CtElgCourseParent where SnNo='$sel_session' and SnSrNo='$SnSrNo' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$brid' and Level='$ActionTyp' limit 1","ElgId");
        unset($ArrCoId);unset($ArrBrId);
        foreach ($CfCoIdArr as $key => $sel_course) 
        {
            
            $ElgId=get_val("select ElgId from CtElgCourseParent where SnNo='$sel_session' and SnSrNo='$SnSrNo' and FcId='$sel_faculty' and BrId='$brid' and Level='$ActionTyp' and CoId='$sel_course' and EntryTyp='1' limit 1","ElgId");
            ?><input type="hidden" name="HiddenElgId[]" id="HiddenElgId[]" value="<? echo $ElgId; ?>"><?
            $sqlCourse="select CoId,BrId from CtElgCourseChild where ElgId='$ElgId'";
            $ResCourse=fexecute($sqlCourse); 
            while($Cou=farray_fetch($ResCourse))
            {  $ArrCoId[]=$Cou['CoId']; $ArrBrId[]=$Cou['BrId'];}
            
            if($ActionTyp=='1'){ $lvlCond='2';}  if($ActionTyp=='2'){ $lvlCond='1';}
            $sqlval="select ElgId from CtElgCourseParent where SnNo='$sel_session' and SnSrNo='$SnSrNo' and FcId='$sel_faculty' and CoId='$sel_course' and Level='$lvlCond' and EntryTyp='1'";
            $Resval=fexecute($sqlval);unset($ArrValCou);
            while($val=farray_fetch($Resval))
            {  
                $valElgId=$val['ElgId'];
                $sqlvalco="select CoId from CtElgCourseChild where ElgId='$valElgId'";
                $Resvalco=fexecute($sqlvalco);
                while($valco=farray_fetch($Resvalco))
                {
                    $ArrValCou[]=$valco['CoId'];
                } 

            }

        }
        
        $ImpoldeArrValCou='"'.implode('","',$ArrValCou ).'"';
        
        $sql="select CfCoId, CoName,CoCode from " . TABLE_COURSES . " where CfFcId='$EligiFac' and CfCoId not in ($ImpoldeArrValCou) and IsElgDept='1'";
        $ressql=fexecute($sql);
        $m_cnt=0;
        while($rows=farray_fetch($ressql))
        {
           extract($rows);

           if($ActionTyp=='1')
           {?>
                <tr>
                    <td style="text-align:center"><? echo ++$m_cnt;?></td>
                    <td><? echo $CoName;?></td>
                    <td style="text-align:center">
                        <input type="checkbox" name="ChkId[]" id="<?echo "111".$CfCoId;?>" value="<?php echo $CfCoId;?>" <? if(in_array($CfCoId,$ArrCoId)){?> checked <?}?> onclick="return checkthis(<?echo '111'.$CfCoId;?>, <?echo $CfCoId;?>);">
                    </td>
                    <input type="hidden" name="HidChildCoId[]" id="HidChildCoId[]" value="<? echo $CfCoId; ?>">
                </tr><?
            }
            if($ActionTyp=='2')
            {
                //$ImpoldeCfCoIdArr='"'.implode('","',$CfCoIdArr ).'"';
                 $sql_branch="select CfBrId, branch_name from " . TABLE_BRANCH . " where CfCoId='$CfCoId' and CfCoId!=''";
               //echo  $sql_branch="select CfBrId, branch_name from " . TABLE_BRANCH . " where CfCoId in ($ImpoldeCfCoIdArr) and CfCoId!=''";
              
                $res_branch=fexecute($sql_branch);
                while($branch=farray_fetch($res_branch))
                {
                   extract($branch);
                    $co_name=$CoName. ' ( ' .$branch_name. ' ) ';
                   ?>
                    <tr>
                        <td style="text-align:center"><? echo ++$m_cnt;?></td>
                       <!--  <td><? echo $CoCode;?></td> -->
                        <td><? echo $co_name;?></td>
                        <td style="text-align:center">
                            <input type="checkbox" name="ChkId[]" id="<?echo "111".$CfBrId;?>" value="<?php echo $CfBrId;?>" <? if(in_array($CfBrId,$ArrBrId)){?> checked <?}?> onclick="return checkthis(<?echo '111'.$CfBrId;?>, <?echo $CfBrId;?>);">
                             <input type="hidden" name="HidCoId[]" value="<? echo $CfCoId;?>">
                        </td>
                    </tr><?

                }
            }?>

            <?

        }
        ?>
    </tbody>
    </table>
</div>
