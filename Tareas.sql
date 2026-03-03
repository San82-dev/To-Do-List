CREATE DATABASE if NOT exists tareas;
USE tareas;

CREATE TABLE if NOT EXISTS tareas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    descripcion TEXT,
    prioridad VARCHAR(15),
    estado VARCHAR(20),
    recurrencia VARCHAR(20),
    etiquetas VARCHAR(100),
    fecha_limite DATE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO tareas (id, titulo, descripcion, prioridad, estado, recurrencia, etiquetas, fecha_limite)
VALUES
(1,'Estudiar PHP', 'Repasar conexiones con MySQL', 'Alta', 'En proceso', 'Diaria', '#estudio', '2026-03-05'),
(2,'Hacer proyecto', 'Terminar CRUD completo', 'Alta','En revision', 'Semanal', '#proyecto', '2026-03-10'),
(3 ,'Leer documentación de MySQL', 'Revisar tipos de datos DATE y TIMESTAMP','Media', 'Pendiente', 'Ninguna', '#documentacion', '2026-03-15'),
(4 ,'Practicar JavaScript', 'Repasar validaciones de formularios', 'Media','En proceso', 'Diaria', '#programacion', '2026-03-18'),
(5,'Optimizar consultas SQL', 'Aprender sobre índices y rendimiento','Baja', 'Completado','Ninguna','#optimizacion','2026-03-22'),
(6,'Diseñar interfaz mejorada', 'Aplicar mejoras visuales en CSS', 'Baja','Completado','Ninguna','#diseño','2026-03-25'),
(7,'Investigar seguridad web', 'Estudiar inyección SQL y prepared statements','Alta','No iniciado','Ninguna','#seguridad','2026-03-28'),
(8,'Preparar presentación del proyecto', 'Organizar diapositivas y explicación técnica','Media' ,'En Proceso' ,'Semanal','#presentacion' ,'2026-04-01'),
(9,'Implementar estado de tareas', 'Agregar campo completada o pendiente', 'Alta','No iniciado','Ninguna','#estado_tarea','2026-04-05'),
(10,'Respaldar base de datos', 'Generar exportación SQL del proyecto','Alto', 'Completado', 'Semanal','#Trabajo','2026-04-08');