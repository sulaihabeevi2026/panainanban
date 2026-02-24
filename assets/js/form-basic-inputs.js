/**
 * Form Basic Inputs
 */

'use strict';

(function () {
  // Indeterminate checkbox
  const checkbox = document.getElementById('defaultCheck2');
  checkbox.indeterminate = true;
})();


 function showSuggestions(str) {
        if (str.length == 0) {
        document.getElementById("suggestions").innerHTML = "";
          document.getElementById("phone").value = ""; // Clear phone
        // Optional: also clear name field if desired
         document.getElementById("name").value = "";
        return;
        }

         var xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function() {
        if (this.readyState == 4 && this.status === 200) {
            document.getElementById("suggestions").innerHTML = this.responseText;
        }
         };
        xhr.open("GET", "<?php echo base_url('staff/autocomplete'); ?>?q=" + encodeURIComponent(str), true);
         xhr.send();
          }

          function selectStaff(name, phone) {
           document.getElementById("name").value = name;
           document.getElementById("phone").value = phone;
           document.getElementById("suggestions").innerHTML = "";
            }