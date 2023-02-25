<?php

echo "$.getJSON( "json.php", function( jsonObj ) {
		//*** loop
		$.each(jsonObj, function(i, item){
			marker = new google.maps.Marker({
			   position: new google.maps.LatLng(item.LAT, item.LNG),
			   map: maps,
			   title: item.LOC_NAME
			});

		  info = new google.maps.InfoWindow();

		  google.maps.event.addListener(marker, 'click', (function(marker, i) {
			return function() {
			  info.setContent(item.LOC_NAME);
			  info.open(maps, marker);
			}
		  })(marker, i));

		}); // loop

 });"
 ?>