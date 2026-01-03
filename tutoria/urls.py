from django.urls import path
from .views import PredecirTutoria

urlpatterns = [
    path("api/tutoria/<int:estudiante_id>/", PredecirTutoria.as_view()),
]
