from rest_framework import serializers

class PrediccionSerializer(serializers.Serializer):
    estudiante_id  = serializers.IntegerField()
    etiqueta       = serializers.IntegerField()
    probabilidades = serializers.DictField(child=serializers.FloatField())
