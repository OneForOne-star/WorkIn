# WorkIn

**Plataforma web para gestionar trabajadores por turno en varias empresas a la vez:** las empresas publican turnos, los trabajadores postulan, la asistencia se marca con un QR que rota cada 5 minutos y, al cierre de cada período, el sistema calcula el pago de cada persona con el detalle turno por turno.

Proyecto de título de Ingeniería en Informática (Duoc UC, 2026), hoy en uso con datos de prueba y en preparación para sus primeras empresas reales.

![React](https://img.shields.io/badge/React-TypeScript-61DAFB?logo=react&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?logo=vite&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS_v4-06B6D4?logo=tailwindcss&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel_13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.3-777BB4?logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB_10.11-003545?logo=mariadb&logoColor=white)

| Panel de la empresa | QR de asistencia |
|---|---|
| ![Panel de la empresa](Sistema/Captura%20de%20pantalla%202026-12-02%20075049.png) | ![QR de asistencia que rota](Sistema/Captura%20de%20pantalla%202026-12-02%20075117.png) |

![Gestión de tarifas](Sistema/Captura%20de%20pantalla%202026-12-02%20075134.png)

## Qué resuelve

Las empresas que contratan personal por día suelen llevar turnos, asistencia y pagos en planillas sueltas, y el trabajador no tiene cómo verificar lo que se le paga. WorkIn deja un registro que ambas partes pueden revisar:

- **Turnos y postulaciones:** la empresa publica turnos a su bolsa de trabajadores con prioridades; el trabajador postula y administra sus turnos en varias empresas.
- **Asistencia con QR rotativo:** cada lugar muestra un QR que cambia cada 5 minutos, con una ventana de ±30 minutos para marcar entrada y salida.
- **Horas extra autorizadas:** solo se pagan las que la empresa aprueba, en tramos de 15 minutos.
- **Cierre de pagos transparente:** resumen por trabajador antes y después de cerrar, simulación de cierres, exportación a Excel con fórmulas y envío por correo. El trabajador acepta o reclama su resumen.
- **Auditoría inmutable:** las correcciones manuales quedan registradas con motivo y no se pueden borrar.

## Aspectos técnicos destacados

- **Reglas críticas en la base de datos:** triggers, procedimientos y restricciones `CHECK` en MariaDB impiden, por ejemplo, que un trabajador tenga dos turnos aceptados que se traslapen aunque sean de empresas distintas.
- **Tarifa congelada por turno:** cada turno guarda su valor al publicarse, así que cambiar una tarifa no altera pagos pasados.
- **API REST en Laravel 13** con autenticación por tokens (Sanctum), cuatro roles y login con correo o RUT.
- **Frontend en React + TypeScript** con TanStack Query, React Hook Form + Zod y generación de Excel en el navegador (ExcelJS).
- **Tareas programadas** (suspensión de suscripciones vencidas, avisos por prioridad, archivado) con un único cron.
- **Despliegue en producción** en cPanel por SSH, con correo transaccional autenticado (DKIM y DMARC).

## Estructura del repositorio

| Carpeta | Contenido |
|---|---|
| [`Sistema/`](Sistema/README.md) | El sistema: API, web, base de datos, scripts de despliegue y documentación técnica completa |
| `Fase 1/` | Definición del proyecto y evidencias |
| `Fase 2/` | Desarrollo, informe de avance y base de datos |
| `Fase 3/` | Entrega final |

La guía para levantarlo en local, las variables de entorno y el detalle de la base de datos están en [`Sistema/README.md`](Sistema/README.md).

## Equipo

- **Daniel Plasencia Ticlia** · [LinkedIn](https://www.linkedin.com/in/danielplasencialink/)
- **Cristopher Aguilera**
