function getWeather() {
    var city = document.getElementById("city").value;

    if(city === "") {
        alert("Please enter city name");
        return;
    }

    var xhr = new XMLHttpRequest();
    xhr.open("GET", "weather.php?city=" + city, true);

    xhr.onload = function() {
        if(this.status == 200) {
            document.getElementById("result").innerHTML = this.responseText;
        }
    };

    xhr.send();
}
