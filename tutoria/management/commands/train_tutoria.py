from django.core.management.base import BaseCommand
from django.db import connection
import pandas as pd
import joblib
from sklearn.pipeline import Pipeline
from sklearn.preprocessing import StandardScaler
from sklearn.linear_model import LogisticRegression

class Command(BaseCommand):
    help = "Entrena y guarda el modelo de tutoría (solo calificaciones)"

    def handle(self, *args, **opts):
        # 1) Leer etiquetas de MySQL
        df_labels = pd.read_sql_query(
            "SELECT estudiante_id, clase FROM tutoria_etiquetas",
            con=connection
        )
        if df_labels.empty:
            self.stderr.write("❌ La tabla tutoria_etiquetas está vacía o no existe.")
            return
        y = pd.Series(df_labels.clase.values, index=df_labels.estudiante_id.values)

        # 2) Leer calificaciones de MySQL
        df_cal = pd.read_sql_query(
            "SELECT estudiante_id, calificacion FROM calificaciones",
            con=connection
        )
        if df_cal.empty:
            self.stderr.write("❌ La tabla calificaciones está vacía o no existe.")
            return

        # 3) Agregar características
        agg = (
            df_cal
            .groupby('estudiante_id')['calificacion']
            .agg(['mean','std'])
            .rename(columns={'mean':'promedio','std':'desv'})
            .fillna(0)
        )

        # 4) Alinear índices
        common_idx = agg.index.intersection(y.index)
        X_train = agg.loc[common_idx]
        y_train = y.loc[common_idx]
        if X_train.empty:
            self.stderr.write("❌ No hay estudiantes comunes entre etiquetas y calificaciones.")
            return

        # 5) Definir pipeline y entrenar
        pipe = Pipeline([
            ("scaler", StandardScaler()),
            ("clf", LogisticRegression(
                multi_class="multinomial", solver="lbfgs", max_iter=500
            ))
        ])
        pipe.fit(X_train, y_train)

        # 6) Guarda el modelo
        import os
        os.makedirs("modelos", exist_ok=True)
        joblib.dump(pipe, "modelos/tutoria_logreg.pkl")
        self.stdout.write(self.style.SUCCESS(
            "✔ Modelo entrenado y guardado en modelos/tutoria_logreg.pkl"
        ))
