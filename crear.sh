#!/bin/bash
DB_USER="root"
DB_PASS='TeLbAf88$'
DB_NAME="mysql_src"

mysql -u "$DB_USER" -p"$DB_PASS" <<EOF
CREATE DATABASE IF NOT EXISTS $DB_NAME
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE $DB_NAME;

DROP TABLE IF EXISTS \`form_contacto\`;

CREATE TABLE \`form_contacto\` (
  \`id\` int(11) NOT NULL AUTO_INCREMENT,
  \`nombres\` varchar(75) NOT NULL,
  \`apellidos\` varchar(75) NOT NULL,
  \`telefono\` varchar(20) NOT NULL,
  \`email\` varchar(150) NOT NULL,
  \`dui\` varchar(10) NOT NULL,
  \`estado\` int(1) NOT NULL DEFAULT 1,
  \`fecha_envio\` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (\`id\`)
) ENGINE=InnoDB AUTO_INCREMENT=1213 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
EOF

echo "Base de datos y tabla creadas correctamente."
