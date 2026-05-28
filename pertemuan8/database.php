<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengenalan Database</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 20px;
        }

        h1,
        h2,
        h3 {
            color: #333;
        }

        ul {
            list-style-type: disc;
            margin-left: 20px;
        }
    </style>
</head>

<body>
    <h1>Pengenalan Database</h1>

    <h2>Apa itu Database?</h2>
    <p>Database adalah kumpulan data yang terstruktur dan disimpan secara sistematis pada suatu media penyimpanan, yang memungkinkan akses, perubahan, dan pengelolaan data dengan mudah dan efisien. Database biasanya digunakan untuk menyimpan informasi yang relevan dengan aplikasi atau sistem tertentu.</p>

    <h2>Elemen Utama dalam Database</h2>
    <h3>Data</h3>
    <p>Data adalah informasi atau nilai yang disimpan dalam database, yang bisa berupa teks, angka, tanggal, gambar, atau jenis informasi lainnya.</p>

    <h3>Tabel</h3>
    <p>Tabel adalah struktur dasar dalam database di mana data disimpan, terdiri dari baris dan kolom, mirip dengan spreadsheet.</p>

    <h3>Field</h3>
    <p>Field adalah kolom dalam tabel yang merepresentasikan atribut atau karakteristik tertentu dari data.</p>

    <h3>Record</h3>
    <p>Record adalah baris dalam tabel yang merepresentasikan satu unit data.</p>

    <h3>Primary Key</h3>
    <p>Primary key adalah field atau kombinasi field yang memiliki nilai unik untuk setiap record dalam tabel, digunakan untuk mengidentifikasi setiap record secara unik.</p>

    <h3>Foreign Key</h3>
    <p>Foreign key adalah field yang menghubungkan satu tabel dengan tabel lain dalam database, menciptakan relasi antara tabel-tabel tersebut.</p>

    <h2>Jenis-Jenis Database</h2>
    <ul>
        <li><strong>Relational Database:</strong> Database yang menyimpan data dalam tabel-tabel yang saling berhubungan. Contoh: MySQL, PostgreSQL.</li>
        <li><strong>NoSQL Database:</strong> Database yang tidak menggunakan tabel sebagai struktur dasarnya, cocok untuk data yang tidak terstruktur. Contoh: MongoDB, Cassandra.</li>
        <li><strong>In-Memory Database:</strong> Database yang menyimpan data di RAM untuk akses yang sangat cepat. Contoh: Redis, Memcached.</li>
        <li><strong>Distributed Database:</strong> Database yang menyimpan data di berbagai lokasi fisik yang berbeda, biasanya pada beberapa server yang terhubung melalui jaringan. Contoh: Apache Cassandra, Google Spanner.</li>
    </ul>

    <h2>Manajemen Database</h2>
    <p>Manajemen database dilakukan menggunakan perangkat lunak yang dikenal sebagai Database Management System (DBMS). DBMS menyediakan alat dan antarmuka untuk mengelola data dalam database dengan efisien.</p>

    <h2>Fitur Utama DBMS</h2>
    <ul>
        <li><strong>Data Definition:</strong> Memungkinkan pengguna untuk mendefinisikan struktur data dan hubungan antar data.</li>
        <li><strong>Data Manipulation:</strong> Mendukung operasi seperti menambah, mengubah, menghapus, dan mengambil data.</li>
        <li><strong>Data Security:</strong> Menyediakan mekanisme untuk mengontrol akses ke data, seperti otentikasi pengguna dan otorisasi akses.</li>
        <li><strong>Backup and Recovery:</strong> Menyediakan alat untuk mencadangkan data dan memulihkannya jika terjadi kegagalan sistem.</li>
        <li><strong>Multi-User Access:</strong> Mendukung akses data secara bersamaan oleh banyak pengguna dengan mekanisme untuk mencegah konflik data.</li>
    </ul>

    <h2>Keuntungan Menggunakan Database</h2>
    <ul>
        <li><strong>Centralized Data Management:</strong> Memungkinkan pengelolaan data yang terpusat, memudahkan pemeliharaan dan pengendalian data.</li>
        <li><strong>Data Integrity:</strong> Menjaga integritas data, memastikan bahwa data tetap konsisten dan akurat.</li>
        <li><strong>Scalability:</strong> Database dapat dengan mudah disesuaikan untuk menampung jumlah data yang semakin besar tanpa mengorbankan kinerja.</li>
        <li><strong>Data Sharing:</strong> Memungkinkan data untuk dibagikan di antara beberapa pengguna atau aplikasi dengan cara yang aman dan terkendali.</li>
    </ul>

    <h1>SQL Syntax Reference</h1>

    <h2>1. Membuat Database</h2>
    <pre><code>CREATE DATABASE nama_database;</code></pre>

    <h2>2. Menghapus Database</h2>
    <pre><code>DROP DATABASE nama_database;</code></pre>

    <h2>3. Menggunakan Database</h2>
    <pre><code>USE nama_database;</code></pre>

    <h2>4. Membuat Tabel</h2>
    <pre><code>CREATE TABLE nama_tabel (
    nama_kolom1 tipe_data atribut,
    nama_kolom2 tipe_data atribut,
    ...
);</code></pre>

    <h2>5. Menghapus Tabel</h2>
    <pre><code>DROP TABLE nama_tabel;</code></pre>

    <h2>6. Menambahkan Data ke Tabel</h2>
    <pre><code>INSERT INTO nama_tabel (kolom1, kolom2, ...) VALUES (nilai1, nilai2, ...);</code></pre>

    <h2>7. Mengambil Data dari Tabel (SELECT)</h2>
    <pre><code>SELECT kolom1, kolom2, ... FROM nama_tabel WHERE kondisi;</code></pre>

    <h2>8. Memperbarui Data dalam Tabel (UPDATE)</h2>
    <pre><code>UPDATE nama_tabel SET kolom1 = nilai1, kolom2 = nilai2, ... WHERE kondisi;</code></pre>

    <h2>9. Menghapus Data dari Tabel (DELETE)</h2>
    <pre><code>DELETE FROM nama_tabel WHERE kondisi;</code></pre>

    <h2>10. Menambahkan Kolom ke Tabel</h2>
    <pre><code>ALTER TABLE nama_tabel ADD nama_kolom tipe_data;</code></pre>

    <h2>11. Menghapus Kolom dari Tabel</h2>
    <pre><code>ALTER TABLE nama_tabel DROP COLUMN nama_kolom;</code></pre>

    <h2>12. Mengubah Nama Kolom atau Tipe Data Kolom</h2>
    <pre><code>ALTER TABLE nama_tabel MODIFY nama_kolom tipe_data_baru;
ALTER TABLE nama_tabel CHANGE nama_kolom_lama nama_kolom_baru tipe_data_baru;
</code></pre>

    <h2>13. Membuat Index</h2>
    <pre><code>CREATE INDEX nama_index ON nama_tabel (kolom1, kolom2, ...);</code></pre>

    <h2>14. Menghapus Index</h2>
    <pre><code>DROP INDEX nama_index ON nama_tabel;</code></pre>

    <h2>15. Membuat View</h2>
    <pre><code>CREATE VIEW nama_view AS SELECT kolom1, kolom2, ... FROM nama_tabel WHERE kondisi;</code></pre>

    <h2>16. Menghapus View</h2>
    <pre><code>DROP VIEW nama_view;</code></pre>

    <h2>17. Membuat Foreign Key</h2>
    <pre><code>ALTER TABLE nama_tabel
ADD CONSTRAINT nama_foreign_key
FOREIGN KEY (kolom_foreign_key) REFERENCES nama_tabel_referensi(kolom_referensi);
</code></pre>

    <h2>18. Menghapus Foreign Key</h2>
    <pre><code>ALTER TABLE nama_tabel DROP FOREIGN KEY nama_foreign_key;</code></pre>

    <h2>19. Menggunakan JOIN (INNER JOIN)</h2>
    <pre><code>SELECT kolom1, kolom2, ...
FROM tabel1
INNER JOIN tabel2 ON tabel1.kolom = tabel2.kolom
WHERE kondisi;
</code></pre>

    <h2>20. Menggunakan LEFT JOIN</h2>
    <pre><code>SELECT kolom1, kolom2, ...
FROM tabel1
LEFT JOIN tabel2 ON tabel1.kolom = tabel2.kolom
WHERE kondisi;
</code></pre>

    <h2>21. Menggunakan RIGHT JOIN</h2>
    <pre><code>SELECT kolom1, kolom2, ...
FROM tabel1
RIGHT JOIN tabel2 ON tabel1.kolom = tabel2.kolom
WHERE kondisi;
</code></pre>

    <h2>22. Menggunakan FULL OUTER JOIN (dengan UNION)</h2>
    <pre><code>SELECT kolom1, kolom2, ...
FROM tabel1
LEFT JOIN tabel2 ON tabel1.kolom = tabel2.kolom
UNION
SELECT kolom1, kolom2, ...
FROM tabel1
RIGHT JOIN tabel2 ON tabel1.kolom = tabel2.kolom;
</code></pre>

    <h2>23. Menjalankan Query dengan COUNT, AVG, SUM, dll.</h2>
    <pre><code>SELECT COUNT(kolom) FROM nama_tabel WHERE kondisi;
SELECT AVG(kolom) FROM nama_tabel WHERE kondisi;
SELECT SUM(kolom) FROM nama_tabel WHERE kondisi;
</code></pre>

    <h2>24. Grouping dengan GROUP BY</h2>
    <pre><code>SELECT kolom, COUNT(*)
FROM nama_tabel
GROUP BY kolom
HAVING kondisi;
</code></pre>

    <h2>25. Menggunakan ORDER BY untuk Mengurutkan Hasil</h2>
    <pre><code>SELECT kolom1, kolom2, ...
FROM nama_tabel
ORDER BY kolom ASC|DESC;
</code></pre>

    <h2>26. Menggunakan LIMIT untuk Membatasi Hasil</h2>
    <pre><code>SELECT kolom1, kolom2, ...
FROM nama_tabel
ORDER BY kolom ASC|DESC
LIMIT jumlah OFFSET mulai_dari;
</code></pre>

    <h2>27. Membuat Trigger</h2>
    <pre><code>CREATE TRIGGER nama_trigger
AFTER INSERT|UPDATE|DELETE
ON nama_tabel
FOR EACH ROW
BEGIN
    -- Aksi yang dilakukan saat trigger dijalankan
END;
</code></pre>

    <h2>28. Menghapus Trigger</h2>
    <pre><code>DROP TRIGGER nama_trigger;</code></pre>

    <h2>29. Membuat Stored Procedure</h2>
    <pre><code>CREATE PROCEDURE nama_procedure (parameter1 tipe, parameter2 tipe, ...)
BEGIN
    -- Aksi yang dilakukan dalam prosedur
END;
</code></pre>

    <h2>30. Menghapus Stored Procedure</h2>
    <pre><code>DROP PROCEDURE nama_procedure;</code></pre>


</body>

</html>