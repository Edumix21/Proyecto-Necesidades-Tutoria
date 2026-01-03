from django.db import models

class Estudiante(models.Model):
    id                       = models.IntegerField(primary_key=True)
    nombre                   = models.CharField(max_length=100)
    matricula                = models.CharField(max_length=50)
    email                    = models.EmailField(max_length=100, null=True, blank=True)
    edad                     = models.IntegerField(null=True, blank=True)
    trabaja                  = models.BooleanField(default=False)
    vive_con                 = models.CharField(max_length=100, null=True, blank=True)
    anio_escolar             = models.IntegerField(null=True, blank=True)
    direccion                = models.CharField(max_length=150, null=True, blank=True)
    relacion_padres          = models.CharField(max_length=50, null=True, blank=True)
    hermanos                 = models.IntegerField(null=True, blank=True)
    antecedentes_academicos  = models.TextField(null=True, blank=True)

    class Meta:
        db_table = 'estudiantes'   # el nombre real de tu tabla en MySQL
        managed  = False            # Django no gestionará (creará/alterará) esta tabla

    def __str__(self):
        return f"{self.id} – {self.nombre}"

