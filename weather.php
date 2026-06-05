<?php

if(isset($_GET['city'])) {

    $city = $_GET['city'];
    $apiKey = "f5dd3a4e11d608220cc97192d4c108c8";
    $url = "http://api.openweathermap.org/data/2.5/weather?q=".$city."&appid=".$apiKey."&units=metric";

    $response = file_get_contents($url);
    $data = json_decode($response, true);

    if($data["cod"] == 200) {

        $xml = new SimpleXMLElement("<weather></weather>");
        $xml->addChild("city", $data["name"]);
        $xml->addChild("temperature", $data["main"]["temp"]);
        $xml->addChild("humidity", $data["main"]["humidity"]);
        $xml->addChild("description", $data["weather"][0]["description"]);

        $xml->asXML("weather.xml");

        echo "<h3>City: ".$data["name"]."</h3>";
        echo "Temperature: ".$data["main"]["temp"]." °C <br>";
        echo "Humidity: ".$data["main"]["humidity"]."% <br>";
        echo "Condition: ".$data["weather"][0]["description"];

    } else {
        echo "City not found!";
    }
}

?>
