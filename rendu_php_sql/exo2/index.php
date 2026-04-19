<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <input type="text" name="city" id="city" placeholder="Entrer une ville"/>
    <button id="getWeather">Voir la méteo</button>
    <div id="weather"></div>
    <script type="text/javascript">
        document.getElementById('getWeather').addEventListener('click', () =>{
            const city = document.getElementById('city').value || 'Nice';
            const url = `librairie/src/test3.php?city=${city}`;
            fetch(url).then(response => {
                if (!response.ok){
                    throw new Error('Erreur de reseau ou API');
                }
                return response.json();
            }).then(data => {
                const Weatherdiv = document.getElementById('weather');
                Weatherdiv.innerHTML = `
                <p> Ville : ${data.name}</p>
                <p> Méteo : ${data.weather[0].description}</p>
                <p> Temperature : ${data.main.temp}</p>
                <p> Humidité : ${data.main.humidity}</p>`
                ;
            })
            .catch(error => {
                console.log('Erreur : ', error);
                document.getElementById('weather').innerText = "Erreur lors de la recupération des données";
            }); 
        });
    </script> 
</body>
</html>