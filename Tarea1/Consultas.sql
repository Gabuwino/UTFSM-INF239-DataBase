-- 1. Obtener el nombre de todas las deportistas femeninas.
SELECT nombre
FROM deportistas
WHERE sexo = 'F';

/*2. Obtener el código y nombre de los países cuyo nombre comiencen con la letra ’C’.
Listar ordenados por código de manera descendente.*/
SELECT codigo_pais, nombre
FROM paises
WHERE nombre LIKE 'C%'
ORDER BY codigo_pais DESC;

/*3. Obtener el número total de atletas agrupados por sexo.*/
SELECT sexo, COUNT(*) AS atletas
FROM deportistas
GROUP BY sexo;

/*4. Obtener el número de atletas que representan a cada país (se deberá mostrar
solo el id country).*/
SELECT id_pais, COUNT(*) AS atletas
FROM deportistas
GROUP BY id_pais;

/*5. Mostrar todos los eventos que existen en el atletismo separados por ’ | ’ uno de
otro.*/
SELECT STRING_AGG(c.nombre, ' | ') AS categorias
FROM categoria c
JOIN deporte d ON c.id_deporte = d.id_deporte
WHERE d.nombre ILIKE 'athletics';

/*6. Obtener el nombre de los deportistas junto a los eventos en los que han
participado.*/
SELECT d.nombre AS deportista, c.nombre AS evento
FROM Deportistas d
JOIN Resultados r ON d.id_deportista = r.id_deportista
JOIN categoria c ON r.id_categoria = c.id_categoria;

/*7. Obtener el nombre de los deportistas que han ganado al menos una medalla.
*/
SELECT DISTINCT d.nombre AS deportista
FROM Deportistas d
JOIN Resultados r ON d.id_deportista = r.id_deportista
WHERE r.medalla IS NOT NULL;

--a revisar
SELECT d.nombre AS deportista, COUNT(DISTINCT r.id_categoria) AS eventos
FROM Deportista d
JOIN Resultados r ON d.id_deportista = r.id_deportista
GROUP BY d.id_deportista
HAVING COUNT(DISTINCT r.id_categoria) >= 3;

/*9. Obtener la cantidad total de medallas otorgadas por evento, mostrando los
eventos que hayan entregado más de 500.*/
SELECT c.nombre AS evento, COUNT(r.medalla) AS medallas_obtenidas
FROM Resultados r
JOIN categoria c ON r.id_categoria = c.id_categoria
WHERE r.medalla IS NOT NULL
GROUP BY c.nombre
HAVING COUNT(r.medalla) > 500;

/*10. Calcular la altura promedio, máxima y mínima de los deportes para cada evento,
muestra solo los eventos en el que la altura promedio sea mayor de 170.*/
SELECT c.nombre AS evento,
       ROUND(AVG(d.altura), 2) AS altura_promedio,
       MAX(d.altura) AS altura_maxima,
       MIN(d.altura) AS altura_minima
FROM Deportistas d
JOIN Resultados r ON d.id_deportista = r.id_deportista
JOIN categoria c ON r.id_categoria = c.id_categoria
WHERE d.altura IS NOT NULL
GROUP BY c.nombre
HAVING AVG(d.altura) > 170;

/*11. Obtener la cantidad total de medallas ganadas por cada país en cada deporte,
muestra solo aquellos países que han ganado más de 300 medallas.
*/
SELECT p.nombre AS pais, 
       d.nombre AS deporte, 
       COUNT(r.medalla) AS medallas
FROM Resultados r
JOIN Deportistas dpt ON r.id_deportista = dpt.id_deportista
JOIN Paises p ON dpt.id_pais = p.id_pais
JOIN categoria c ON r.id_categoria = c.id_categoria
JOIN deporte d ON c.id_deporte = d.id_deporte
WHERE r.medalla IS NOT NULL
GROUP BY p.nombre, d.nombre
HAVING COUNT(r.medalla) > 300;

/*12. Dado un deporte, encontrar los 5 países que más medallas han ganado en este
(Se deberá mostrar el nombre del país no su código).
*/
SELECT p.nombre, COUNT(r.medalla) AS medallas_obtenidas
FROM Resultados r
JOIN Deportistas dp ON r.id_deportista = dp.id_deportista
JOIN Paises p ON dp.id_pais = p.id_pais
JOIN Categoria c ON r.id_categoria = c.id_categoria
JOIN Deporte d ON c.id_deporte = d.id_deporte
WHERE d.nombre = 'Boxing'
GROUP BY p.nombre
ORDER BY total_medallas DESC
LIMIT 5;

/*13. Actualizar el peso de todos los deportistas masculinos, incrementándolo en 10
kg*/
UPDATE Deportistas
SET peso = peso + 10
WHERE sexo = 'M';

/*14. Eliminar de la base de datos a todos los atletas que hayan recibido una medalla
de plata (Este inciso se evaluará al momento de la defensa, antes de eso no debe
eliminar ningún dato)*/
DELETE FROM deportistas
WHERE id_deportista IN (
    SELECT r.id_deportista
    FROM resultados r
    WHERE r.medalla = 'Silver'
);