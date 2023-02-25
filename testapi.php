<?php

   $ch = curl_init();
   curl_setopt($ch, CURLOPT_URL, "https://sheet.best/api/sheets/f2ba3293-50d8-448d-a54e-685b82e50fa2"); //paste api link
   curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
   $output = curl_exec($ch);
   curl_close($ch); 

   //change to array format
   $result = json_decode($output);

?>

<html>
<head>
  <title>Example GetData From Google Sheet.</title>
  <style>
	#data {
	  font-family: Arial, Helvetica, sans-serif;
	  border-collapse: collapse;
	  width: 100%;
	}

	#data td, #data th {
	  border: 1px solid #ddd;
	  padding: 8px;
	}

	#data tr:nth-child(even){background-color: #f2f2f2;}

	#data tr:hover {background-color: #ddd;}

	#data th {
	  padding-top: 12px;
	  padding-bottom: 12px;
	  text-align: left;
	  background-color: #04AA6D;
	  color: white;
	}

	h2{
	   text-align: center;
	}
  </style>
</head>
<body>
    <h2>Example Get Data From Google Sheet.</h2>
	<table id="data">
            <thead>
		<tr>
			<th>Fullname</th>
			<th>Gender</th>
			<th>Telephone</th>
			<th>Email</th>
		</tr>
		</thead>
		<tbody>
		<?php if(!empty($result)) : ?>
			<?php foreach($result as $key => $value): ?>
			<tr>
				<td><?php echo $value->Fullname; ?></td>
				<td><?php echo $value->Gender; ?></td>
				<td><?php echo $value->Telephone; ?></td>
				<td><?php echo $value->Email; ?></td>
			</tr>
			<?php endforeach; ?>
		<?php endif; ?>
	    </tbody>
        </table>
</body>
</html>
