<?php

class Bd
{
 private static ?PDO $pdo = null;

 static function conexion(): PDO
 {
  if (self::$pdo === null) {

   self::$pdo = new PDO(
    "sqlite:" . __DIR__ . "/srvbd.db",
    null,
    null,
    [PDO::ATTR_PERSISTENT => false, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
   );

   $stmt = self::$pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='USUARIOS'");
   $tablaExiste = $stmt->fetch();

   if (!$tablaExiste) {
    self::$pdo->exec(
     "CREATE TABLE USUARIOS (
       USU_ID INTEGER PRIMARY KEY AUTOINCREMENT,
       USU_NOMBRE TEXT NOT NULL,
       USU_APELLIDO_PATERNO TEXT NOT NULL,
       USU_APELLIDO_MATERNO TEXT,
       USU_MATRICULA TEXT NOT NULL UNIQUE,
       USU_GRUPO TEXT NOT NULL,
       CONSTRAINT CHK_USU_NOM CHECK(LENGTH(USU_NOMBRE) > 0),
       CONSTRAINT CHK_USU_APELLIDO_PATERNO CHECK(LENGTH(USU_APELLIDO_PATERNO) > 0),
       CONSTRAINT CHK_USU_MATRICULA CHECK(LENGTH(USU_MATRICULA) > 0),
       CONSTRAINT CHK_USU_GRUPO CHECK(LENGTH(USU_GRUPO) > 0)
      )"
    );
   }
  }

  return self::$pdo;
 }
}