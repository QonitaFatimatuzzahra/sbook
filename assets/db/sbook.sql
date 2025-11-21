-- phpMyAdmin SQL Dump
-- version 4.8.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2022 at 12:32 PM
-- Server version: 10.1.37-MariaDB
-- PHP Version: 5.6.39

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sbook`
--

-- --------------------------------------------------------

--
-- Table structure for table `baca_nanti`
--

CREATE TABLE `baca_nanti` (
  `id_baca_nanti` int(11) NOT NULL,
  `id_cerita` int(11) NOT NULL,
  `id_penulis` int(11) NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `baca_nanti`
--

INSERT INTO `baca_nanti` (`id_baca_nanti`, `id_cerita`, `id_penulis`, `id_user`) VALUES
(5, 15, 10, 5),
(8, 14, 10, 5);

-- --------------------------------------------------------

--
-- Table structure for table `cerita`
--

CREATE TABLE `cerita` (
  `id_cerita` int(11) NOT NULL,
  `id_penulis` int(11) NOT NULL,
  `kategori_cerita` varchar(100) NOT NULL,
  `judul_cerita` varchar(150) NOT NULL,
  `isi_cerita` text NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `cover` varchar(255) NOT NULL,
  `status` varchar(50) NOT NULL,
  `tanggal_publish` varchar(100) NOT NULL,
  `star` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `cerita`
--

INSERT INTO `cerita` (`id_cerita`, `id_penulis`, `kategori_cerita`, `judul_cerita`, `isi_cerita`, `penulis`, `cover`, `status`, `tanggal_publish`, `star`) VALUES
(7, 5, 'horor', 'Bus hantu alas roban', 'Cerita keberadaan bus hantu jurusan Bekasi-Bandung ini tejadi di tahun 1996. Malam itu seorang pengendara motor melewati kawasan Alas Roban saat perjalanan dari Tegal ke Surabaya.\r\n\r\nPengendara itu harus melewati Alas Roban yang pada saat itu belum ada penerangan sama sekali. Suasana semakin mencekam ketika sudah masuk pukul 12 malam.\r\n\r\nUdara dingin jalur tersebut yang berada di tengah hutan membuat bulu kuduk merinding seketika. Terlebih ketika jalur tersebut diguyur hujan.\r\n\r\nKejanggalan mulai terjadi saat kendaraan besar seperti bus mengikuti pengendara motor dari belakang. Bus tersebut bukannya mempercepat lajunya untuk menyalip, malah stabil dengan kecepatan di belakang motor pria itu.\r\n\r\nMerasa aneh, akhirnya pengendara motor memberanikan diri untuk menengok ke belakang. Padahal, banyak orang melarang menengok ke belakang saat berada di Alas Roban, sebab hal buruk akan terjadi.\r\n\r\nBenar saja, saat pengendara motor tersebut menengok ke belakang, yang dia lihat adalah bus usang terlihat seperti bus tahun 70-an. Tidak hanya itu, kondisi bus pun terlihat sangat seram dengan penerangan yang tentunya samar-samar.\r\n\r\nMelihat hal tersebut, ia pun mempercepat laju motornya. Tapi, bus tersebut ternyata ikut \"ngegas\" juga. Bus tersebut selalu tepat berada di belakangnya.\r\n\r\nSampai suatu saat, bus tersebut tancap gas dan menabrak pengendara motor. Tapi, bukannya kecelakaan yang terjadi, melainkan bus itu menembus tubuh pria tersebut dan setelah itu menghilang entah ke mana.', 'FaruqGG', 'Bus hantu alas roban-house-7551753__340.jpg', 'published', '13 December 2022', 4),
(8, 5, 'horor', 'Wewe gombel', 'Wewe gombel adalah cerita hantu Indonesia tertua yang masih ada sampai saat ini. Hantu ini oleh masyarakat dipercaya sebagai wanita yan bunuh diri setelah sebelumnya membunuh suaminya.\r\n\r\nWanita itu tidak bisa memberikan keturunan sehingga suaminya selingkuh dengan wanita lain yang membuatnya tidak berpikir panjang untuk membunuhnya. Ia dipercaya berasal dari daerah Gombel (Semarang) yang dulunya dijadikan sebagai tempat pembunuhan pada masa penjajahan.\r\n\r\nWaktu kedatangan wewe gombel biasanya menjelang maghrib dimana ia akan menculik anak-anak yang berada di luar rumah. Anak-anak tersebut akan dibawa ke alam lain karena dianggap tidak mempunyai rumah.\r\n\r\nDari mitos tersebut, orang tua suka melarang anaknya untuk bepergian keluar rumah ketika waktu maghrib karena bisa diculik oleh wewe gombel. Namun, dibalik itu mitos tersebut tersimpan pesan kepada orang tua agar selalu mengawasi dan memperhatikan anak-anaknya untuk tidak bepergian ke tempat yang berbahaya.\r\n\r\n', 'FaruqGG', 'Wewe gombel-wewe-gombel-komik-fantasteen-the-series_1.jpg', 'published', '13 December 2022', 2),
(9, 5, 'horor', 'Lampor', 'Cerita mistik menjelang maghrib juga beredar luas di kalangan masyarakat Kabupaten Temanggung, Jawa Tengah. Beberapa waktu lalu pengguna tiktok di ramai membicarakan urban legend bernama Lampor.\r\n\r\nOleh beberapa masyarakat, lampor dipercaya sebagai hantu yang membawa keranda terbang yang datang untuk menjemput orang-orang. Sosoknya datang menjelang maghrib, karena itulah masyarakat Temanggung memilih tinggal di dalam rumah daripada beraktivitas di luar.\r\n\r\nKetika diculik lampor, korbannya tidak akan bisa kembali. Meskipun bisa kembali dengan selamat, namun mereka akan menjadi linglung atau gila. Kehadirannya ditandai dengan datangnya angin kencang yang berhembus dari arah selatan.\r\n\r\nCerita mistis tentang lampor beberapa waktu yang lalu sempat diangkat menjadi film dengan dibungkus cerita yang menyeramkan mengenai sosok lampor. Lampor digambarkan sebagai sosok berbadan besar berwarna hitam dengan keranda yang terbang di belakangnya.', 'FaruqGG', 'Lampor-ID_KPB2017MTH07CPKL_S.jpg', 'unpublished', '13 December 2022', 1),
(10, 5, 'horor', 'Keluarga tak kasat mata', 'Cerita yang satu ini sempat viral di forum yang bernama Kaskus. Judul dari kisah tersebut adalah keluarga tak kasat mata. Kisah ini bercerita mengenai seseorang bernama Genta. Usut punya usut, cerita ini bukanlah cerita fiksi, namun berdasarkan dari kisah nyata.\r\n\r\nCerita horor ini dialami langsung oleh Genta ketika masih bekerja di sebuah kantor yang ada di sebuah rumah tua di Yogyakarta. Disini Genta menceritakan banyak kejadian mistis yang Ia alami sendiri.\r\n\r\nMulai dari bertemu dengan sosok yang tidak menyenangkan. Dimana sosok tersebut seringkali mengganggu dirinya dan teman-teman kantornya. Seperti nenek berkerudung, kuntilanak, anak-anak yang berjalan mundur, dan juga hantu sundel bolong yang bernama Siti.', 'FaruqGG', 'Keluarga tak kasat mata-keluarga_tak_kasat_mata.jpg', 'published', '14 December 2022', 1),
(11, 5, 'fantasi', 'Pensil ajaib', 'Laila adalah seorang gadis miskin yang pandai. Sebagian besar waktunya ia gunakan untuk belajar dan juga membantu orangtuanya. Selain itu, Laila juga suka menghabiskan waktunya untuk menggambar.\r\n\r\nSayangnya, kini ia tidak dapat menggambar lagi karena pensil yang dimilikinya sudah hampir habis dan sangat pendek sehingga tidak dapat digunakan lagi. Laila juga tidak bisa membeli pensil baru karena tidak memiliki cukup uang.\r\n\r\nDalam keseharian Laila, ia membantu orangtuanya memunguti plastik yang ada di jalan. Saat tengah mengambil plastik. Laila menemukan ada sebuah pensil yang tergeletak di jalan. Laila mengambilnya dengan senang, ia akan dapat menggambar lagi sepulang mencari plastik.\r\n\r\nSaat dirumah, Laila mulai mengeluarkan pensil yang ia temukan tadi di jalan. Laila mencoba menggambar bunga di kertasnya. Alangkah kaget ia ketika selesai menggambar bunga, tiba-tiba bunga tersebut menjadi bunga sesungguhnya dan tergeletak diatas kertas tempat ia menggambar.\r\n\r\nLaila merasa kaget dan tidak percaya. Ia mulai menggambar ayam untuk memastikan apakah yang ia lihat memang nyata. Sesaat setelah ia menggambar ayam, alangkah kagetnya tiba-tiba di depannya ada seekor ayam hidup yang berkokok sangat kencang.\r\n\r\nKini ia menyadari bahwa ia memiliki sebuah pensil ajaib. Dengan sigap ia segera menggambar berbagai keperluan yang dibutuhkan oleh keluarganya. Ia menggambar beras, makanan, lauk-pauk, uang, dan berbagai kebutuhan lainnya.\r\n\r\nSaat orangtua Laila datang, alangkah kagetnya mereka melihat rumah dipenuhi banyak benda yang mereka butuhkan. Ibunya hampir menangis karena merasa sangat bahagia karena kebutuhan mereka dapat tercukupi.\r\n\r\nMeskipun begitu, Laila menggunakan pensil ajaibnya dengan bijak. Ia tidak sembarangan menciptakan benda dengan pensil ajaibnya. Ia tahu bahwa bersikap berlebihan nantinya akan menimbulkan petaka baik untuk dirinya maupun dengan keluarganya.', 'FaruqGG', 'Pensil ajaib-download.jpg', 'unpublished', '13 December 2022', 1),
(12, 5, 'dongeng', 'Nia In Wonderland', 'Aku baru saja tersadar dan aku terkejut aku ada di mana sekarang?. padahal beberapa saat yang lalu aku sedang tidur di kamarku sambil membaca buku. tapi sekarang aku berada di tengah hutan.\r\n\r\nAku berjalan tanpa arah, mengikuti jalan setapak yang ada di depanku, entah ada di mana aku sekarang, tapi yang jelas aku takut. aku melihat seseorang sedang membelah kayu dengan kapaknya di di depan mataku, seorang anak yang mengayunkan kapaknya ke arah kayu hingga menimbulkan bunyi nyaring, TAK!!!, Dia melakukannya berulang-ulang, aku menyipitkan mataku, untuk melihat jelas wajah anak itu dan sepertinya aku mengenalnya. dia adalah temanku jerry, aku memanggilnya dengan suara lantang dan dia menoleh. aku segera menghampirinya, perasaanku sangat senang karena setidaknya ada orang yang aku kenal.\r\n\r\nâ€œSiapa kau?â€\r\nAku kaget mendengar dia mengatakan itu â€œini aku niaâ€ kataku â€œteman satu kelasmuâ€\r\nâ€œMaaf aku tidak mengenalmuâ€ jawabnya\r\nAku terkejut saat mendengar jawabanya, entah apa dia mungkin terkena amnesia. aku akan menanyakannya sekali lagi, tetapi saat aku ingin bertanya aku mendengar suara teriakan, di ujung sana aku melihat kobaran api yang menyala-nyala menimbulkan asap pekat yang melambung di udara. aku tersentak\r\nâ€œAyo ikut akuâ€ tiba-tiba jerry tersentak, dia menarik pergelangan tanganku dan mengajakku berlari.\r\nâ€œKita mau kemana?â€ Tanyaku\r\nâ€œKita akan ke desa tempat tinggalkuâ€ sahutnya.\r\n\r\nAku hanya terdiam mendengar jawaban, dan kakiku terus berlari di atas rumput hijau, dan kami sampai di desa itu.\r\nAku terkejut saat melihat keadaan desa telah hancur, porak poranda, kepingan bangunan di mana-mana, kobaran api yang menari-nari, mayat-mayat yang bertebaran seperti daun-daun di musim gugur, dan yang melakukan itu semua adalah raksasa besar yang ada di hadapan kami. raksasa hijau itu sangat menakutkan dia menatap jerry dan aku dengan mata merah seramnya.\r\n\r\nJerry menyuruhku bersembunyi dan aku menuruti apa maunya. jerry berlari dengan gagah berani dia berlari ke arah makhluk besar hijau itu, dan baju jerry berubah menjadi baju seorang kesatria dan. jerry terbang dia mengarahkan kapaknya yang bercahaya ke arah monster itu, namun dia berhasil menangkapnya, dan dia menembakan laser dari matanya, laser itu mengenai jerry hingga dia terluka dan terjatuh ke tanah, dan monster itu ingin menginjak jery dengan kaki besarnya. aku memejamkan mata karena tidak ingin melihat pemandangan ini.\r\n\r\nTiba-tiba ada suara muncul di kepalaku suara yang menyuruhku untuk menyelamatkan jerry. Aku kembali membuka mataku dan melihat tubuhku mengeluarkan cahaya sesaat setelah cahaya itu hilang baju piyama yang tadi aku kenakan berubah menjadi baju dress biru yang indah, tapi yang membuat aku terkejut kini aku memiliki sayap di punggungku.\r\n\r\nAku masih takut dengan monster itu tapi aku harus menyelamatkan jerry, aku terbang dengan sayapku. dan tiba-tiba muncul sebuah busur panah di tanganku, aku belum pernah memanah sebelumnya tapi apa salahnya aku mencoba, aku membidik tepat di matanya dan melesatkan anak panah yang bercahaya itu. Dan monster itu pun lenyap.\r\n\r\nAku berhasil mengalahkanya, aku kembali ke wujud semula, dan saat aku menghampiri jerry tiba-tiba tubuhnya menghilang, semuanya menghilang dan tiba-tiba turun hujan. yang membuatku tersadar bahwa semua hanyalah mimpi, aku terbangun dan merasakan celanaku yang basah bukan karena hujan tapi karena aku mengompol. mungkin inilah akibatnya jika tidak berdoa sebelum tidur.', 'FaruqGG', 'Nia In Wonderland-3922435493.jpg', 'unpublished', '13 December 2022', 1),
(13, 5, 'fantasi', 'Istana Bulan', 'Selama perjalanan banyak sekali pohon-pohon dan bunga-bunga indah yang menghiasi pinggiran jalan itu. Aku seperti mendapatkan udara segar ketika menyusuri jalan itu. Setelah sekian lama aku berjalan, akhirnya tibalah aku di sebuah istana yang sangat besar dan megah. Aku ingin masuk ke dalam istana itu dan melihat isi dari istana tersebut. Namun, apa boleh buat aku yang dari antah beranta tidak bisa masuk ke dalam istana itu.\r\n\r\nAku kembali menuju ke tempat awal aku berada dengan membawa rasa kecewa yang cukup besar. Dalam perjalanan pulang aku bertemu dengan seorang putri cantik, ia bernama Elizabeth. Kecantikan yang dimiliki oleh Elizabeth seperti bidadari dan tanpa berpikir panjang aku langsung bertanya, â€œsaat ini aku berada di mana?â€ Elizabeth menjawab, â€œkamu sedang berada di halaman istana bulan.â€ Aku langsung terkejut mendengar jawaban dari Elizabeth.\r\n\r\nKemudian, jam alarm-ku berbunyi, sehingga aku terbangun dari mimpiku itu. Dari mimpi itulah aku selalu berpikir, â€œapakah istana bulan itu benar adanya?â€', 'FaruqGG', 'Istana Bulan-images.jpg', 'unpublished', '13 December 2022', 1),
(14, 10, 'romantis', 'until you die', 'Malam itu seakan mimpi buruk bagi Jeje yang baru saja putus dengan Geo. Mereka memang sudah merasa tidak cocok lagi, sementara itu Jeje lebih memperioritaskan kuliahnya yang telah memasuki babak akhir yaitu membuat skripsi. Geopun sudah merasa sangat bosan dengan Jeje yang cuek terhadapnya, padahal Jejepun sebenarnya juga kurang perhatian dari Geo. Jeje kesal dan kecewa dengan Geo yang keras kepala dan lebih mementingkan egonya, padahal dalam hatinya yang paling dalam dia sangat mencintai Geo lebih dari apapun. Walaupun sudah putus dengan Geo, rasanya Jeje tidak berniat mencari pengganti Geo. Dia lebih memilih fokus pada skripsinya agar dia bisa lulus dengan nilai sempurna dan bisa mendapatkan pekerjaan yang layak untuk masa depannya.\r\n\r\nTernyata sebenarnya Geo sudah mempunyai kekasih baru dan Jejepun masih mengharapkan Geo kembali padanya. Sebelum Jeje mengetahui hal itu, hari-harinya terasa seperti biasa namun setelah dia mengetahuinya, hatinya mulai terasa dicabik-cabik pisau yang sangat tajam dan siap membunuhnya perlahan-lahan. Dia menangis dan menumpahkan semua kesedihannya didepan meja belajarnya. Laptopnya yang menyala dibiarkan begitu saja. Jeje sangat terkejut ketika mengetahui Geo telah menjalin hubungan dengan rekan kerjanya sebulan yang lalu. Jeje merasa sangat terpukul dan kehilangan semangatnya untuk menyelesaikan kembali skripsinya.\r\nSabtu pagi Jeje memutuskan untuk pergi bersama teman dekatnya yaitu Wina, mereka pergi ke kafe tempat biasa mereka menghabiskan waktu senggang ketika sudah pulang dari kampus. Disana Jeje mencurahkan semua perasaan hatinya yang sedang kecewa.\r\nâ€œsebenarnya, yang putusin siapa ? kamu atau Geo?â€ tanya Wina.\r\nâ€œpertamanya Geo marah-marah mulu sama aku, gara-gara katanya aku kurang perhatiin dia padahal aku lagi fokus sama skripsiku dan aku juga bilang ke dia kalau aku juga bosan sama sikap dia yang egois dan juga gak perhatian lagi sama aku, tapi dia jawab itu semua karna aku yang berubahâ€ jawab Jeje sambil menangis.\r\nâ€œmungkin kalian emang udah gak cocok lagi. Kalaupun kalian memang jodoh suatu saat juga balik lagi, aku yakin dehâ€ seru Wina berusaha menenangkan Jeje.\r\nâ€œtapi Win, dia kan udah punya pacar dan semakin kecil kesempatan aku. Apalagi Geo kayanya sayang banget sama pacar barunyaâ€\r\nâ€œJe, cinta itu gak akan menutup kemungkinan apapun. Dunia ini sempit Je dan gak ada yang mustahil kalau kamu berusaha dan yakinâ€\r\nJeje mulai tenang dan menyeka air matanya â€œmakasih ya Win, kamu benarâ€\r\nMulai saat itu Jeje selalu meyakinkan dirinya bahwa suatu saat nanti dia akan kembali pada Geo. memang hatinya hanya ada Geo seorang dan dia tidak pernah ada niat sekecil apapun mencari pengganti Geo apalagi menghapus Geo dari hatinya. Menurutnya Geo seperti pensil warna yang selalu mewarnai hatinya.\r\nWalaupun kini Geo milik orang lain Jeje masih berharap dan yakin suatu saat nanti Geo akan menjadi miliknya lagi dan membuat hari-harinya indah seperti dulu.\r\nJeje sangat merindukan sosok Geo yang dulu selalu menghiburnya dengan candaan yang konyol dan sedikit gila, Geo sangat pandai bernyanyi dan membuat Jeje sangat merasa nyaman berada didekatnya dan Geopun hafal semua daftar favourite Jeje. Mulai dari makanan, minuman, warna, tempat, lagu dan idola. Dulu, Geo seperti buku harian berjalan bagi Jeje. Geo tidak pernah lelah mendengar keluhan Jeje, mendengar cerita senangnya Jeje dan Geo tidak pernah sekalipun genit dengan cewek manapun ketika berada didekat Jeje maupun berada jauh dari Jeje. Tapi satu hal kekurangan dari Geo yaitu egois. Geo tidak suka kalau Jeje tidak mendengarkan kata-katanya, Geo membenci Jeje ketika jalan dengan teman cowok tanpa sepengtahuannya, dan Geo sangat posesif pada Jeje. Kemanapun Jeje pergi, sebelumnya harus memberitahukan Geo dan apapun yang Jeje ingin lakukan harus sesuai izinnya. Walaupun Geo yang selalu membuatnya pusing kepala, tapi dibalik itu semua Jeje sadar bahwa Geo sangat mencintainya. Tapi itu semua seakan mengikis dan tak berbekas ketika Geo telah menemukan kekasih baru.\r\nAir mata Jeje jatuh ketika memandang foto Geo. Setiap malam sebelum tidur, dia selalu memandangi foto Geo. â€œGeo, seandainya kamu tahu. Aku sangat menyesal telah membiarkan kamu pergi. Aku harap kamu tahu, disini aku kesepian dan sangat merindukan kamuâ€ gumam Jeje. Sebelum matanya terpejam, tiba-tiba pintu kamarnya ada yang mengetuk. Jeje segera membuka pintu kamarnya dan melihat mama yang berdiri sambil membawa sebuah plastik belanjaan yang terdapat nama merk pakaian yang terkenal.\r\nâ€œhay sayangggg, mama pulang. Ini oleh-oleh untuk kamuâ€ seru mamanya sambil mencium kening Jeje dan menyodorkan plastik belanjaan tersebut.\r\nâ€œaku kangen banget sama mama, udah sebulan ya kira-kira mama di Amerikaâ€ manja Jeje.\r\nâ€œmaaf ya sayang, semua inikan untuk pekerjaan. Kalo mama gak kerja siapa nanti yang biayain kamu kuliah?â€\r\nJeje terhenyak â€œaku bangga deh sama mama, setelah kepergian papa, mama berusaha jadi dua sosok sekaligus untuk akuâ€\r\nâ€œtapi maaf ya, mama jadi jarang dirumah untuk kamu. Pekerjaan mama sangat banyak sayang dan mama juga lagi buat bisnis baru jadi sepertinya sampai akhir tahun mama sangat sibukâ€\r\nâ€œtapi nanti mama bisa dateng kan di acara wisudaan aku?â€\r\nâ€œnanti mama usahain ya sayang, sekarang kamu tidur gihâ€\r\nJeje hanya bisa mengembangkan senyumnya dan kembali naik ke ranjang. Tinggal beberapa minggu lagi dia sudah di wisuda dan mendapatkan gelar sarjana, setelah sukses berjuang menyelesaikan skripsinya walaupun terganggu dengan pikirannya tentang Geo tapi dia berhasil melewati sidangnya. Dalam hati Jeje masih berharap akan kembali ke pelukan Geo karna Jeje sangat mencintai Geo. Selama ini dia berjuang untuk mendapatkan nilai yang bagus agar Geo bisa bangga dengannya dan juga membanggakan mamanya.\r\nDan pada saat harinya datang dimana Jeje mengenakan baju toga. Air matanyapun meluncur perlahan dan membasahi wajahnya yang dipenuhi make-up. Dia terlihat gagah dan sangat cantik. Dia berusaha untuk terus tersenyum walaupun sebenarnya dia sedang kecewa karna mamanya tidak bisa datang dihari itu dan tidak ada satupun keluarga Jeje yang datang pada saat itu.\r\nâ€œJe, keluarga kamu gak ada yang dateng?â€ tanya Wina dengan lembut.\r\nJeje menggelengkan kepala â€œmama aku kerja dan saudaraku kan kebanyakan tinggal di bandungâ€\r\nâ€œterus kamu gak foto disaat moment seperti ini?â€\r\nâ€œpasti dong, aku mau foto sama kamuâ€ Jeje tersenyum lebar.\r\nKini Jejepun sudah resmi menjadi sarjana kedokteran dan ingin mendirikan klinik sendiri dirumahnya. Ada keinginan untuk melanjutkan kuliahnya lagi tapi sepertinya Jeje ingin mengumpulkan biaya sendiri untuk kuliahnya nanti. Dia tidak ingin membebani mamanya. Jeje ingin mamanya meringani pekerjaannya bahkan berhenti bekerja dan ini saatnya Jeje yang bekerja keras, tapi ternyata mamanya tetap ingin bekerja sampai dia pensiun nanti.\r\nSetelah ini, Jeje benar-benar tidak tahu harus berbuat apa untuk perasaannya. Dia ingin sekali kembali pada Geo tapi apa yang harus dia lakukan? Tidak mungkin tiba-tiba dia datang dihadapan Geo dan meminta untuk kembali padanya sementara Geo masih menjalin hubungan dengan Sarah. Tapi ternyata Geo ingin bertemu dengan Jeje, diluar dugaan Jeje kalau Geo ingin menemuinya.\r\nMinggu malam Geo dan Jeje sepakat untuk bertemu di sebuah restauran yang tidak jauh dari rumah Jeje. Malam itu Jeje ingin terlihat cantik didepan Geo dan ingin mengungkapkan perasaannya ke Geo dan ternyata Geopun ingin memberitahukan sesuatu pada Jeje.\r\nSaat Jeje masuk ke dalam restauran dia mulai berjalan perlahan menuju sebuah meja yang sudah ditempati Geo seorang. Matanya langsung berbinar dan senyumnya tak henti mengembang, jantungnya pun mulai tak menentu detakannya. Rasanya Jeje ingin langsung berlari dan memeluk Geo tapi dia harus terima kenyataan bahwa kini Geo bukanlah kekasihnya.\r\nâ€œhay Geoâ€ sapa hangat Jeje pertama kali.\r\nâ€œhay juga Jeje, kamu cantik bangetâ€ Geo memuja.\r\nGeo mempersilahkan Jeje untuk duduk disalah satu kursi meja tersebut dan mereka sedikit gugup dan ada sedikit perasaan yang berbeda.\r\nâ€œJe, selamat ya sekarang kamu udah resmi jadi sarjana kedokteranâ€\r\nâ€œmakasih Geâ€\r\nâ€œterus, rencananya kamu mau kerja di puskesmas atau dirumah sakit?â€\r\nâ€œemm aku mau buka klinik kecil-kecilan dirumahâ€\r\nâ€œwaah aku boleh kan berobat sama kamu?â€\r\nâ€œbolehlah, malah gratis deh untuk kamu tapi obatnya bayar ya. Heheâ€\r\nâ€œhahaha itu sama aja dongâ€\r\nRasanya Jeje menemukan keceriaannya seperti dulu. Jeje merenung sesaat dan dia masih tidak percaya bahwa Geo sudah tidak lagi menjadi pacarnya. Jeje merasa bahwa Geo terlalu dekat dengannya dan membuat Jeje rindu sekali dengan Geo. Geo yang saat itu terlihat sangat gembira seperti menyimpan sesuatu dan Jejepun ingin mengungkapkan perasaannya.\r\nâ€œGeo, aku mau ngomong sesuatu sama kamuâ€\r\nâ€œoh ya? Aku juga, makanya aku ajak kamu ketemuan disini. Kalo gitu kamu duluan deh yang ngomongâ€\r\nâ€œemm kamu ajadeh Geâ€\r\nâ€œlady first, pleaseâ€\r\nJeje tersenyum dan berusaha tenang â€œsebenarnya,,aku masih cinta banget sama kamu Geâ€\r\nGeo terhenyak â€œkenapa?â€ katanya sedikit gugup dan merasa setengah percaya.\r\nâ€œdan memang aku mencintai kamu Ge, waktu kita putus rasanya aku nyesel banget padahal aku gak bisa tanpa kamu. Hari-hari akutuh seakan suram tanpa kamu. Aku mau kita kaya dulu Geâ€\r\nâ€œJe, apa kamu tau? Aku udah punya pacarâ€ ucap Geo perlahan dan datar.\r\nâ€œiya aku tau, tapi aku yakin, kamu cuma jadiin dia pelarian dari akukan? Kamu cintanya sama akukan Ge? Jujur ya demi apapun, akutuh gak ada niat untuk buat kamu kecewa dan putusin kamu. Waktu itu aku cuma mau fokus untuk skripsi aku, aku mau membanggakan mama dan almarhum papa aku, juga kamu Ge. Aku berusaha keras untuk fokus sama kuliah aku agar aku bisa sukses dan nikah sama kamu Ge. Dan setelah aku putus sama kamu, aku masih berharap kamu bisa balik sama aku dan melanjutkan hubungan kitaâ€ kata Jeje.\r\nGeopun sangat tidak menyangkanya dan termenung sesaat â€œJe, emangnya gak ada yang lebih baik dari aku?â€\r\nâ€œaku rasa gak ada, karna hati aku cukup untuk memilih kamu Ge. Gak ada kepikiran untuk cari pengganti kamu, karna aku cuma cinta sama kamu. Sampai kapapun aku tetap mencintai kamu Geâ€ Jeje menggenggam tangan Geo.\r\nGeopun luluh â€œtapi Je, kamu harus terima kenyataanâ€ dengan berat hati Geopun mengatakan â€œaku mau tunangan sama Sarah, minggu depan dan tiga bulan lagi kita akanâ€¦..menikahâ€\r\nTiba-tiba Jeje merasa ditikam pisau tajam dari Geo. Air matanyapun seakan berteriak dan sekejap aliran darahnya memebeku. Bibirnyapun terasa kaku untuk bicara. Jeje hanya bisa menangis.\r\nâ€œmaaf Je, aku rasa kita harus masing-masingâ€ Geopun tidak sadar mengeluarkan air matanya.\r\nPada saat hari pertunangan Geopun dia tidak bisa datang karna badannya terasa berat untuk beranjak. Dia sakit. Jeje berusaha untuk mengobati dirinya sendiri, tapi sebenarnya bukan fisiknya yang sakit melainkan hatinya yang sedang sakit parah. Hari demi haripun Jeje merasakan sakit kepala yang teramat sakit dirasakannya. Ternyata dia terkena penyakit vertigo tapi Jeje menganggap penyakitnya tidak terlalu penting. Dia ingin mengumpulkan semangat untuk mendirikan klinik dirumahnya. Dia ingin menyibukkan hari-harinya agar bisa terlupa dengan bebannya dan sakit hatinya.\r\nTapi beberapa hari kemudian, setelah kliniknya sudah aktif, kesehatannyapun semakin menurun. Tapi Jejepun tidak memperdulikannya, dia ingin terlihat sehat dan ingin membantu orang-orang yang datang ke kliniknya. Jeje memang baik hati, setiap pasiennya tidak dikenakan biaya apapun hanya saja dikenakan biaya dari obatnya saja. Jeje merasa dia tidak perlu uang karna mamanyapun masih bekerja dan masih bisa mengeluarkan sedikit biaya sehari-hari untuknya. Sebenarnya Jeje tahu bahwa penyakitnya sudah sangat parah, tapi Jeje tidak ingin mamanya tahu dan menambahkan beban pikiran mamanya. Jeje berusaha untuk tegar dan kuat melawan penyakitnya. Jeje masih sanggup untuk tersenyum pada pasien-pasiennya.\r\nTapi pada akhirnya, Jeje pingsan pada saat memeriksa salah satu pasiennya. Dia langsung dibawa kerumah sakit dan mendapatkan perawatan intensif. Setelah dibawa ke ruang rawat inap, belum ada satupun orang yang menjenguknya karna mamanya sedang keluar kota. Ketika mamanya menelfonnya, Jeje berusaha untuk membuat keadaan baik-baik saja, dia tidak ingin membuat mamanya khawatir dan cemas dengan keadaannya. Dan akhirnya ada satu orang pertama yang menjenguknya, dia adalah Wina.\r\nâ€œWin, kalo nanti aku pergi lebih cepat. Tolong ya, kasih surat ini ke Geo. Tapi kamu janji, kasih surat ini pada saat hari pernikahannya berlangsungâ€ pesan Jeje.\r\nDisaat hari pernikahan Geo dan Sarah berlangsung. Sebuah surat yang dibuatkan Jeje untuk Geo sebelum akhirnya dia menghembuskan nafasnya terakhir, menjelaskan bahwa Jeje sangat mencintai Geo sampai akhir waktunya. Ketika Wina menyalami Geo, surat itupun telah dipegang Geo dan Geo tidak membukanya langsung. Pada saat acara resepsi selesai, dia pergi ke kamar kecil untuk membuka surat itu. Dan ternyata isi surat yang ditulis Jeje dua hari yang lalu adalah..\r\nâ€œAku tahu, ketika kamu buka surat ini kamu sedang berbahagia atas pernikahan kamu. Aku juga ikut senang dan bahagia atas pernikahan kamu dan Sarah. Semoga Sarah menjadi pendamping yang terbaik untuk kamu selamanya. Tapi kamu harus tahu satu hal bahwa aku juga selalu mencintai kamu walaupun sekarang kita sudah berbeda alam dan percayalah aku selalu ada disetiap senyum kamu dan aku selalu abadi untuk kamuâ€\r\n\r\n\r\n\r\nKonten ini telah tayang di Kompasiana.com dengan judul \"Kisah Romantis Wanita yang Mencintai Pria sampai Mati - Cinta Mati\", Klik untuk baca:\r\nhttps://www.kompasiana.com/imamalfarizi/54f73560a333114a6d8b46d1/kisah-romantis-wanita-yang-mencintai-pria-sampai-mati-cinta-mati\r\n\r\nKreator: Imam Alfarizi Hakiki\r\n\r\n\r\n\r\nKompasiana adalah platform blog. Konten ini menjadi tanggung jawab bloger dan tidak mewakili pandangan redaksi Kompas.\r\n\r\nTulis opini Anda seputar isu terkini di Kompasiana.com', 'razor gebor gebor', 'until you die-d0565f262e6245b836750fb2f308eccf.jpg', 'published', '13 December 2022', 4),
(15, 10, 'romantis', 'tiga kata itu tidak cukup', 'Malam itu seakan mimpi buruk bagi Jeje yang baru saja putus dengan Geo. Mereka memang sudah merasa tidak cocok lagi, sementara itu Jeje lebih memperioritaskan kuliahnya yang telah memasuki babak akhir yaitu membuat skripsi. Geopun sudah merasa sangat bosan dengan Jeje yang cuek terhadapnya, padahal Jejepun sebenarnya juga kurang perhatian dari Geo. Jeje kesal dan kecewa dengan Geo yang keras kepala dan lebih mementingkan egonya, padahal dalam hatinya yang paling dalam dia sangat mencintai Geo lebih dari apapun. Walaupun sudah putus dengan Geo, rasanya Jeje tidak berniat mencari pengganti Geo. Dia lebih memilih fokus pada skripsinya agar dia bisa lulus dengan nilai sempurna dan bisa mendapatkan pekerjaan yang layak untuk masa depannya.\r\n\r\nTernyata sebenarnya Geo sudah mempunyai kekasih baru dan Jejepun masih mengharapkan Geo kembali padanya. Sebelum Jeje mengetahui hal itu, hari-harinya terasa seperti biasa namun setelah dia mengetahuinya, hatinya mulai terasa dicabik-cabik pisau yang sangat tajam dan siap membunuhnya perlahan-lahan. Dia menangis dan menumpahkan semua kesedihannya didepan meja belajarnya. Laptopnya yang menyala dibiarkan begitu saja. Jeje sangat terkejut ketika mengetahui Geo telah menjalin hubungan dengan rekan kerjanya sebulan yang lalu. Jeje merasa sangat terpukul dan kehilangan semangatnya untuk menyelesaikan kembali skripsinya.\r\nSabtu pagi Jeje memutuskan untuk pergi bersama teman dekatnya yaitu Wina, mereka pergi ke kafe tempat biasa mereka menghabiskan waktu senggang ketika sudah pulang dari kampus. Disana Jeje mencurahkan semua perasaan hatinya yang sedang kecewa.\r\nâ€œsebenarnya, yang putusin siapa ? kamu atau Geo?â€ tanya Wina.\r\nâ€œpertamanya Geo marah-marah mulu sama aku, gara-gara katanya aku kurang perhatiin dia padahal aku lagi fokus sama skripsiku dan aku juga bilang ke dia kalau aku juga bosan sama sikap dia yang egois dan juga gak perhatian lagi sama aku, tapi dia jawab itu semua karna aku yang berubahâ€ jawab Jeje sambil menangis.\r\nâ€œmungkin kalian emang udah gak cocok lagi. Kalaupun kalian memang jodoh suatu saat juga balik lagi, aku yakin dehâ€ seru Wina berusaha menenangkan Jeje.\r\nâ€œtapi Win, dia kan udah punya pacar dan semakin kecil kesempatan aku. Apalagi Geo kayanya sayang banget sama pacar barunyaâ€\r\nâ€œJe, cinta itu gak akan menutup kemungkinan apapun. Dunia ini sempit Je dan gak ada yang mustahil kalau kamu berusaha dan yakinâ€\r\nJeje mulai tenang dan menyeka air matanya â€œmakasih ya Win, kamu benarâ€\r\nMulai saat itu Jeje selalu meyakinkan dirinya bahwa suatu saat nanti dia akan kembali pada Geo. memang hatinya hanya ada Geo seorang dan dia tidak pernah ada niat sekecil apapun mencari pengganti Geo apalagi menghapus Geo dari hatinya. Menurutnya Geo seperti pensil warna yang selalu mewarnai hatinya.\r\nWalaupun kini Geo milik orang lain Jeje masih berharap dan yakin suatu saat nanti Geo akan menjadi miliknya lagi dan membuat hari-harinya indah seperti dulu.\r\nJeje sangat merindukan sosok Geo yang dulu selalu menghiburnya dengan candaan yang konyol dan sedikit gila, Geo sangat pandai bernyanyi dan membuat Jeje sangat merasa nyaman berada didekatnya dan Geopun hafal semua daftar favourite Jeje. Mulai dari makanan, minuman, warna, tempat, lagu dan idola. Dulu, Geo seperti buku harian berjalan bagi Jeje. Geo tidak pernah lelah mendengar keluhan Jeje, mendengar cerita senangnya Jeje dan Geo tidak pernah sekalipun genit dengan cewek manapun ketika berada didekat Jeje maupun berada jauh dari Jeje. Tapi satu hal kekurangan dari Geo yaitu egois. Geo tidak suka kalau Jeje tidak mendengarkan kata-katanya, Geo membenci Jeje ketika jalan dengan teman cowok tanpa sepengtahuannya, dan Geo sangat posesif pada Jeje. Kemanapun Jeje pergi, sebelumnya harus memberitahukan Geo dan apapun yang Jeje ingin lakukan harus sesuai izinnya. Walaupun Geo yang selalu membuatnya pusing kepala, tapi dibalik itu semua Jeje sadar bahwa Geo sangat mencintainya. Tapi itu semua seakan mengikis dan tak berbekas ketika Geo telah menemukan kekasih baru.\r\nAir mata Jeje jatuh ketika memandang foto Geo. Setiap malam sebelum tidur, dia selalu memandangi foto Geo. â€œGeo, seandainya kamu tahu. Aku sangat menyesal telah membiarkan kamu pergi. Aku harap kamu tahu, disini aku kesepian dan sangat merindukan kamuâ€ gumam Jeje. Sebelum matanya terpejam, tiba-tiba pintu kamarnya ada yang mengetuk. Jeje segera membuka pintu kamarnya dan melihat mama yang berdiri sambil membawa sebuah plastik belanjaan yang terdapat nama merk pakaian yang terkenal.\r\nâ€œhay sayangggg, mama pulang. Ini oleh-oleh untuk kamuâ€ seru mamanya sambil mencium kening Jeje dan menyodorkan plastik belanjaan tersebut.\r\nâ€œaku kangen banget sama mama, udah sebulan ya kira-kira mama di Amerikaâ€ manja Jeje.\r\nâ€œmaaf ya sayang, semua inikan untuk pekerjaan. Kalo mama gak kerja siapa nanti yang biayain kamu kuliah?â€\r\nJeje terhenyak â€œaku bangga deh sama mama, setelah kepergian papa, mama berusaha jadi dua sosok sekaligus untuk akuâ€\r\nâ€œtapi maaf ya, mama jadi jarang dirumah untuk kamu. Pekerjaan mama sangat banyak sayang dan mama juga lagi buat bisnis baru jadi sepertinya sampai akhir tahun mama sangat sibukâ€\r\nâ€œtapi nanti mama bisa dateng kan di acara wisudaan aku?â€\r\nâ€œnanti mama usahain ya sayang, sekarang kamu tidur gihâ€\r\nJeje hanya bisa mengembangkan senyumnya dan kembali naik ke ranjang. Tinggal beberapa minggu lagi dia sudah di wisuda dan mendapatkan gelar sarjana, setelah sukses berjuang menyelesaikan skripsinya walaupun terganggu dengan pikirannya tentang Geo tapi dia berhasil melewati sidangnya. Dalam hati Jeje masih berharap akan kembali ke pelukan Geo karna Jeje sangat mencintai Geo. Selama ini dia berjuang untuk mendapatkan nilai yang bagus agar Geo bisa bangga dengannya dan juga membanggakan mamanya.\r\nDan pada saat harinya datang dimana Jeje mengenakan baju toga. Air matanyapun meluncur perlahan dan membasahi wajahnya yang dipenuhi make-up. Dia terlihat gagah dan sangat cantik. Dia berusaha untuk terus tersenyum walaupun sebenarnya dia sedang kecewa karna mamanya tidak bisa datang dihari itu dan tidak ada satupun keluarga Jeje yang datang pada saat itu.\r\nâ€œJe, keluarga kamu gak ada yang dateng?â€ tanya Wina dengan lembut.\r\nJeje menggelengkan kepala â€œmama aku kerja dan saudaraku kan kebanyakan tinggal di bandungâ€\r\nâ€œterus kamu gak foto disaat moment seperti ini?â€\r\nâ€œpasti dong, aku mau foto sama kamuâ€ Jeje tersenyum lebar.\r\nKini Jejepun sudah resmi menjadi sarjana kedokteran dan ingin mendirikan klinik sendiri dirumahnya. Ada keinginan untuk melanjutkan kuliahnya lagi tapi sepertinya Jeje ingin mengumpulkan biaya sendiri untuk kuliahnya nanti. Dia tidak ingin membebani mamanya. Jeje ingin mamanya meringani pekerjaannya bahkan berhenti bekerja dan ini saatnya Jeje yang bekerja keras, tapi ternyata mamanya tetap ingin bekerja sampai dia pensiun nanti.\r\nSetelah ini, Jeje benar-benar tidak tahu harus berbuat apa untuk perasaannya. Dia ingin sekali kembali pada Geo tapi apa yang harus dia lakukan? Tidak mungkin tiba-tiba dia datang dihadapan Geo dan meminta untuk kembali padanya sementara Geo masih menjalin hubungan dengan Sarah. Tapi ternyata Geo ingin bertemu dengan Jeje, diluar dugaan Jeje kalau Geo ingin menemuinya.\r\nMinggu malam Geo dan Jeje sepakat untuk bertemu di sebuah restauran yang tidak jauh dari rumah Jeje. Malam itu Jeje ingin terlihat cantik didepan Geo dan ingin mengungkapkan perasaannya ke Geo dan ternyata Geopun ingin memberitahukan sesuatu pada Jeje.\r\nSaat Jeje masuk ke dalam restauran dia mulai berjalan perlahan menuju sebuah meja yang sudah ditempati Geo seorang. Matanya langsung berbinar dan senyumnya tak henti mengembang, jantungnya pun mulai tak menentu detakannya. Rasanya Jeje ingin langsung berlari dan memeluk Geo tapi dia harus terima kenyataan bahwa kini Geo bukanlah kekasihnya.\r\nâ€œhay Geoâ€ sapa hangat Jeje pertama kali.\r\nâ€œhay juga Jeje, kamu cantik bangetâ€ Geo memuja.\r\nGeo mempersilahkan Jeje untuk duduk disalah satu kursi meja tersebut dan mereka sedikit gugup dan ada sedikit perasaan yang berbeda.\r\nâ€œJe, selamat ya sekarang kamu udah resmi jadi sarjana kedokteranâ€\r\nâ€œmakasih Geâ€\r\nâ€œterus, rencananya kamu mau kerja di puskesmas atau dirumah sakit?â€\r\nâ€œemm aku mau buka klinik kecil-kecilan dirumahâ€\r\nâ€œwaah aku boleh kan berobat sama kamu?â€\r\nâ€œbolehlah, malah gratis deh untuk kamu tapi obatnya bayar ya. Heheâ€\r\nâ€œhahaha itu sama aja dongâ€\r\nRasanya Jeje menemukan keceriaannya seperti dulu. Jeje merenung sesaat dan dia masih tidak percaya bahwa Geo sudah tidak lagi menjadi pacarnya. Jeje merasa bahwa Geo terlalu dekat dengannya dan membuat Jeje rindu sekali dengan Geo. Geo yang saat itu terlihat sangat gembira seperti menyimpan sesuatu dan Jejepun ingin mengungkapkan perasaannya.\r\nâ€œGeo, aku mau ngomong sesuatu sama kamuâ€\r\nâ€œoh ya? Aku juga, makanya aku ajak kamu ketemuan disini. Kalo gitu kamu duluan deh yang ngomongâ€\r\nâ€œemm kamu ajadeh Geâ€\r\nâ€œlady first, pleaseâ€\r\nJeje tersenyum dan berusaha tenang â€œsebenarnya,,aku masih cinta banget sama kamu Geâ€\r\nGeo terhenyak â€œkenapa?â€ katanya sedikit gugup dan merasa setengah percaya.\r\nâ€œdan memang aku mencintai kamu Ge, waktu kita putus rasanya aku nyesel banget padahal aku gak bisa tanpa kamu. Hari-hari akutuh seakan suram tanpa kamu. Aku mau kita kaya dulu Geâ€\r\nâ€œJe, apa kamu tau? Aku udah punya pacarâ€ ucap Geo perlahan dan datar.\r\nâ€œiya aku tau, tapi aku yakin, kamu cuma jadiin dia pelarian dari akukan? Kamu cintanya sama akukan Ge? Jujur ya demi apapun, akutuh gak ada niat untuk buat kamu kecewa dan putusin kamu. Waktu itu aku cuma mau fokus untuk skripsi aku, aku mau membanggakan mama dan almarhum papa aku, juga kamu Ge. Aku berusaha keras untuk fokus sama kuliah aku agar aku bisa sukses dan nikah sama kamu Ge. Dan setelah aku putus sama kamu, aku masih berharap kamu bisa balik sama aku dan melanjutkan hubungan kitaâ€ kata Jeje.\r\nGeopun sangat tidak menyangkanya dan termenung sesaat â€œJe, emangnya gak ada yang lebih baik dari aku?â€\r\nâ€œaku rasa gak ada, karna hati aku cukup untuk memilih kamu Ge. Gak ada kepikiran untuk cari pengganti kamu, karna aku cuma cinta sama kamu. Sampai kapapun aku tetap mencintai kamu Geâ€ Jeje menggenggam tangan Geo.\r\nGeopun luluh â€œtapi Je, kamu harus terima kenyataanâ€ dengan berat hati Geopun mengatakan â€œaku mau tunangan sama Sarah, minggu depan dan tiga bulan lagi kita akanâ€¦..menikahâ€\r\nTiba-tiba Jeje merasa ditikam pisau tajam dari Geo. Air matanyapun seakan berteriak dan sekejap aliran darahnya memebeku. Bibirnyapun terasa kaku untuk bicara. Jeje hanya bisa menangis.\r\nâ€œmaaf Je, aku rasa kita harus masing-masingâ€ Geopun tidak sadar mengeluarkan air matanya.\r\nPada saat hari pertunangan Geopun dia tidak bisa datang karna badannya terasa berat untuk beranjak. Dia sakit. Jeje berusaha untuk mengobati dirinya sendiri, tapi sebenarnya bukan fisiknya yang sakit melainkan hatinya yang sedang sakit parah. Hari demi haripun Jeje merasakan sakit kepala yang teramat sakit dirasakannya. Ternyata dia terkena penyakit vertigo tapi Jeje menganggap penyakitnya tidak terlalu penting. Dia ingin mengumpulkan semangat untuk mendirikan klinik dirumahnya. Dia ingin menyibukkan hari-harinya agar bisa terlupa dengan bebannya dan sakit hatinya.\r\nTapi beberapa hari kemudian, setelah kliniknya sudah aktif, kesehatannyapun semakin menurun. Tapi Jejepun tidak memperdulikannya, dia ingin terlihat sehat dan ingin membantu orang-orang yang datang ke kliniknya. Jeje memang baik hati, setiap pasiennya tidak dikenakan biaya apapun hanya saja dikenakan biaya dari obatnya saja. Jeje merasa dia tidak perlu uang karna mamanyapun masih bekerja dan masih bisa mengeluarkan sedikit biaya sehari-hari untuknya. Sebenarnya Jeje tahu bahwa penyakitnya sudah sangat parah, tapi Jeje tidak ingin mamanya tahu dan menambahkan beban pikiran mamanya. Jeje berusaha untuk tegar dan kuat melawan penyakitnya. Jeje masih sanggup untuk tersenyum pada pasien-pasiennya.\r\nTapi pada akhirnya, Jeje pingsan pada saat memeriksa salah satu pasiennya. Dia langsung dibawa kerumah sakit dan mendapatkan perawatan intensif. Setelah dibawa ke ruang rawat inap, belum ada satupun orang yang menjenguknya karna mamanya sedang keluar kota. Ketika mamanya menelfonnya, Jeje berusaha untuk membuat keadaan baik-baik saja, dia tidak ingin membuat mamanya khawatir dan cemas dengan keadaannya. Dan akhirnya ada satu orang pertama yang menjenguknya, dia adalah Wina.\r\nâ€œWin, kalo nanti aku pergi lebih cepat. Tolong ya, kasih surat ini ke Geo. Tapi kamu janji, kasih surat ini pada saat hari pernikahannya berlangsungâ€ pesan Jeje.\r\nDisaat hari pernikahan Geo dan Sarah berlangsung. Sebuah surat yang dibuatkan Jeje untuk Geo sebelum akhirnya dia menghembuskan nafasnya terakhir, menjelaskan bahwa Jeje sangat mencintai Geo sampai akhir waktunya. Ketika Wina menyalami Geo, surat itupun telah dipegang Geo dan Geo tidak membukanya langsung. Pada saat acara resepsi selesai, dia pergi ke kamar kecil untuk membuka surat itu. Dan ternyata isi surat yang ditulis Jeje dua hari yang lalu adalah..\r\nâ€œAku tahu, ketika kamu buka surat ini kamu sedang berbahagia atas pernikahan kamu. Aku juga ikut senang dan bahagia atas pernikahan kamu dan Sarah. Semoga Sarah menjadi pendamping yang terbaik untuk kamu selamanya. Tapi kamu harus tahu satu hal bahwa aku juga selalu mencintai kamu walaupun sekarang kita sudah berbeda alam dan percayalah aku selalu ada disetiap senyum kamu dan aku selalu abadi untuk kamuâ€\r\n\r\n\r\nbersambung...', 'razor gebor gebor', 'our love part 1-116e89e1ea7d4cce008e179ae92dcb39.jpg', 'published', '13 December 2022', 2);

-- --------------------------------------------------------

--
-- Table structure for table `follow`
--

CREATE TABLE `follow` (
  `id_follow` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_followers` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `follow`
--

INSERT INTO `follow` (`id_follow`, `id_user`, `id_followers`) VALUES
(9, 5, 7),
(10, 5, 10),
(11, 10, 5),
(12, 7, 5),
(13, 10, 7);

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `kategori`) VALUES
(3, 'horor'),
(4, '');

-- --------------------------------------------------------

--
-- Table structure for table `komen`
--

CREATE TABLE `komen` (
  `id_komen` int(11) NOT NULL,
  `id_cerita` int(11) NOT NULL,
  `id_penulis` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `komen` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `komen`
--

INSERT INTO `komen` (`id_komen`, `id_cerita`, `id_penulis`, `id_user`, `komen`) VALUES
(7, 5, 5, 5, 'jangan ketinggalan series-series horor selanjutnya guyss'),
(8, 7, 5, 5, 'jangan ketinggalan series-series horor selanjutnya guyss'),
(9, 7, 5, 7, 'keren bang, lanjutkan'),
(10, 13, 5, 5, 'keren'),
(11, 14, 10, 5, 'ceritanya mengandung bawang dan sedikit selada'),
(12, 14, 10, 10, 'terima kasih bang'),
(13, 14, 10, 9, 'lesgoo bang, jangan menyeraah, jangan menyeraah'),
(14, 8, 5, 9, 'waww'),
(15, 7, 5, 9, 'semangat terus bang faruq');

-- --------------------------------------------------------

--
-- Table structure for table `reader`
--

CREATE TABLE `reader` (
  `id_reader` int(11) NOT NULL,
  `id_cerita` int(11) NOT NULL,
  `id_penulis` int(11) NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `reader`
--

INSERT INTO `reader` (`id_reader`, `id_cerita`, `id_penulis`, `id_user`) VALUES
(22, 7, 5, 5),
(23, 6, 0, 5),
(24, 7, 5, 7),
(25, 7, 5, 10),
(26, 8, 5, 5),
(27, 14, 10, 10),
(28, 15, 10, 10),
(29, 14, 10, 5),
(30, 14, 10, 7),
(31, 12, 5, 5),
(32, 13, 5, 5),
(33, 14, 10, 9),
(34, 8, 5, 9),
(35, 7, 5, 9),
(36, 15, 10, 5),
(37, 11, 5, 5),
(38, 10, 5, 5),
(39, 9, 5, 5);

-- --------------------------------------------------------

--
-- Table structure for table `report`
--

CREATE TABLE `report` (
  `id_report` int(11) NOT NULL,
  `id_cerita` int(11) NOT NULL,
  `id_penulis` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `report` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `report`
--

INSERT INTO `report` (`id_report`, `id_cerita`, `id_penulis`, `id_user`, `report`) VALUES
(1, 7, 5, 10, 'parah euyy');

-- --------------------------------------------------------

--
-- Table structure for table `suka`
--

CREATE TABLE `suka` (
  `id_like` int(11) NOT NULL,
  `id_cerita` int(11) NOT NULL,
  `id_penulis` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `kategori` varchar(150) NOT NULL,
  `author` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `suka`
--

INSERT INTO `suka` (`id_like`, `id_cerita`, `id_penulis`, `id_user`, `kategori`, `author`) VALUES
(25, 14, 10, 5, 'romantis', 'razor gebor gebor');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(60) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `bio` varchar(255) NOT NULL,
  `tautan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `name`, `username`, `email`, `password`, `foto`, `bio`, `tautan`) VALUES
(5, 'Muhamad Faruq Osama', 'Faruq berantakan', 'faruq@gmail.com', '$2y$10$qYjQsu8B2ZwSGhMVfoNVcOqMEo1HyE5kHQefHsn3Rz7Y6BfD0K84e', 'FaruqGG-sergio-de-paula-c_GmwfHBDzk-unsplash.jpg', 'tetaplah jadi sesuatu yang berguna bagi masyarakat', 'https://www.instagram.com/mfaruqosama_/?hl=id'),
(6, 'yayan sutarman', 'yayanHengker', 'yayan@gmail.com', '$2y$10$EWV2GJdmaZj531Da95PRyuFzp2ryacYQHBk.rrjWLG9SIvniIp0pu', 'yayanHengker-craig-mckay-jmURdhtm7Ng-unsplash.jpg', 'jangankan anhar, kepala sekolah gangguin naila gua bakar sekolahnya', ''),
(7, 'Muhamad sumbul', 'sumbul tidak tidur', 'sumbul@gmail.com', '$2y$10$5XRyJVPJCuVI2Kzr9.R7POLSceKXUR8eBF6TJ77kiUO/LcF.2HVC2', 'sumbul tidak tidur-ethan-hoover-0YHIlxeCuhg-unsplash.jpg', 'pasukan madang semangat, yasinan ngantuk', 'https://fonts.google.com/specimen/Playfair+Display'),
(8, 'Mat dog', 'Ga greget ga asik', 'matDog@gmail.com', '$2y$10$dC4hdxaA/jPmvKiUYXKaLeJIefNXF7agHJGoWW.QA20YJuUSrobSa', 'Ga greget ga asik-cam-adams-imBSxksI7DA-unsplash.jpg', 'Gelud gaboleh pake sajam, wajib tangan kosong', ''),
(9, 'Jhon Chena', 'bing chilling', 'jhon@gmail.com', '$2y$10$ymGjM6mN80NpjaCi0mcnpOEDnRYlT1V5BeVKHfh/wHGPsLpMreeNy', 'bing chilling-mubariz-mehdizadeh-t3zrEm88ehc-unsplash.jpg', 'ZÇŽoshang hÇŽo zhÅngguÃ³ xiÃ nzÃ i wÇ’ yÇ’u BING CHILLING', ''),
(10, 'Razor Chalahan', 'razor gebor gebor', 'razor@gmail.com', '$2y$10$lyfkMOfeOchfpL79vKNUCOrNRxLycHzSWaMNXhhZXwjuD35Oz3LFG', 'razor gebor gebor-warren-wong-bh4LQHcOcxE-unsplash.jpg', 'ku berlari kau terdiam, ku menangis kau tersenyum', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `baca_nanti`
--
ALTER TABLE `baca_nanti`
  ADD PRIMARY KEY (`id_baca_nanti`);

--
-- Indexes for table `cerita`
--
ALTER TABLE `cerita`
  ADD PRIMARY KEY (`id_cerita`);

--
-- Indexes for table `follow`
--
ALTER TABLE `follow`
  ADD PRIMARY KEY (`id_follow`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `komen`
--
ALTER TABLE `komen`
  ADD PRIMARY KEY (`id_komen`);

--
-- Indexes for table `reader`
--
ALTER TABLE `reader`
  ADD PRIMARY KEY (`id_reader`);

--
-- Indexes for table `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`id_report`);

--
-- Indexes for table `suka`
--
ALTER TABLE `suka`
  ADD PRIMARY KEY (`id_like`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `baca_nanti`
--
ALTER TABLE `baca_nanti`
  MODIFY `id_baca_nanti` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `cerita`
--
ALTER TABLE `cerita`
  MODIFY `id_cerita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `follow`
--
ALTER TABLE `follow`
  MODIFY `id_follow` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `komen`
--
ALTER TABLE `komen`
  MODIFY `id_komen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `reader`
--
ALTER TABLE `reader`
  MODIFY `id_reader` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `report`
--
ALTER TABLE `report`
  MODIFY `id_report` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `suka`
--
ALTER TABLE `suka`
  MODIFY `id_like` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
