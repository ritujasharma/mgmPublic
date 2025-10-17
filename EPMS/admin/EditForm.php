

<?
$ShowHeader='1';
$ShowFooter='1';

 require_once("../shared/shared_files.php");

?>
<script type="text/javascript">
   
   function valAlphabetic(evt) {
       var charCode;
       var e = evt; 
       charCode = (e.which) ? e.which : event.keyCode;
       if (charCode >= 97 && charCode <= 122 || charCode >= 65 && charCode <= 90 || charCode == 8 || charCode == 32) {
           return true;
       }
       else {
           return false;
       }
   }
</script>
<!-- <script type="text/javascript">
   $(document).ready(function () {
       debugger;
       try {
           enableTyping(new Array('txt_lname_mar','txt_fname_mar','txt_mname_mar','txt_mothname_mar'), null, 'NAME', 'mr_in',false);
       }
       catch (err) { alert("CDN Error".err); }
   });
</script> -->
<?

if(PARAM_CONFIG_MODE=="MUHS")
{
	include 'stud_reg_form_muhs.php';
}
elseif(PARAM_CONFIG_MODE=="DACSTU")
{
	require('stud_reg_form_dacstu.php');
}
?>