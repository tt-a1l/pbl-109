
CREATE TABLE `tbl_admin` (
    `id_admin` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(200) NOT NULL,
    `password` VARCHAR(255) NOT NULL
);

INSERT INTO `tbl_admin` (`id_admin`, `email`, `password`) 
VALUES (1, 'admin@reusepoli.com', '123');

CREATE TABLE `tbl_barang` (
    `id_barang` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `namabarang` VARCHAR(200) NOT NULL,
    `kategori` VARCHAR(200) NOT NULL,
    `kondisibarang` VARCHAR(200) NOT NULL,
    `statusbarang` VARCHAR(200) NOT NULL,
    `pemilik` VARCHAR(200) NOT NULL,
    `deskripsi` TEXT NOT NULL,
    `foto` VARCHAR(200) NOT NULL
);


CREATE TABLE `tbl_users` (
    `id_user` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `namalengkap` VARCHAR(200) NOT NULL,
    `email` VARCHAR(200) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `ulangipassword` VARCHAR(255) NOT NULL,
    `nohp` VARCHAR(20) NOT NULL,
    `foto` VARCHAR(200) NOT NULL
);

INSERT INTO `tbl_users` (`id_user`, `namalengkap`, `email`, `password`, `ulangipassword`, `nohp`, `foto`)
VALUES (1, 'USER', 'user@gmail.com', '123', '123', '081234567890', ''),
       (2, 'INA', 'ina@gmail.com', '123', '123', '081234567891', '');