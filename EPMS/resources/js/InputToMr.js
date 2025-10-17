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
        $(document).ready(function () {
            debugger;
            try {
                enableTyping(new Array('LastName','FirstName','MiddleName','MotherName'), new Array('LastNameMr','FirstNameMr','MiddleNameMr','MotherNameMr'), 'NAME', 'mr_in');
            }
            catch (err) { alert("CDN Error"); }
        });   