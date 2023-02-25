<?php

   $ch = curl_init();
   curl_setopt($ch, CURLOPT_URL, "https://sheet.best/api/sheets/f2ba3293-50d8-448d-a54e-685b82e50fa2"); //paste api link
   curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
   $output = curl_exec($ch);
   curl_close($ch); 

   //change to array format
   $result = json_decode($output);

   print_r($result);

?>