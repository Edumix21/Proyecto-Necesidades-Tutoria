import joblib
import pandas as pd
from django.db import connection
from django.shortcuts import get_object_or_404
from rest_framework.views import APIView
from rest_framework.response import Response
from estudiantes.models import Estudiante
from .serializers import PrediccionSerializer

MODEL = joblib.load("modelos/tutoria_logreg.pkl")

class PredecirTutoria(APIView):
    def get(self, request, estudiante_id):
        get_object_or_404(Estudiante, pk=estudiante_id)
        # Leer calificaciones de este alumno
        df = pd.read_sql_query(
            f"SELECT calificacion FROM calificaciones "
            f"WHERE estudiante_id = {estudiante_id}",
            con=connection
        )
        promedio = df["calificacion"].mean() if not df.empty else 0
        desv      = df["calificacion"].std()  if not df.empty else 0
        X_new = pd.DataFrame([{"promedio": promedio, "desv": desv}])
        probs   = MODEL.predict_proba(X_new)[0]
        etiqueta = int(MODEL.predict(X_new)[0])
        resp = {
            "estudiante_id": estudiante_id,
            "etiqueta": etiqueta,
            "probabilidades": {
                str(cl): float(p) for cl, p in zip(MODEL.classes_, probs)
            }
        }
        return Response(PrediccionSerializer(resp).data)
