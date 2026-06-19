-- ============================================
-- Database: online_assessment
-- ============================================

-- Create Database
CREATE DATABASE IF NOT EXISTS `online_assessment`;
USE `online_assessment`;

-- ============================================
-- Table: users
-- ============================================
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(255) NOT NULL,
  `nip` varchar(100) NOT NULL UNIQUE,
  `username` varchar(100) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin', 'Operator', 'Peserta') NOT NULL DEFAULT 'Peserta',
  `photo` varchar(255) NULL,
  `pendidikan` varchar(255) NOT NULL,
  `usia` int(3) NOT NULL,
  `instansi` varchar(255) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_nip` (`nip`),
  INDEX `idx_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: exam_types
-- ============================================
CREATE TABLE `exam_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(100) NOT NULL UNIQUE,
  `description` text NULL,
  `duration` int(11) NOT NULL COMMENT 'Durasi dalam menit',
  `total_questions` int(11) NOT NULL DEFAULT 0,
  `passing_score` int(11) NOT NULL DEFAULT 60,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: questions
-- ============================================
CREATE TABLE `questions` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `exam_type_id` int(11) NOT NULL,
  `question_text` longtext NOT NULL,
  `question_image` varchar(255) NULL,
  `option_a` text NOT NULL,
  `option_a_image` varchar(255) NULL,
  `option_b` text NOT NULL,
  `option_b_image` varchar(255) NULL,
  `option_c` text NOT NULL,
  `option_c_image` varchar(255) NULL,
  `option_d` text NOT NULL,
  `option_d_image` varchar(255) NULL,
  `option_e` text NOT NULL,
  `option_e_image` varchar(255) NULL,
  `question_type` enum('multiple_choice','essay') NOT NULL DEFAULT 'multiple_choice',
  `correct_answer` char(1) NULL COMMENT 'A, B, C, D, E',
  `score` int(11) NOT NULL DEFAULT 1,
  `explanation` text NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `fk_exam_type` (`exam_type_id`),
  CONSTRAINT `fk_questions_exam_types` FOREIGN KEY (`exam_type_id`) REFERENCES `exam_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: exam_attempts
-- ============================================
CREATE TABLE `exam_attempts` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` int(11) NOT NULL,
  `exam_type_id` int(11) NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NULL,
  `score` decimal(5,2) NULL,
  `total_questions` int(11) NOT NULL DEFAULT 0,
  `correct_answers` int(11) NOT NULL DEFAULT 0,
  `violation_count` int(11) NOT NULL DEFAULT 0,
  `status` enum('Ongoing', 'Completed', 'Submitted', 'Cancelled') DEFAULT 'Ongoing',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `fk_user` (`user_id`),
  KEY `fk_exam_type_attempt` (`exam_type_id`),
  CONSTRAINT `fk_exam_attempts_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_exam_attempts_exam_types` FOREIGN KEY (`exam_type_id`) REFERENCES `exam_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: answers
-- ============================================
CREATE TABLE `answers` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `attempt_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `selected_answer` char(1) NULL COMMENT 'A, B, C, D, E, NULL jika tidak dijawab',
  `answer_text` longtext NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `fk_attempt` (`attempt_id`),
  KEY `fk_question` (`question_id`),
  CONSTRAINT `fk_answers_exam_attempts` FOREIGN KEY (`attempt_id`) REFERENCES `exam_attempts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_answers_questions` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: violation_logs
-- ============================================
CREATE TABLE `violation_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `attempt_id` int(11) NOT NULL,
  `violation_type` varchar(50) NOT NULL COMMENT 'tab_switch, minimize, blur',
  `violation_time` datetime NOT NULL,
  `description` text NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `fk_attempt_violation` (`attempt_id`),
  CONSTRAINT `fk_violation_logs_exam_attempts` FOREIGN KEY (`attempt_id`) REFERENCES `exam_attempts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Sample Data
-- ============================================

-- Insert Users
INSERT INTO `users` (`name`, `nip`, `username`, `password`, `role`, `pendidikan`, `usia`, `instansi`) VALUES
('Administrator', '19001001', 'admin', '$2y$10$2utZLFtV8zlLdPElbE5z4er4qJpYeYmawM3MMqPvJdCUu61Fcy1re', 'Admin', 'S2', 45, 'Kementerian Pendidikan'), -- password: admin123
('John Doe', '19002001', 'johndoe', '$2y$10$YM1XeI6n/XC.Pf8JyBLuR.lKstN2N2pptPpF2ES8sw7Pcl58KiBai', 'Peserta', 'S1', 28, 'Universitas A'), -- password: test123
('Jane Smith', '19003001', 'janesmith', '$2y$10$YM1XeI6n/XC.Pf8JyBLuR.lKstN2N2pptPpF2ES8sw7Pcl58KiBai', 'Peserta', 'S1', 26, 'Universitas B'), -- password: test123
('Bob Johnson', '19004001', 'bobjohnson', '$2y$10$YM1XeI6n/XC.Pf8JyBLuR.lKstN2N2pptPpF2ES8sw7Pcl58KiBai', 'Peserta', 'D3', 35, 'Politeknik C'), -- password: test123
('Alice Brown', '19005001', 'alicebrown', '$2y$10$YM1XeI6n/XC.Pf8JyBLuR.lKstN2N2pptPpF2ES8sw7Pcl58KiBai', 'Peserta', 'S2', 32, 'Universitas D'); -- password: test123

-- Insert Exam Types
INSERT INTO `exam_types` (`name`, `description`, `duration`, `total_questions`, `passing_score`) VALUES
('Tes Logika', 'Tes Penalaran Logika dan Analisis', 45, 15, 60),
('Tes Matematika', 'Tes Kemampuan Numerik dan Matematika', 60, 20, 65),
('Tes Bahasa', 'Tes Kemampuan Berbahasa Indonesia dan Inggris', 50, 25, 60),
('Tes Kepribadian', 'Tes Psikologi dan Kepribadian', 40, 30, 70);

-- Insert Questions for Tes Logika
INSERT INTO `questions` (`exam_type_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `correct_answer`, `score`, `explanation`) VALUES
(1, 'Jika semua kucing adalah hewan, dan semua hewan adalah makhluk hidup, maka semua kucing adalah makhluk hidup. Pertanyaan ini adalah contoh dari?', 'Perdebatan', 'Silogisme', 'Paradoks', 'Analogi', 'Generalisasi', 'B', 1, 'Ini adalah bentuk silogisme logis dimana kesimpulan ditarik dari dua premis umum.'),
(1, 'Bilangan berikutnya dalam urutan 2, 4, 8, 16, ? adalah', '24', '28', '32', '36', '40', 'C', 1, 'Setiap angka adalah dua kali lipat dari angka sebelumnya, jadi 16 × 2 = 32.'),
(1, 'Jika A > B, B > C, dan C > D, maka pernyataan yang PASTI benar adalah', 'D > A', 'A > D', 'A = D', 'C > D', 'B < D', 'B', 1, 'Dari rantai pertidaksamaan ini, A adalah yang terbesar dan D adalah yang terkecil.'),
(1, 'Tiga orang (Andi, Budi, Citra) memiliki tiga benda (Mobil, Motor, Sepeda). Jika: Andi tidak punya Sepeda, Budi punya Motor, maka siapa yang punya Mobil?', 'Andi', 'Budi', 'Citra', 'Andi atau Citra', 'Tidak dapat ditentukan', 'D', 1, 'Karena Budi punya Motor, dia tidak punya Mobil. Jadi Mobil dimiliki Andi atau Citra.'),
(1, 'Jika semua hari ini hujan KECUALI Minggu, dan hari ini bukan Minggu, maka?', 'Pasti hujan', 'Pasti tidak hujan', 'Mungkin hujan', 'Tidak dapat ditentukan', 'Hujan dan tidak hujan bersamaan', 'C', 1, 'Hanya diketahui hari ini bukan Minggu, tapi tidak tahu hari apa, jadi hujan atau tidak tidak pasti.');

-- Insert Questions for Tes Matematika
INSERT INTO `questions` (`exam_type_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `correct_answer`, `score`, `explanation`) VALUES
(2, 'Hasil dari 25% dari 80 adalah?', '15', '18', '20', '22', '25', 'C', 1, '25% × 80 = 0.25 × 80 = 20'),
(2, 'Jika x + 5 = 12, maka nilai x adalah?', '5', '7', '9', '12', '17', 'B', 1, 'x = 12 - 5 = 7'),
(2, 'Luas persegi panjang dengan panjang 15 cm dan lebar 8 cm adalah?', '60 cm²', '90 cm²', '120 cm²', '150 cm²', '180 cm²', 'C', 1, 'Luas = panjang × lebar = 15 × 8 = 120 cm²'),
(2, 'Berapa keliling lingkaran dengan diameter 14 cm? (π = 22/7)', '22 cm', '44 cm', '66 cm', '88 cm', '770 cm', 'B', 1, 'Keliling = π × d = 22/7 × 14 = 44 cm');

-- Insert Questions for Tes Bahasa
INSERT INTO `questions` (`exam_type_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `correct_answer`, `score`, `explanation`) VALUES
(3, 'Kata yang bersinonim dengan "membahayakan" adalah?', 'Memuji', 'Mengancam', 'Merendahkan', 'Mengalihkan', 'Mengorbankan', 'B', 1, 'Mengancam memiliki arti yang sama dengan membahayakan.'),
(3, 'Kalimat yang PALING TEPAT secara tata bahasa adalah?', 'Dia sudah pergi ke rumah saya kemarin besok', 'Ketika dia datang, aku sedang membaca buku', 'Saya telah lihat dia di sekolah hari ini', 'Mereka adalah orang yang sangat rajin sekali', 'Pembeli telah masuk ke toko dan membeli barang', 'B', 1, 'Kalimat B memiliki struktur tata bahasa yang paling benar.'),
(3, '\"The teacher gives homework to the students.\" Kalimat pasif yang tepat adalah?', 'Homework is giving to the students by the teacher', 'The students are given homework by the teacher', 'Homework is given to the students by the teacher', 'The teacher is given homework by the students', 'Homework gives to the students by the teacher', 'C', 1, 'Bentuk pasif yang benar menggunakan \"is given\" dan structure yang tepat.');

-- Insert Questions for Tes Kepribadian
INSERT INTO `questions` (`exam_type_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `correct_answer`, `score`) VALUES
(4, 'Ketika menghadapi masalah besar, saya cenderung?', 'Menghindari dan berharap hilang sendiri', 'Mencari bantuan orang lain', 'Menganalisis dan menyelesaikan sendiri', 'Menceritakan ke teman-teman', 'Panic dan bingung', 'C', 1),
(4, 'Dalam kelompok kerja, saya?', 'Menjadi anggota pasif', 'Mengikuti instruksi saja', 'Mengambil peran kepemimpinan', 'Berkolaborasi dan berbagi ide', 'Menghindari tanggung jawab', 'D', 1),
(4, 'Waktu luang saya lebih suka?', 'Bersama banyak orang dan ramai', 'Sendirian dan tenang', 'Dengan satu atau dua teman dekat', 'Mengikuti acara sosial', 'Istirahat total tanpa aktivitas', 'B', 1),
(4, 'Saya merasa lebih betah ketika?', 'Ada tantangan dan kompetisi', 'Suasana stabil dan predictable', 'Dapat mandiri dan independen', 'Diterima dan dihargai kelompok', 'Semua pekerjaan sudah selesai', 'D', 1);

-- ============================================
-- Sample Exam Attempts (Optional - untuk testing)
-- ============================================
INSERT INTO `exam_attempts` (`user_id`, `exam_type_id`, `start_time`, `end_time`, `score`, `total_questions`, `correct_answers`, `violation_count`, `status`) VALUES
(2, 1, '2024-01-15 10:00:00', '2024-01-15 10:30:00', 80.00, 5, 4, 0, 'Completed'),
(2, 2, '2024-01-16 14:00:00', '2024-01-16 15:00:00', 75.00, 4, 3, 1, 'Completed'),
(3, 1, '2024-01-17 09:00:00', '2024-01-17 09:35:00', 60.00, 5, 3, 0, 'Completed');

-- ============================================
-- Indexes untuk performa query
-- ============================================
CREATE INDEX `idx_answers_attempt_question` ON `answers` (`attempt_id`, `question_id`);
CREATE INDEX `idx_exam_attempts_user_exam` ON `exam_attempts` (`user_id`, `exam_type_id`);
CREATE INDEX `idx_exam_attempts_status` ON `exam_attempts` (`status`);
CREATE INDEX `idx_questions_exam_type` ON `questions` (`exam_type_id`);

-- ============================================
-- End of SQL
-- ============================================
