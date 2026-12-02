# E — CC PQ #32 — Tests Smart Capture SDK

## Frontend

```text
cd frontend
npm test -- --run src/features/pedidos/cargaAsistenteIa
npm run build
npm run build:mobile
```

| Verificación | Resultado |
|---|---|
| Tests de carga/asistente | **19/19 OK** en 6 archivos |
| Build web | **OK** |
| Build mobile | **OK** |
| Linter de archivos modificados | **Sin errores** |

## Cobertura verificada

- Aplicación de acciones de dominio.
- Renderer y extracción de `ShowConsultaPayload`.
- Contexto de borrador.
- Respuesta de opciones pendientes.
- Compilación de ambas pantallas de carga.

## Pendiente

El smoke manual debe comprobar en web y native el expandir/contraer del panel
SDK, credenciales, preferencias, dictado, adjuntos, envío, acciones,
consultas, permisos y testids públicos.
