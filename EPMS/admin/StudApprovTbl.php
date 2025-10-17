<style type="text/css">
table tr tr {
background-color:#d8d6d4;
}
table thead tr th
{
    text-align: center;
}
table tr th {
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
<table id="myTable" width="100%" class="table mytable table-hover table-bordered">
    <thead>
        <th style="text-align:center">Sr. No.</th>
        <th style="text-align:center">PRNo.</th>
        <th >Name of the Student</th>
        <th style="text-align:center">Mobile</th>
        <th style="text-align:center">Email</th>
        <th style="text-align:center">Gender</th>
        <th >Birth Date</th>
        <th >Admission Date</th>
        <th >Branch</th>
        <th >Domicile State</th>
        <th >Student Category</th>
        <th >Admitted Category</th>
        <th >Eligibility</th>
    </thead>
    <tbody>
        <?php 
        if($_SESSION['CgId']!='')
        {
            $sel_college=$_SESSION['CgId'];
            $CgName=$_SESSION['CgName'];
        }
        $ArrGender=array("M"=>"Male","F"=>"Female","T"=>"TransGender");
        $CfApprovStat="CfApprovStat='H'";
        $SqlCategory="select CatCode,CatId from ". TABLE_CATEMASTER ."";
        $ResSqlCategory=fexecute($SqlCategory);
        $ArrCategory=array();
        while($CategoryData=farray_fetch($ResSqlCategory))
        {
            extract($CategoryData);
            $ArrCategory[$CatId]=$CatCode;
        }
        $SqlState="Select StateName,StateId from " . TABLE_STATE . " where StateId in(select distinct CfState from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session' and CfCoId='$m_sel_course' and CgId='$sel_college' and $CfApprovStat)";
        $ResSqlState=fexecute($SqlState);
        $ArrState=array();
        while($StateData=farray_fetch($ResSqlState))
        {
            extract($StateData);
            $ArrState[$StateId]=$StateName;
        }
        $sql="select RgNo,FormNo,Name,Father,CfLastName,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date, CfAdmiDate, CfQuotaId,CfState,Branch,CfIsProv,EMail,Mobile from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session' and CfCoId='$m_sel_course' and CgId='$sel_college' and EmId='$EmId' and Branch in (select branch_code from branch where CfBrId='$sel_branch') and  $CfApprovStat";
        $result=fexecute($sql);
        $count=0;
        while($fetch=farray_fetch($result))
        {
            extract($fetch);
            if(!empty($CfAdmiDate)){$admi_date = date("d-m-Y", strtotime($CfAdmiDate));}
            if(!empty($BirthDate)){ $stu_dob1 = date("d-m-Y", strtotime($BirthDate)); }
            $PROV_PRN_IDENTIFIER='';
            if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
            {
                $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
            }
            if($CfIsProv=='Y')
            {
                $CfIsProv='Provisional';
            }
            elseif($CfIsProv=='N')
            {
                $CfIsProv='Permanent';
            }
            ?>
            <tr>
                <td align="center"><?php echo ++$count;?></td>
                <td align="center"><?php echo $PROV_PRN_IDENTIFIER.$RgNo;?></td>
                <td ><?php echo $CfLastName.' '. $Name .' '.$Father; ?></td>
                <td align="center"><?php echo $Mobile;?></td>
                <td align="center"><?php echo $EMail;?></td>
                <td align="center"><?php echo $ArrGender[$Sex];?></td>
                <td ><?php echo $stu_dob1; ?></td>
                <td ><?php echo $admi_date; ?></td>
                <td ><?php echo $Branch; ?></td>
                <td ><?php echo $ArrState[$CfState]; ?></td>
                <td ><?php echo $ArrCategory[$Caste]; ?></td>
                <td ><?php echo $ArrCategory[$Caste]; ?></td>
                <td ><?php echo $CfIsProv; ?></td>
            </tr>
            <?			
        }
        if($count==0)
        {
            ?><tr><td style="text-align:center;color:red" colspan="11">No Records Found...!</td></tr>
            <script>$("#btn_print").prop("disabled", true);</script>
            <?
        }
        ?>
    </tbody>
</table>