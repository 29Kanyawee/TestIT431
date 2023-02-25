<?php
curl_setopt($ch, CURLOPT_URL, "https://sheet.best/api/sheets/f2ba3293-50d8-448d-a54e-685b82e50fa2"); //paste api link

   $ch = curl_init();
   curl_setopt($ch, CURLOPT_URL,$dbarr[gsheet]); //paste api link
   curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
   $output = curl_exec($ch);
   curl_close($ch); 
   $result = json_decode($output);

?>

<html>
<head>
  <title>Example GetData From Google Sheet.</title>
  <style>
	#data {
	  font-family: Arial, Helvetica, sans-serif;
	  font-size: 12px;
	  border-collapse: collapse;
	  width: 60%;
	}

	#data td, #data th {
	  border: 1px solid #ddd;
	  padding: 5px;
	}

	#data tr:nth-child(even){background-color: #f2f2f2;}

	#data tr:hover {background-color: #ddd;}

	#data th {
	  padding-top: 12px;
	  padding-bottom: 12px;
	  text-align: center;
	  background-color: #3399CC;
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
			<th>เวลา</th>
			<th>PM1</th>
			<th>PM2_5</th>
			<th>PM10</th>
			<th>AQI</th>
			<th>อุณหภูมิ</th>
		</tr>
		</thead>
		<tbody>
		<?php if(!empty($result)) : ?>
			<?php foreach($result as $key => $value): ?>
			<tr>
				<td><?php echo $value->เวลา; ?></td>
				<td><?php echo $value->PM1; ?></td>
				<td><?php echo $value->PM2_5; ?></td>
				<td><?php echo $value->PM10; ?></td>
				<td><?php echo $value->AQI; ?></td>
				<td><?php echo $value->อุณหภูมิ; ?></td>
			</tr>
			<?php endforeach; ?>
			<tr>
				<td>ค่าเฉลี่ย</td>
				<td>3.57</td>
				<td>5.8</td>
				<td>6.1</td>
				<td>50</td>
				<td>27.9</td>
			</tr>
		<?php endif; ?>
	    </tbody>
        </table>
</body>
</html>
