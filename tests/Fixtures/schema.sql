SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS kehadiran, kehadiran_arsip, guru_karyawan;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE guru_karyawan (
  `No` int NOT NULL, NBM int NOT NULL, Nama varchar(100) NOT NULL, Jabatan varchar(50) NOT NULL,
  PRIMARY KEY (NBM)
);
CREATE TABLE kehadiran (
  id int NOT NULL AUTO_INCREMENT, nbm int NOT NULL, tanggal date NOT NULL,
  hadir tinyint(1) NOT NULL DEFAULT 0, izin tinyint(1) NOT NULL DEFAULT 0, pulang tinyint(1) NOT NULL DEFAULT 0,
  jam_hadir time DEFAULT NULL, jam_pulang time DEFAULT NULL,
  PRIMARY KEY (id), UNIQUE KEY unik_kehadiran (nbm, tanggal),
  CONSTRAINT kehadiran_ibfk_1 FOREIGN KEY (nbm) REFERENCES guru_karyawan (NBM) ON DELETE CASCADE ON UPDATE CASCADE
);
CREATE TABLE kehadiran_arsip (
  id int NOT NULL AUTO_INCREMENT, nbm int NOT NULL, tanggal date NOT NULL,
  hadir tinyint(1) NOT NULL DEFAULT 0, izin tinyint(1) NOT NULL DEFAULT 0, pulang tinyint(1) NOT NULL DEFAULT 0,
  jam_hadir time DEFAULT NULL, jam_pulang time DEFAULT NULL,
  PRIMARY KEY (id), UNIQUE KEY unik_arsip (nbm, tanggal)
);