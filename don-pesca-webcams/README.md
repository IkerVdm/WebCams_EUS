# Don Pesca Webcams

Plugin de WordPress para mostrar webcams maritimas de Euskadi mediante shortcode.

## Instalacion

1. Copia la carpeta `don-pesca-webcams` dentro de `wp-content/plugins/`.
2. Activa el plugin desde WordPress.
3. En el panel veras el menu `Don Pesca Webcams` para anadir, editar o quitar webcams.

## Shortcode

```text
[don_pesca_webcam_viewer]
```

Opciones disponibles:

```text
[don_pesca_webcam_viewer default="donostia-concha" height="560" show_source_link="yes"]
```

## Tipos de fuente

El plugin soporta 4 tipos de reproductor en el panel:

- `hls`: URL directa `.m3u8`
- `youtube`: ID del video
- `image`: imagen o snapshot directo
- `iframe`: solo para reproductores minimos cuando no haya stream directo

## Notas

- El listado inicial se ha sembrado a partir del CSV facilitado y revisando varias fuentes reales.
- Donostia sale por defecto con stream HLS directo.
- Se han priorizado streams HLS o IDs de YouTube frente a incrustar paginas completas.
- Algunas fuentes externas cambian tokens o dejan de publicar el stream, asi que puede tocar actualizar alguna URL con el tiempo.
