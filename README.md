# Proyecto-Necesidades-Tutoria
 Sistema web diseñado para identificar de forma temprana a estudiantes que podrían necesitar tutoría académica, utilizando datos de desempeño escolar y comportamiento en clase, apoyado por modelos de machine learning.

El sistema permite a docentes y administradores visualizar riesgos académicos, generar alertas y ofrecer recomendaciones personalizadas, con el objetivo de prevenir el rezago escolar.

![Uso de proyecto-necesidades-tutoria](https://github.com/user-attachments/assets/83dcfc9b-d32f-4010-a6c1-3e05f0844316)

OBJETIVO DEL PROYECTO

Desarrollar una plataforma web que analice información académica y conductual de los estudiantes para predecir la probabilidad de que requieran apoyo tutorial adicional, facilitando la toma de decisiones educativas.

FUNCIONAMIENTO GENERAL

1. Se recopilan datos académicos y de comportamiento de los estudiantes.
2. Un modelo de machine learning procesa la información.
3. El sistema clasifica a los estudiantes según su nivel de riesgo académico.
4. Se generan alertas y recomendaciones para docentes y estudiantes.

CLASIFICACIÓN DE RIESGO ACADÉMICO

Clase 0 – Sin Riesgo
Rendimiento académico y asistencia dentro de parámetros normales.

Clase 1 – Seguimiento Preventivo
Pequeñas señales de alerta que requieren monitoreo continuo.

Clase 2 – Necesita Tutoría
Bajo rendimiento académico, ausencias recurrentes o primeros problemas de comportamiento.

Clase 3 – Atención Prioritaria
Riesgo académico alto que requiere intervención inmediata.

ROLES DEL SISTEMA

Administrador
- Gestión completa de usuarios.
- Administración de estudiantes, docentes y materias.
- Configuración general del sistema.
- Acceso a estadísticas globales.

Docente
- Visualización de materias asignadas.
- Consulta de alumnos por materia.
- Acceso a información académica y conductual.
- Visualización de recomendaciones generadas por el modelo.

Estudiante
- Consulta de su información académica.
- Visualización de recomendaciones personalizadas.
- Acceso a materias inscritas y desempeño general.

TECNOLOGÍAS UTILIZADAS

Backend
- PHP
- SQL / MySQL
- Django
- Modelo de Machine Learning basado en regresión logística

Frontend
- HTML
- CSS
- Bootstrap
- JavaScript

FUNCIONALIDADES PRINCIPALES

- Autenticación con control de roles
- Gestión completa de datos académicos
- Visualización dinámica mediante modales
- Vinculación de estudiantes y docentes a materias
- Predicción automática de necesidad de tutoría
- Recomendaciones personalizadas
- Alertas tempranas de riesgo académico

INSTALACIÓN

1. Clonar el repositorio.
2. Configurar la base de datos en MySQL.
3. Importar el esquema SQL del proyecto.
4. Configurar el backend PHP en un servidor local.
5. Ejecutar el servicio de Django para el modelo de machine learning.
6. Acceder al sistema desde el navegador.

LICENCIA

Proyecto con fines académicos y educativos.
