from django.urls import path
from .views import EstudianteListCreate, EstudianteRetrieveUpdateDestroy

urlpatterns = [
    path('', EstudianteListCreate.as_view(), name='estudiante-list-create'),
    path('<int:pk>/', EstudianteRetrieveUpdateDestroy.as_view(), name='estudiante-detail'),
]
