<div class="row" id="FeeHeads">
  <div class="col-md-12">
  <div class="wrap" align="center">
  <table id="myTable" class="table table-hover" style="margin-bottom:0px;">

	    

    <? 
    $SnSrNo=GetSnSrNo($m_sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);

    if($fees_type=="EL")
    {
         $query = "select * from CtFeeHeads where HeadType in ('$fees_type','LF') and HeadStat='1' order by HeadOrder asc";
    }
    elseif($fees_type=="CL")
    {
        $query = "select * from CtFeeHeads where HeadType in ('$fees_type','LF','ALF') and HeadStat='1' order by HeadOrder asc";
    }
    elseif($fees_type=="SL" || $fees_type=="RL" )
    {
        $query="SELECT distinct EsName,EsId,HeadId FROM ExamSub as e join CtFeeHeads as f  where e.EsEmId='$EmId' and e.EsStrId='$sel_branch' and f.HeadType='$fees_type' and EsType='S' and f.HeadStat='1' order by f.HeadOrder asc";
    }
    elseif($fees_type=="PL")
    {
        $query = "select * from CtFeeHeads where HeadType in ('$fees_type') and HeadStat='1' order by HeadOrder asc";
    } 
     

    
    $result =fexecute($query);
    $num_rows =mysqli_num_rows($result);
    if($num_rows > '0'){?>
        <tr style="background-color: grey;color: white">
        <td class="">No.</td>
        <?if($fees_type=="SL" || $fees_type=="RL"){?><td class="">Subjects</td><?}else{?>
        <td class="">Name</td><?}?>
        <td class="" align="center">Indian</td>
        <td class="" align="center">Foreigner</td>
        <?if($fees_type!="CL"){?><td class="">Student Type</td><?}?>
        
      </tr>

    <?    
    }
    $m_cnt=0;

    while($data =farray_fetch($result))
    { 
        $Id=$data['HeadId'];
        $HeadName=$data['HeadName'];
        $EsId=$data['EsId'];
        if($fees_type=="CL"){$EsId=$m_sub_cou;} 
        if($fees_type=="PL"){$EsId=$sel_subject; $CondCriteria=$SelPaper;}
       // ECHO "SELECT Id FROM `CtFeeMaster` where CfCoId='$m_sel_course' and StrId='$sel_branch' and EmId='$EmId' and EsId='$EsId' and FeeLvl='$fees_type' and FcId='$sel_faculty' and SnNo='$m_sel_session' and SnSrNo='$SnSrNo' and ExmId='$ExmId' and ExmSrNo='$ExmSrNo' and CondCriteria='$CondCriteria' limit 1";
        $FeeMasterId=get_val("SELECT Id FROM `CtFeeMaster` where CfCoId='$m_sel_course' and StrId='$sel_branch' and EmId='$EmId' and EsId='$EsId' and FeeLvl='$fees_type' and FcId='$sel_faculty' and SnNo='$m_sel_session' and SnSrNo='$SnSrNo' and ExmId='$ExmId' and ExmSrNo='$ExmSrNo' and CondCriteria='$CondCriteria' limit 1","Id");
    	if(empty($FeeMasterId)){    $mode="Add"; }else{ $mode="Edit"; }
        if($fees_type!="CL")
        {
          $student_type=get_val("select StuType from CtFeeMasterChild where FeeMasterId='$FeeMasterId' and HeadId='$Id' and FeeType='I' and FeeLvl='$fees_type' limit 1","StuType");
          $stu_type=$student_type;
          if(empty($HeadName)){$HeadName=$data['EsName'];}

        }
       
        $FoFees=get_val("select Fees from CtFeeMasterChild where FeeMasterId='$FeeMasterId' and HeadId='$Id' and FeeType='F' and FeeLvl='$fees_type' and StuType='$stu_type' limit 1","Fees");	
        $InFees=get_val("select Fees from CtFeeMasterChild where FeeMasterId='$FeeMasterId' and HeadId='$Id' and FeeType='I' and FeeLvl='$fees_type' and StuType='$stu_type' limit 1","Fees");	
         if(empty($FoFees)){ $FoFees='0';} 
         if(empty($InFees)){ $InFees='0';} 
        ?>
        <tr>
          <td ><? echo ++$m_cnt;?></td>
          <td ><? echo $HeadName;?></td>
          <td align="center">
            <input style="width:100px; height:20px;" type="text" name="InFees[]" id="<?echo $Id."_";?>I_fees" onkeyup='check_valid_num(this.value,"#<?echo $Id."_";?>I_fees");' value="<? echo $InFees;?>" required>
          </td>
          <td align="center">
            <input style="width:100px; height:20px;" type="text" name="FoFees[]" id="<?echo $Id."_";?>F_fees" onkeyup='check_valid_num(this.value,"#<?echo $Id."_";?>F_fees");' required value="<? echo $FoFees;?>">
          </td>
          <?
          if($fees_type!="CL")
          {?>
          <td width="12%" align="center">
              <select name="stu_type1[]">
                <option value="">Select</option>
                <option  value="R" <? if($student_type=="R"){ echo "Selected";} ?>>Regular</option>
                <option  value="X" <? if($student_type=="X"){ echo "Selected";} ?> >Repeater</option>
                <option  value="R,X" <? if($student_type=="R,X"){ echo "Selected";} ?> >Both Regular and Repeater</option>
              </select>
          </td>
          <?}?>

          <input type="hidden" name="HeadId[]" value="<? echo $Id;?>">
          <input type="hidden" name="SubjectId[]" value="<? echo $EsId;?>">
          
        </tr><?
    }?> <input type="hidden" name="mode" value="<? echo $mode;?>">

   </table>
</div>
</div>
</div></div>