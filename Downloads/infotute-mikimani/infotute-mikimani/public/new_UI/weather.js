$(document).ready(function(){
    var cityID = 1271476;
    var api_key = '91cdefb52ba0e89f30e3c3afcf67d01f';
    function weatherData(){
        fetch('https://api.openweathermap.org/data/2.5/weather?id=' + cityID+ '&appid=' + api_key)
        .then(function(resp) { return resp.json() }) // Convert data to json
        .then(function(data) {
           var celcius = Math.round(parseFloat(data.main.temp)-273.15);
        //    var description = data.weather[0].description;
           var weatherIcon = data.weather[0].icon;
           var url =  "http://openweathermap.org/img/w/" + weatherIcon + ".png";

           $('.temp').html(celcius + '&#8451;');
           $('.wicon').attr('src', url);
        });
    }
    weatherData();
    setInterval( weatherData,60000);
});
