<!DOCTYPE html>
<html>
<head>
<title>Live Delivery Tracking</title>
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY"></script>
<script>
function initMap() {
    const location = { lat: 14.5995, lng: 120.9842 }; // Sample PH location
    const map = new google.maps.Map(document.getElementById("map"), {
        zoom: 15,
        center: location,
    });
    new google.maps.Marker({
        position: location,
        map: map,
        title: "Delivery Rider"
    });
}
</script>
</head>
<body onload="initMap()">
<h2>🚚 Delivery Tracking</h2>
<div id="map" style="width:100%; height:400px;"></div>
</body>
</html>
