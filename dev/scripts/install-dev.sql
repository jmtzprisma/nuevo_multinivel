# Script que solo debe ser ejecutado por un programador en un ambiente de desarrollo.

# set admins password to >> 12345
update admins set password = '$2y$10$xhI3ukO8.jvvBNvP0YbLX.sT10uT3AW8vfgKi3FDdn/PXW82jPpzW' where 1=1;

# set customers password to >> f31b9ce4bf8b
update users set password = '$2y$10$J/Wi/k08Jad8TyP2Fotyhue3I906jUqxj9YhfIqTft3/UuVQcvRU6' where 1=1;