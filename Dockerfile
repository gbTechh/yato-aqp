FROM wordpress:latest

# Límites de subida de archivos (videos de hasta ~40 MB en la biblioteca de medios)
RUN { \
      echo 'upload_max_filesize = 64M'; \
      echo 'post_max_size = 64M'; \
      echo 'memory_limit = 256M'; \
      echo 'max_execution_time = 300'; \
      echo 'max_input_time = 300'; \
    } > /usr/local/etc/php/conf.d/uploads.ini

# 1. Copiamos tu código a una carpeta "segura" fuera del volumen
# No lo ponemos en /var/www/html todavía porque el volumen lo taparía.
COPY ./themes/yato-theme /usr/src/yato-code/themes/yato-theme
COPY ./plugins/yato_postypes /usr/src/yato-code/plugins/yato_postypes
