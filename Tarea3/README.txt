Wuelmer Saldaña 202104558-9
Gabriel Toro 202204557-4

al abrir el .zip de la tarea se encontrara con 4 archivos
games_v2.json datos que se cargaras en este caso lo descargaras del siguiente url:
https://drive.google.com/file/d/1a456sm7LVpzuJcfmLuRpHDHIOzs5Pf3C/view?usp=sharing
usteam-202104558-9-202204557-4.json que es el ggames_v2 modificado despues de las consultas tambien con la siguiente url:

deploy-....yml este hara que los dockers se activen
pymongo-.....ipynb es el codigo principal en donde podras realizar las consultas cada una, se recomienda empezar desde lo primero
que es la conexion, y despues las consultas pertinentes 

ahora antes de todo preparar el entorno.
descargar pymondo y docker deskop en tu pc y configurar los archivos host de tu pc referencia https://www.youtube.com/watch?v=8wlhtyF22DI
y colocar al final de la pagina de texto lo siguiente: 
127.0.0.1 mongo1
127.0.0.1 mongo2
127.0.0.1 mongo3

ahora en la direccion en donde guardaste el archivo .yml
ingresar al cmd e ingresar el siguiente comando
- docker-compose -f deploy-202104558-9-202204557-4.yml up
esto hara que ese ese cmd veas como corre el docker compose NO LO CIERRAS se deja abierto.

abres otro cmd en la mismma direccion y usas el siguiente  comando 
- docker exec -it mongo1 mongosh "mongodb://mongo1:30001,mongo2:30002,mongo3:30003"
te conectara a los dockers.
aqui puedes aplicar el comando: "rs.status()" para ver el estado de los contenedores y cual es primario o secundario

y por ultimo despues de tener levantado el docker, usar el archivo .ipynb para realizar la conexion y las consultas necesarias

disfruta.
