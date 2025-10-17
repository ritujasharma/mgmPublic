<?
require_once ("shared/config.php");
require_once ("shared/funclib/func_fetch.php");
require_once ("shared/funclib/func_combobox.php");
require_once ("shared/funclib/func_alert.php");
require_once ("shared/combo.php");
require_once ("shared/ParamConfig.php");
require_once ("shared/CustomFunctions.php");
require_once ("shared/ApiFunctions.php");
extract($_POST);
if ($_REQUEST['spcl_value']=='Roll') 
{
    ?><script type="text/javascript">$("#EmId").val(""); </script><?
    $ChekEfRgId=get_Val("select Count(RgNo) as RgCount from icrregnforms where RgNo='$EfRgId' limit 1","RgCount");
    if ($ChekEfRgId=='0') 
    {
        $EfRgId = substr($EfRgId, 1);
        ?><!-- <input type="hidden" name="EfRgId" value="<? echo $EfRgId;?>"> --><? 
    }
    $EfRollNoCount=get_val("select Count(EfRollNo) as EfRollNoCount from ExamForms where EfRgId='$EfRgId' and EfRollNo='$EfRollNo' limit 1","EfRollNoCount");
    if ($EfRollNoCount=='0') 
    {
        new_alert('fa fa-warning', 'WARNING', 'Invalid Seat No...!', 'Red', 'close','','','',$HtmlEle);
        exit();
    }
}

if ($_REQUEST['spcl_value']=='Semester') 
{
    ?><script type="text/javascript">$("#EmId").val(""); </script><?
    select_exam("","","","form-control input-sm",""," and EmId in (select DISTINCT (EfEmId) from ExamForms where EfRgId='$EfRgId' and EfRollNo='$EfRollNo' ) ",'',"","","","1");
}
if($_REQUEST['spcl_value']=='DisplayRes')
{
    $ValidArray=['EfRgId','EfRollNo','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
    	if($$HtmlEle=='')
    	{
    		new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
    		exit();
    	}
    } 
    
    $GetEfIdSql="select EfId,EfSemeResult from ExamForms where EfRgId='$EfRgId' and EfRollNo='$EfRollNo' and EfEmId='$EmId' and ResProStat='1' order by EfId DESC";// limit 1
    $GetEfIdRes=fexecute($GetEfIdSql);
    $NumRows=mysqli_num_rows($GetEfIdRes);
    while($ExamFormData=farray_fetch($GetEfIdRes))
    {
        extract($ExamFormData);
        if($EfSemeResult!='P')
        {
            new_alert('fa fa-warning', 'WARNING', 'Result No Published...!', 'Red', 'close','','','','');exit();
        }
        /*else
        {
            new_alert('fa fa-warning', 'WARNING', 'Dear Candidate, Result is put on hold due to some reasons. Kindly contact to college...!', 'Red', 'close','','','','');exit();
        }*/
        ?><script>
            window.open("admin/ApprovMarkStatementBulk.php?A=<?echo base64_encode($EfId);?>&X=X",'_blank');
        </script><?
    }
    if($NumRows=="0")
    {
        new_alert('fa fa-warning', 'WARNING', 'Invalid PRN OR Seat No...!', 'Red', 'close','','','','');exit();
    }
}
?>