-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 15 Apr 2025 pada 15.08
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `digitalibrary`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `penulis` varchar(255) NOT NULL,
  `penerbit` varchar(255) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `tahun_terbit` int(11) NOT NULL,
  `deskripsi` longtext NOT NULL,
  `gambar` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `buku`
--

INSERT INTO `buku` (`id_buku`, `judul`, `penulis`, `penerbit`, `id_kategori`, `tahun_terbit`, `deskripsi`, `gambar`) VALUES
(3, 'Pemrograman Web', 'Sandra', 'Erlangga', 7, 2023, 'Dilansir dari laman Wikipedia, pemrograman atau programming adalah proses menulis, menguji dan memperbaiki (debug), dan memelihara kode yang membangun suatu program komputer. Kode ini ditulis dalam berbagai bahasa pemrograman atau sering disebut juga bahasa komputer. Tujuan dari pemrograman adalah untuk memuat suatu program yang dapat melakukan suatu perhitungan atau ‘pekerjaan’ sesuai dengan keinginan pemrogram. Untuk melakukan pemrograman, diperlukan keterampilan dalam algoritma, logika, bahasa pemrograman, dan pada banyak kasus, pengetahuan-pengetahuan lain seperti matematika.\r\n\r\nPemrograman adalah suatu cara dalam membuat satu atau menghubungkan lebih dari satu algoritma dengan menggunakan suatu bahasa pemrograman tertentu sehingga menjadi suatu program komputer. Ada banyak bahasa pemrograman yang dapat digunakan seperti bahasa C, C++, Java, Phyton, dan lain-lain. Setiap bahasa memiliki gaya yang berbeda-beda dalam penggunaannya sehingga memiliki gaya pemrograman yang berbeda pula. Gaya pemrograman ini biasa disebut dengan paradigma pemrograman. Orang yang pandai atau yang menggunakan bahasa pemrograman sering disebut seorang Pemrogram atau Programmer.\r\n\r\nTerciptanya bahasa pemrograman beriringan dengan sejarah ditemukannya mesin dan komputer. Dilansir dari laman Dicoding, cikal bakal bahasa pemrograman pertama kali muncul pada tahun 1822, sebuah mesin bernama Difference Engine diciptakan oleh Charles Babbage. Namun mesin buatan Babbage hanya bisa mengeluarkan satu jenis output. Barulah 10 tahun kemudian Charles Babbage mengembangkan mesin pengolah data itu hingga mencapai versi kedua tahun 1849. Perjuangan Babbage diteruskan oleh anaknya, Henry Prevost dengan membuat kopian dari perhitungan algoritma mesinnya dan mengirim ke berbagai institusi di dunia.\r\n\r\nDi tahun 1854, George Boole menemukan sistem logika yang disebut logika Boole. Logika ini menyatakan hubungan lebih besar, lebih kecil, sama dengan dan tidak sama dengan. Pengembangan logika ini terus berkembang dari tahun ke tahun hingga seorang ilmuwan Jerman bernama Konrad Zuse membuat sebuah mesin kalkulator biner dengan nama Z-1 pada tahun 1935.\r\n\r\nKetika sedang mengembangkan Z-4, Zuse sadar bahwa bahasa pemrograman dengan bahasa mesin terlalu rumit. Bahasa mesin ini tergolong bahasa tingkat rendah, karena hanya kumpulan kode 0 dan 1 (ya dan tidak). Setelah melakukan penelitian selama setahun, pada tahun 1945 barulah tercipta bahasa pemrograman tingkat tinggi pertama didunia, yaitu Plankalkul (Plan Kalkulus). Dengan Plankalkul terbukti bisa meciptakan mesin catur komputer pertama didunia.\r\n\r\nShort Code dicetuskan pada tahun 1949 sebagai bahasa pemrograman tingkat tinggi pertama yang diciptakan oleh John Mauchly. Namun programnya harus ditranslasikan ke dalam bahasa mesin setiap dijalankan sehingga membutuhkan waktu yang cukup lama. Alick Glennie mengembangkan bahasa pemrograman Autocode di awal tahun 1950-an. Bahasa ini menggunakan kompiler yang mengkonversi secara otomatis bahasanya ke bahasa mesin dan pertama kali digunakan pada tahun 1952 untuk komputer Mark 1 di Universitas Manchester.\r\n\r\nJohn W. Backus mengembangkan sebuah bahasa alternatif yang lebih praktis dari bahasa Assembly untuk memprogram IBM 704 mainframe computer dengan nama Formula Translation atau yang kita kenal dengan FORTRAN. Kompiler FORTRAN berhasil diselesaikan pada April 1957. Selanjutnya ada FLOW-MATIC yang dibuat oleh Grace Hopper yang diresmikan pada tahun 1959 dan membawa pengaruh besar untuk pembuatan bahasa pemrograman COBOL (Common Business Oriented Language).\r\n\r\nPerkembangan bahasa pemrograman semakin pesat dengan adanya bahasa C. Dennis Ritchie dan Brian Kernighan menciptakan C awalnya untuk mesin DEC PDP-11. Dengan adanya bahasa C banyak bahasa baru bermunculan seperti C++, Java, dan akan terus berevolusi menjadi semakin mudah digunakan seiring perkembangan zaman.', 'coding.jpeg'),
(33, 'Hujan', 'Tere Liye', 'sekolah', 6, 2002, 'Novel ini mengisahkan percintaan dan perjuangan hidup seorang perempuan bernama Lail. Ketika Lail baru berusia 13 tahun, dirinya harus menjadi seorang anak yatim piatu. Di hari pertama ia sekolah, ada sebuah bencana gunung meletus dan gempa dahsyat sehingga menghancurkan kota di mana ia menetap, bahkan merenggut nyawa ibu serta ayah Lail.\r\n\r\n\r\n\r\nLetusan Gunung Api Purba melebihi letusan dari Gunung Krakatau dan Gunung Api Tambora. Beruntungnya, ia berhasil ditolong dan diselamatkan oleh seorang anak laki-laki berusia 15 tahun, Esok namanya. Ibu Esok tidak meninggal, tetapi kedua kakinya diharuskan diamputasi.\r\n\r\nSelama kurang lebih satu tahun dari bencana tersebut, Lail dan Esok tinggal di sebuah pengungsian, keduanya tidak terpisahkan bagaikan kakak dan adik, semua orang pun mengetahui mereka berdua. Keduanya pun kerap kali membantu petugas pengungsian. Sampai akhirnya, pemerintah memberikan pemberitahuan untuk menutup tempat pengungsian. Hal itulah yang menyebabkan Esok dan Lail menjadi terpisah.\r\n\r\n\r\nLain akan menetap di sebuah panti sosial, sementara Esok nyatanya diangkat menjadi anak oleh salah satu keluarga. Di panti sosial di mana Lail menetap, dirinya mendapat seorang teman, tepatnya teman sekamarnya yang sangat ceria, lucu, dan penuh akan semangat membara bernama Maryam. Maryam mempunyai rambut kribo yang halus.\r\n\r\n\r\nDi panti sosial ada beberapa peraturan yang perlu dipatuhi dan dilaksanakan oleh Lail juga Maryam. Lail yang kadang kala merindukan sosok Esok, membuat mereka berdua mempunyai jadwal pertemuan yang terbilang rutin. Meski hanya satu bulan satu kali, tetapi bagi Lail, hal tersebut adalah momen yang sangat ditunggu-tunggu dan berarti.\r\n\r\nPertemuan keduanya sekadar berbagi cerita dari aktivitas atau kegiatan yang biasa masing-masingnya lakukan. Namun, sayangnya, jadwal rutin tersebut terpaksa berubah ketika Esok harus meneruskan pendidikannya di ibu kota. Lail dan Esok hanya berjumpa ketika liburan semester.\r\n\r\nLail mencoba untuk menyibukkan dirinya dengan berbagai aktivitas yang bermanfaat. Kemudian, Lail dan Maryam mendaftarkan dirinya di sebuah organisasi relawan dan ternyata mereka adalah relawan yang paling muda.\r\n\r\nTak hanya itu, keduanya pun mengukir prestasi, salah satunya adalah mereka ditempatkan pada sektor 2 di mana ada dua kota kembar terletak di hulu dan hilir yang dinyatakan berjarak 50 kilometer. Ketika itu, bendungan di hulu retak, lalu bilamana bendungan tersebut jebol, akan menghancurkan dua kota kembar tersebut.\r\n\r\n\r\nMemang hanya ada satu cara untuk mencapai hilir ketika itu, yakni berlari secepat mungkin dengan terjangan badai yang luar biasa kencangnya. Dengan keberanian dan aksi heroik yang dilakukan oleh Lail dan Maryam, keduanya berhasil memperingati kota itu dan jasa mereka nyatanya membuahkan perhargaan. Kesibukan yang dijalani Lail membuat dirinya mampu mengalihkan rasa rindunya pada Esok.\r\n\r\nEsok setiap kali datang untuk menemui Lail, menaiki sepeda dengan warna merah yang dulu ketika bencana kerap kali mereka gunakan, lalu dilengkapi dengan topi pemberian Lail. Esok menghampirinya tanpa terduga-duga.\r\n\r\n\r\n\r\nNamun, sayangnya, frekuensi pertemuan keduanya pun semakin jarang. Lail dan Esok hanya dapat bertemu selama sekali dalam satu tahun, itu juga apabila Esok tidak sibuk. Lail tidak pernah menghubungi Esok begitupun sebaliknya. Terkadang dirinya menanyakan kabar Esok pada ibu Esok begitupun dengan Esok. Usut punya usut, nyatanya keluarga yang mengadopsi Esok merupakan keluarga dari seorang wali kota.\r\n\r\nSingkat cerita, Esok yang sedang mengerjakan proyek sebuah kapal luar angka, hendak membawa penduduk di bumi ke luar angkasa guna menghindari bencana dahsyat yang dikhawatirkan akan melebihi gunung meletus pada masa itu. Bencana tersebut, yaitu di mana suhu bumi akan semakin memanas yang diakibatkan kerusakan lapisan stratosfer karena keegoisan para manusia bumi.\r\n\r\n\r\nSemenjak peristiwa gunung meletus, iklim di bumi sangat tidak terkendali. Para petinggi dari negara mengadakan Konferensi Tingkat Tinggi (KTT) guna memecahkan personal tersebut. Akhirnya, para petinggi negara subtropis dan tropis berlomba mengirimkan pesawat hingga berkali-kali untuk mengeluarkan dan menyemprotkan gas anti sulfur dioksida di lapisan stratosfer.\r\n\r\nDalam jangka yang terbilang singkat, hal tersebut memang membuat iklim kembali pulih, tetapi persoalan baru justru muncul. Esok dengan kecerdasan yang dimilikinya pun ikut andil dalam proyek tersebut. Namun, sangat disayangkan karena penduduk yang dapat pergi dari bumi tidaklah semua, melainkan dipilih secara random. \r\n\r\n\r\nEsok memiliki dua tiket dalam kapal tersebut. Hingga suatu hari, wali kota menghampiri Lail dan memohon pada Lail apabila ia diberikan tiket oleh Esok, wali kota itu meminta agar tiketnya diberikan pada anaknya, yaitu Claudia. Terjadilah kesalahpahaman dalam kejadian tersebut.\r\n\r\nLail telah tumbuh dan berkembang menjadi sosok yang dewasa, ia seakan memahami dengan perasaan yang tengah dialami dan dirasakannya. Lail membutuhkan sebuah kepastian dari Esok. kemudian, satu hari sebelum hasil pengumuman dari pemerintah, Lail tidak mendapati kabar dari Esok, perasaannya pun menjadi kacau.\r\n\r\n\r\nDi akhir waktu menjelang penerbangan pesawat itu, Lail malah memutuskan untuk masuk ke dalam ruangan modifikasi ingatan. Ia ingin menghilangkan semua beban pikirannya dan menghapus itu semua dari ingatannya. Ternyata, Esok tengah menjalani proses pemindahan data sampai tidak dapat memberikan kabar pada Lail.\r\n\r\n\r\nProses operasi tersebut tidak dapat dihentikan meskipun dirinya telah membuat banyak teknologi mutakhir di seluruh dunia. Namun, Esok terlambat. Akankah, Lail melupakan Esok? ', 'buku1.jpg'),
(34, 'Tentang Kamu', 'Tere Liye', 'Grandmedia', 6, 2012, '“Tentang Kamu” adalah salah satu karya terbaru dari penulis terkenal Tere Liye. Novel ini menghadirkan kisah cinta yang penuh dengan emosi, introspeksi diri, dan pengembangan karakter yang mendalam. Cerita ini berkisah tentang dua tokoh utama, Mia dan Rizal, yang pertemuan mereka yang tak terduga membawa perubahan besar dalam hidup mereka. Mia, seorang perempuan yang penuh dengan keraguan dan kehilangan, menemukan kembali makna hidupnya ketika ia bertemu dengan Rizal, seorang lelaki misterius dengan masa lalu yang rumit.\r\n\r\nTere Liye dengan cermat membangun karakter-karakternya, memungkinkan pembaca untuk merasakan perjalanan emosional mereka seiring dengan perkembangan hubungan mereka. Novel ini juga menggali berbagai tema seperti kehilangan, penyembuhan, dan pentingnya memaafkan diri sendiri. Gaya penulisan Tere Liye yang kaya dengan detail-desain visual yang jelas memungkinkan pembaca untuk merasakan setiap momen dalam cerita. Deskripsi latar tempat dan karakter yang hidup membuat pembaca seolah-olah berada di samping Mia dan Rizal saat mereka menjalani perjalanan cinta mereka.\r\n\r\nNamun, beberapa pembaca mungkin menemukan bahwa novel ini berjalan agak lambat di beberapa bagian, karena penulis cenderung menggali dalam emosi dan pemikiran karakter. Meskipun demikian, hal ini memberikan kekuatan pada novel ini karena memungkinkan pembaca untuk benar-benar terhubung dengan cerita dan karakter-karakternya. Secara keseluruhan, “Tentang Kamu” adalah novel yang memikat dengan karakter-karakter yang mendalam dan cerita cinta yang penuh emosi. Bagi para penggemar karya Tere Liye dan pembaca yang mencari cerita romantis yang dalam, novel ini adalah pilihan yang sangat tepat. Tere Liye sekali lagi berhasil menggambarkan kekuatan cinta dan perjalanan menuju penyembuhan dengan indah melalui kisah Mia dan Rizal.', 'buku2.jpg'),
(35, 'Madilog', 'Tan Malaka', 'Grandmedia', 1, 2022, 'Ditulis di Rawajati dekat pabrik sepatu Kalibata Cililitan Jakarta. Disini saya berdiam dari 15 juli 1942 sampai dengan pertengahan tahun 1943, mempelajari keadaan kota dan kampung Indonesia yang lebih dari 20 tahun ditinggalkan. Waktu yang dipakai buat menulis Madilog, ialah lebih kurang 8 bulan dari 15 juli 1942 sampai dengan 30 maret 1943 (berhenti 15 hari), 720 jam, ialah kira-kira 3 jam sehari.\r\n\r\nBuku yang lain ialah Gabungan Aslia sudah pula setengah di tulis. Tetapi terpaksa ditunda. Sebab yang pertama karena kehabisan uang. Kedua sebab sang Polisi, Yuansa namanya diwaktu itu, sudah 2 kali datang memeriksa dan menggeledah rumah lebih tepat lagi “pondok’’ tempat saya tinggal. Lantaran huruf madilog dan Gabungan Aslia terlampau kecil dan ditaruh di tempat yang tiada mengambil perhatian sama sekali, maka terlindung ia dari mata polisi. Terpeliharalah pula kedua kitab itu dan pengarangnya sendiri seterusnya dari mata dan tongkat kempei Jepang.\r\n\r\nLantaran hawa kediaman saya itu sudah agak panas dan bahaya kelaparan sudah mengintip, maka terpaksalah saya memberhentikan pekerjaan saya meneruskan menulis Gabungan Aslia. Saya bertualang di daerah Banten mencari nafkah sambil memperlindungkan diri pula.\r\n\r\nAkhirnya saya dapat pekerjaan tetap di Tambang Arang, Bayah. Disinilah saya mendapat pekerjaan sedikit lebih tinggi dari romusha biasa, (maklumlah orang tak punya diploma dan surat keterangan!) sampai menjadi pengurus semua romusha dan penduduk kota Bayah dan sekitarnya dalam hal makanan, kesehatan, pulang-pergi dan sakit matinya romusha ribuan orang, dengan perantaraan kantor urusan prajurit pekerja.\r\n\r\nSebagai ketua Badan Pembantu Pembelaan (BPP) dan Badan Pembantu Prajurit Pekerja (BP3), saya akhirnya sampai dipilih menjadi wakil daerah Banten ke kongres Angkatan Muda yang dijanjikan di Jakarta, tetapi tak jadi itu (bulan Juni 1945). Disinilah saya berjumpa dengan pemuda seperti Sukarni, Chairul Saleh, dll. yang sekarang mengambil bagian dalam pergerakan Persatuan Perjuangan. Juga dengan pemuda lainnya umpamanya seorang jurnalis yang amat dikenal di sekitar Bayah ketika itu, tak lebih dan tak kurang dari Bang Bejat, alias Anwar Tjokroaminoto dan saudaranya. Resan minyak ke minyak, resan air ke air, kata pepatah.\r\n\r\nDemikianlah pengarang ini yang pada masa Jepang itu memperkenalkan dirinya dengan nama ILJAS HUSSEIN, dengan jalan memutar sampai juga ke golongan yang dicari yang mulai mengambil bagian besar dalam pergerakan kemerdekaan Indonesia, pada tanggal 17 Agustus 1945, ialah golongan pemuda. Pekerjaan revolusioner di samping pemuda itu sampai sekarang terus berlaku, yakni Persatuan Perjuangan yang sudah mulai menulis sejarah. Atas permintaan pemuda pulalah Madilog sekarang akan disebarkan di antara mereka yang rasanya sanggup menerimanya.\r\n\r\nPena merayap di atas kertas dekat Cililitan, di bawah sayapnya pesawat Jepang yang setiap hari mendengungkan kecerobohannya di atas pondok saya. Madilog ikut lari bersembunyi ke Bayah Banten, ikut pergi mengantarkan romusha ke Jawa tengah dan ikut menggeleng-geleng kepala memperhatikan proklamasi Republik Indonesia. Di belakang sekali ikut pula ditangkap di Surabaya bersama pengarangnya, berhubung dengan gara-gara Tan Malaka palsu………………bahkan hampir saja Madilog hilang.\r\n\r\nBaru 3 tahun sesudah lahirnya itu, Madilog sekarang memperkenalkan dirinya kepada mereka yang sudi menerimanya. Mereka yang sudah mendapat minimum latihan otak, berhati lapang dan seksama serta akhirnya berkemauan keras buat memahamkannya.\r\n\r\nTAN MALAKA\r\n\r\nLembah Bengawan Solo, 15 Maret 1946.', 'download (7).jpg'),
(36, 'Ki Hadjar Dewantara : Putra Keraton Pahlawan Bangsa / Syaiful Hermawan', 'Hermawan', 'C-Klik Media', 1, 2020, 'Tokoh pendidikan Suwardi Suryaningrat yang kerap disapa Ki Hajar Dewantara tidak akan terlupakan sepanjang zama. Ia adalah aktivis dan pemikir besar pada zaman pergerakan nasional sekaligus menteri pendidikan pertama di Indonesia. Istilah ing ngarsa sung tuladha, ing madya mangun karsa, tut wuri handayani tidak asing lagi di telinga setiap anak sekolah di Tanah Air. Istilah tersebut lahir dari pemikiran Ki Hadjar Dewantara yang mengantarkannya ke tanah pengasingan di Belanda karena dianggap membahayakan pemerintahan kolonial waktu itu. Buku ini berisi kisah Ki Hadjar Dewantara dalam memperjuangkan kesetaraan pendidikan di Indonesia agar dapat dimiliki oleh semua lapisasn masyarakat. Suka duka hingga beberapa kali diasingkan oleh pemerintah kolonial Belanda telah ia jalani semasa hidupnya. Bersama dua tokoh Tiga Serangkai lainnya, Ki Hadjar mampu memerdekakan pendidikan di Indonesia. Ia mendirikan Perguruan Taman Siswa yang berpusat di Yogyakarta sebagai bentuk kecintaannya terhadap pendidikan.', '1834.jpg'),
(37, 'Si Kancil dan Buaya', 'Siento Soemiati Soetjipto', 'CV.Cipta Media Edukasi', 16, 2019, 'Melihat buah-buahan yang ranum di seberang sungai, Kancil menjadi sibuk berpikir bagaimana cara menyeberangi sungai. Lalu, \"Wahai buaya, muncullah kalian semua. Saya mendapat perintah dari Raja Sulaiman untuk menghitung kalian!\" seru Kancil.\r\n\r\nKancil berhasil membuat para buaya muncul di permukaan sungai. Setelah mengatakan Raja Sulaiman hendak memberi makan untuk para buaya, Kancil menyuruh semua buaya berbaris di sungai agar ia bisa menghitung mereka. Kancil kemudian menginjak punggung dan kepala buaya satu-persatu hingga ia tiba di seberang sungai. Tapi, saat tiba di seberang sungai, Kancil berkata bahwa ia menyuruh para buaya berbaris hanya karena ia sangat ingin makan buah-buahan di sana. Para buaya yang merasa ditipu Kancil menjadi sangat marah.', 'ID_KB2022121798.jpg'),
(38, 'Malin Kundang', 'Ade Mulyana', 'Cikal Aksara', 16, 2022, 'Suatu ketika, sampailah kapal mereka di kampung tempat Malin dulu dibesarkan. Malin Kundang pun turun dari kapal. Kemudian disambut oleh ibundanya.\r\n\"Malin Kundang, anakku, mengapa kau pergi begitu lama tanpa mengirimkan kabar,\" katanya sambil memeluk Malin.\r\n\r\nMalin Kundang justru malah segera melepaskan pelukan tersebut dan mendorong ibundanya hingga terjatuh.\r\n\r\n\"Wanita tidak tahu diri, sembarangan saja mengaku sebagai ibuku,\" kata Malin kepada ibunya. Malin berpura-pura tidak mengenal ibunya, karena malu melihat ibunya yang sudah tua dan memakai baju compang-camping.\r\n\r\n\"Wanita itu ibumu?,\" tanya istri Malin. \"Tidak, ia hanya seorang pengemis yang pura-pura mengaku sebagai ibuku agar mendapatkan hartaku,\" sahut Malin.\r\n\r\nMelihat tingkah Malin yang congkak di depan istrinya, Mande Rubayah sangat sakit hati. Ia melihat kapal anaknya yang bertolak dari pantai, sambil berdoa dalam hatinya agar Tuhan menghukum anaknya.\r\n\r\nBadai besar kemudian menerjang kapal Malin Kundang sampai seluruh isinya hancur berhamburan. Ternyata serpihan kapal ini berubah menjadi batu karang, termasuk sosok Malin Kundang yang sedang bersimpuh.', 'download (8).jpg'),
(39, 'Tantra Ilmu Kuno Nusantara', 'I Ketut Sandika', 'Grandmedia', 19, 2021, 'Jagat raya bermula dari kehendak Sanghyang Suwung yang misterius. Kehendak itu terekspresi melalui sabda Ong yang mengoyak kehampaan, menciptakan ruang-waktu, menyebar ke segala arah dan membentuk pusaran-pusaran energi yang menempati 8 arah mata angin. Di titik pusatnya sendiri bergetar 2 pusaran energi—yang disebut Siwa-Shakti, Rahman-Rahim, Yang-Yin, dan Lanang-Wadon di beberapa tradisi. 10 pusaran energi itu oleh leluhur Nusantara dilambangkan dengan Dasaksara, 10 aksara mistis, yang membentuk sacred geometry bernama mandala. Melalui getaran aksara-aksara itulah kehidupan tercipta. Aksara adalah cikal-bakal seluruh ciptaan.\r\n\r\nSelaras dengan prinsip holografis, Dasaksara itu pun bersemayam di tubuh manusia selaku jagat alit yang menampung seluruh unsur jagat raya. Tubuh manusia pun tersusun dari aksara-aksara yang bergetar dan membentuk mandala, yang berpusat di inti hati tempat Sanghyang Suwung (Tuhan) bertakhta sebagai Sanghyang Atma (Ruh). Siapa yang mampu mengakses dan mendayagunakan aksara-aksara di tubuhnya, ia akan menjadi manusia yang sakti dan waskita. Lebih dari itu, siapa yang mampu menggulung semua aksara di tubuhnya dan mengembalikannya pada Sanghyang Suwung di inti hatinya, ia akan menjadi manusia sempurna, dan itulah yang disebut moksa. Inilah sesungguhnya ajaran inti Tantra, ilmu kuno Nusantara yang diyakini sejumlah kalangan sebagai ilmu tertua di dunia.\r\n\r\nDidasarkan pada 30 lontar berbahasa Kawi, buku ini membabar hakikat Tantra, hakikat aksara dalam kehidupan, laku Tantra, hingga penyembuhan lewat meditasi aksara, hadir bagi Anda yang haus akan ilmu adiluhung warisan leluhur Nusantara.', '9786026799425_Tantra-Ilmu-Kuno-Nusantara .jpg'),
(41, 'pulang', 'Tere Liye', 'Grandmedia', 6, 2022, 'pulang', 'pulang.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategoribuku`
--

CREATE TABLE `kategoribuku` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategoribuku`
--

INSERT INTO `kategoribuku` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Biografi'),
(6, 'Novel'),
(16, 'Fiksi'),
(18, 'Pengetahuan'),
(19, 'Budaya');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategoribuku_relasi`
--

CREATE TABLE `kategoribuku_relasi` (
  `id_kategoribuku` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `koleksipribadi`
--

CREATE TABLE `koleksipribadi` (
  `id_koleksi` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `tanggal_peminjaman` date NOT NULL,
  `tanggal_pengembalian` date NOT NULL,
  `status_peminjaman` enum('dipinjam','dikembalikan','telat') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`id_peminjaman`, `id_user`, `id_buku`, `tanggal_peminjaman`, `tanggal_pengembalian`, `status_peminjaman`) VALUES
(65, 22, 33, '2025-04-15', '2025-04-15', 'dikembalikan'),
(66, 22, 34, '2025-04-15', '2025-04-15', 'dikembalikan'),
(67, 24, 33, '2025-04-15', '2025-04-15', 'dikembalikan'),
(68, 24, 35, '2025-04-15', '2025-04-15', 'dikembalikan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ulasanbuku`
--

CREATE TABLE `ulasanbuku` (
  `id_ulasan` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `ulasan` text NOT NULL,
  `rating` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ulasanbuku`
--

INSERT INTO `ulasanbuku` (`id_ulasan`, `id_user`, `id_buku`, `ulasan`, `rating`) VALUES
(21, 22, 33, 'sangat bagus', 4),
(22, 22, 34, 'asikk', 4),
(23, 24, 33, 'keren', 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(225) NOT NULL,
  `level` enum('admin','petugas','peminjam') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `email`, `nama_lengkap`, `alamat`, `no_hp`, `level`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'admin@gmail.com', 'administrator', 'Jember', '083856213417', 'admin'),
(5, 'petugas', 'afb91ef692fd08c445e8cb1bab2ccf9c', 'petugas@gmail.com', 'Petugas', 'Jember', '085234214594', 'petugas'),
(22, 'ikbal', '0222bec993b601567a0c9ec443b234ec', 'ikbal@gmail.com', 'ikbal bae', 'Brebes', '', 'peminjam'),
(23, 'ridho', 'f682616b616f9b6ed866839fcb143cb7', 'ridho@gmail.com', 'Ridho M', 'Brebes', '', 'peminjam'),
(24, 'farhan', '6f19798455ebc79a5bc416b287e0e98d', 'farhanrajinsholat@gmail.com', 'farhan', 'Jawa Tengah', '', 'peminjam');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`);

--
-- Indeks untuk tabel `kategoribuku`
--
ALTER TABLE `kategoribuku`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `kategoribuku_relasi`
--
ALTER TABLE `kategoribuku_relasi`
  ADD PRIMARY KEY (`id_kategoribuku`),
  ADD KEY `id_buku` (`id_buku`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `koleksipribadi`
--
ALTER TABLE `koleksipribadi`
  ADD PRIMARY KEY (`id_koleksi`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indeks untuk tabel `ulasanbuku`
--
ALTER TABLE `ulasanbuku`
  ADD PRIMARY KEY (`id_ulasan`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT untuk tabel `kategoribuku`
--
ALTER TABLE `kategoribuku`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `kategoribuku_relasi`
--
ALTER TABLE `kategoribuku_relasi`
  MODIFY `id_kategoribuku` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `koleksipribadi`
--
ALTER TABLE `koleksipribadi`
  MODIFY `id_koleksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_peminjaman` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT untuk tabel `ulasanbuku`
--
ALTER TABLE `ulasanbuku`
  MODIFY `id_ulasan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `kategoribuku_relasi`
--
ALTER TABLE `kategoribuku_relasi`
  ADD CONSTRAINT `kategoribuku_relasi_ibfk_1` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`),
  ADD CONSTRAINT `kategoribuku_relasi_ibfk_2` FOREIGN KEY (`id_kategori`) REFERENCES `kategoribuku` (`id_kategori`);

--
-- Ketidakleluasaan untuk tabel `koleksipribadi`
--
ALTER TABLE `koleksipribadi`
  ADD CONSTRAINT `koleksipribadi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`),
  ADD CONSTRAINT `koleksipribadi_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`);

--
-- Ketidakleluasaan untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`),
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`);

--
-- Ketidakleluasaan untuk tabel `ulasanbuku`
--
ALTER TABLE `ulasanbuku`
  ADD CONSTRAINT `ulasanbuku_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`),
  ADD CONSTRAINT `ulasanbuku_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
