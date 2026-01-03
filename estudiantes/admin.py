from django.contrib import admin
from .models import Estudiante

@admin.register(Estudiante)
class EstudianteAdmin(admin.ModelAdmin):
    list_display  = ('id', 'nombre', 'email')
    list_filter   = () 
    search_fields = ('nombre', 'email')
