-- Crea el usuario con la contraseña del PDF
CREATE USER 'mtvawards-user'@'localhost' IDENTIFIED BY 'mtvawardspass_2025';

-- Le da permiso TOTAL solo sobre la base de datos del proyecto
GRANT ALL PRIVILEGES ON mtvawards.* TO 'mtvawards-user'@'localhost';

-- Guarda los cambios
FLUSH PRIVILEGES;

USE mtvawards;

INSERT INTO artistas (pseudonimo_artista, nacionalidad_artista, biografia_artista, id_usuario, id_genero) VALUES ('Bad Bunny', 'Puertorriqueño', 'Ícono global del trap y reguetón', 1, 5);

INSERT INTO usuarios (id_usuario, nombre_usuario, ap_usuario, sexo_usuario, email_usuario, password_usuario, imagen_usuario, id_rol, estatus_usuario) 
VALUES (NULL, 'Benito', 'Martínez', 1, 'badbunny@music.com', SHA2('adminmtv123',0), 'badbunny.jpg', 379, 2);

INSERT INTO artistas (pseudonimo_artista, nacionalidad_artista, biografia_artista, id_usuario, id_genero, estatus_artista) 
VALUES ('Bad Bunny', 'Puertorriqueño', 'Ícono global del trap y reguetón', 6, 5, 2);

INSERT INTO albumes (id_album, fecha_lanzamiento_album, titulo_album, descripcion_album, imagen_album, id_artista, id_genero) VALUES
(13, '2022-05-06', 'Un Verano Sin Ti', 'Fusión de reguetón, pop y sonidos caribeños', 'verano.jpg', 6, 5),
    (14,'2020-02-29', 'YHLQMDLG', 'Reguetón clásico con colaboraciones icónicas', 'yhlqmdlg.jpg', 6, 5),
    (15, '2023-10-13', 'Nadie Sabe Lo Que Va a Pasar Mañana', 'Explora temas personales y sociales con sonidos urbanos', 'nadiesabe.jpg', 6, 5);

ALTER TABLE nominaciones MODIFY COLUMN id_album INT NULL;
ALTER TABLE nominaciones MODIFY COLUMN id_artista INT NULL;

USE mtvawards;



-- 2. Corregir los vínculos de Artistas con sus Usuarios correctos
-- (Asumiendo el orden de inserción estándar: 6=BadBunny, 7=Fuerza, 8=Peso, 9=Tito, 10=Imagine)

-- Bad Bunny (id_artista 5) -> Usuario Benito (id 6)
UPDATE artistas SET id_usuario = (SELECT id_usuario FROM usuarios WHERE email_usuario = 'badbunny@music.com') WHERE pseudonimo_artista = 'Bad Bunny';

-- Fuerza Regida (id_artista 6) -> Usuario Jesús Ortiz (id 7)
UPDATE artistas SET id_usuario = (SELECT id_usuario FROM usuarios WHERE email_usuario = 'fuerzaregida@music.com') WHERE pseudonimo_artista = 'Fuerza Regida';

-- Peso Pluma (id_artista 7) -> Usuario Hassan (id 8)
UPDATE artistas SET id_usuario = (SELECT id_usuario FROM usuarios WHERE email_usuario = 'pesopluma@music.com') WHERE pseudonimo_artista = 'Peso Pluma';

-- Tito Double P (id_artista 8) -> Usuario Roberto (id 9)
UPDATE artistas SET id_usuario = (SELECT id_usuario FROM usuarios WHERE email_usuario = 'titodoublep@music.com') WHERE pseudonimo_artista = 'Tito Double P';

-- Imagine Dragons (id_artista 9) -> Usuario Dan (id 10)
UPDATE artistas SET id_usuario = (SELECT id_usuario FROM usuarios WHERE email_usuario = 'imaginedragons@music.com') WHERE pseudonimo_artista = 'Imagine Dragons';


SELECT * FROM nominaciones 
WHERE id_categoria_nominacion = (
    SELECT id_categoria_nominacion FROM categorias_nominaciones WHERE nombre_categoria_nominacion LIKE '%Revelacion%' LIMIT 1
);

ALTER TABLE nominaciones 
ADD COLUMN contador_nominacion INT DEFAULT 0;

CREATE TABLE IF NOT EXISTS votaciones (
  id_votacion INT AUTO_INCREMENT PRIMARY KEY,
  id_nominacion INT NOT NULL,
  id_usuario INT NOT NULL,
  fecha_votacion DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_nominacion) REFERENCES nominaciones(id_nominacion) ON DELETE CASCADE,
  FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
);

SELECT 
    v.fecha_votacion,
    u.nombre_usuario,
    ar.pseudonimo_artista,
    n.contador_nominacion
FROM votaciones v
INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
INNER JOIN nominaciones n ON v.id_nominacion = n.id_nominacion
INNER JOIN artistas ar ON n.id_artista = ar.id_artista
ORDER BY v.fecha_votacion DESC;