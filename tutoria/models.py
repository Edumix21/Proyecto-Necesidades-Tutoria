from django.db import models
from estudiantes.models import Estudiante

class TutoriaEtiqueta(models.Model):
    estudiante_id = models.IntegerField(primary_key=True, db_column='estudiante_id')
    clase         = models.IntegerField(db_column='clase')  # 0–3

    class Meta:
        db_table = 'tutoria_etiquetas'  # EXACTO como en phpMyAdmin
        managed  = False

class Calificacion(models.Model):
    estudiante    = models.ForeignKey(
        Estudiante, on_delete=models.DO_NOTHING,
        db_column='estudiante_id'
    )
    materia_id    = models.IntegerField(db_column='materia_id')
    calificacion  = models.FloatField(db_column='calificacion')
    fecha         = models.DateField(db_column='fecha')

    class Meta:
        db_table = 'calificaciones'  # ajusta al nombre real
        managed  = False

