-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `driver_history`
--

CREATE TABLE `driver_history` (
  `id` int(10) NOT NULL,
  `dr_kfz_id` int(15) NOT NULL,
  `dr_datum` date NOT NULL,
  `dr_name` varchar(100) NOT NULL,
  `dr_kmstand` varchar(10) NOT NULL,
  `dr_bemerkung` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `eventlog`
--

CREATE TABLE `eventlog` (
  `id` int(11) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `record_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `event_type` varchar(30) DEFAULT NULL,
  `event_time` datetime DEFAULT current_timestamp(),
  `details` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `flotte`
--

CREATE TABLE `flotte` (
  `id` int(5) NOT NULL,
  `kennzeichen` varchar(10) DEFAULT NULL,
  `fahrer` varchar(50) DEFAULT NULL,
  `fahrzeugart` enum('A','L','H','T','W','G') NOT NULL DEFAULT 'L',
  `fahrzeugtyp` varchar(50) DEFAULT NULL,
  `vin` char(17) DEFAULT NULL,
  `fuel_type` enum('Diesel','Benzin','Elektro','Hybrid','Luft') NOT NULL DEFAULT 'Diesel',
  `last_service` varchar(10) NOT NULL,
  `fz_km` varchar(10) DEFAULT NULL,
  `fz_km_datum` date NOT NULL,
  `fz_hu` varchar(10) DEFAULT NULL,
  `fz_uvv` varchar(10) NOT NULL,
  `fz_vk` varchar(10) NOT NULL,
  `fz_wd` varchar(1) NOT NULL,
  `fz_ww` varchar(1) NOT NULL,
  `fz_pu` varchar(1) NOT NULL,
  `fz_tankkarte` varchar(20) NOT NULL,
  `fz_tk_pin` int(5) DEFAULT NULL,
  `fz_radio_code` varchar(5) NOT NULL,
  `bemerkungen` varchar(512) DEFAULT NULL,
  `fz_qr_code` varchar(1000) DEFAULT NULL,
  `fz_show_dashboard` enum('1','0') NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `job_roles`
--

CREATE TABLE `job_roles` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `kfz_uebergabe`
--

CREATE TABLE `kfz_uebergabe` (
  `id` int(11) NOT NULL,
  `fahrzeug_id` int(11) NOT NULL,
  `von_name` varchar(100) NOT NULL,
  `an_name` varchar(100) NOT NULL,
  `hersteller_modell` varchar(150) DEFAULT NULL,
  `kennzeichen` varchar(20) NOT NULL,
  `km_aktuell` int(11) DEFAULT NULL,
  `uhrzeit` time DEFAULT NULL,
  `erschw_schmutz` tinyint(1) DEFAULT 0,
  `erschw_regen` tinyint(1) DEFAULT 0,
  `erschw_dunkel` tinyint(1) DEFAULT 0,
  `erschw_schnee` tinyint(1) DEFAULT 0,
  `aussen_bemerkung` text DEFAULT NULL,
  `vordersitze` varchar(120) DEFAULT NULL,
  `vordersitze_bezug` tinyint(1) DEFAULT 0,
  `teppichboden` varchar(120) DEFAULT NULL,
  `dachhimmel` varchar(120) DEFAULT NULL,
  `ruecksitze` varchar(120) DEFAULT NULL,
  `ruecksitze_bezug` tinyint(1) DEFAULT 0,
  `kofferraum` varchar(120) DEFAULT NULL,
  `lade_regal` tinyint(1) DEFAULT 0,
  `lade_verkl` tinyint(1) DEFAULT 0,
  `innenverkl` varchar(120) DEFAULT NULL,
  `armaturen` varchar(120) DEFAULT NULL,
  `mittelkonsole` varchar(120) DEFAULT NULL,
  `sauberkeit` varchar(120) DEFAULT NULL,
  `chk_schluessel` tinyint(1) DEFAULT 0,
  `chk_schein` tinyint(1) DEFAULT 0,
  `chk_oel` tinyint(1) DEFAULT 0,
  `chk_licht` tinyint(1) DEFAULT 0,
  `chk_spiegel` tinyint(1) DEFAULT 0,
  `chk_frontscheibe` tinyint(1) DEFAULT 0,
  `chk_inspektion` tinyint(1) DEFAULT 0,
  `chk_hu` date DEFAULT NULL,
  `chk_uvv` date DEFAULT NULL,
  `chk_vk_mhd` date DEFAULT NULL,
  `chk_fahrtenbuch` tinyint(1) DEFAULT 0,
  `chk_werkstattue` tinyint(1) DEFAULT 0,
  `chk_parkuhr` tinyint(1) DEFAULT 0,
  `chk_eiskratzer` tinyint(1) DEFAULT 0,
  `chk_warnweste` tinyint(1) DEFAULT 0,
  `chk_warndreieck` tinyint(1) DEFAULT 0,
  `chk_dieb_sich` tinyint(1) DEFAULT 0,
  `chk_formular_schaden` tinyint(1) DEFAULT 0,
  `chk_unfallbericht` tinyint(1) DEFAULT 0,
  `chk_ladungssich` tinyint(1) DEFAULT 0,
  `key_anhaenger` varchar(80) DEFAULT NULL,
  `tankkarte` varchar(80) DEFAULT NULL,
  `atu_karte` varchar(80) DEFAULT NULL,
  `fuehrerschein_gepr` tinyint(1) DEFAULT 0,
  `fotos_erstellt` tinyint(1) DEFAULT 0,
  `dienstwagen_belehr` tinyint(1) DEFAULT 0,
  `sonstiges` text DEFAULT NULL,
  `ort` varchar(80) DEFAULT NULL,
  `datum` date DEFAULT NULL,
  `unterschrift_von` varchar(120) DEFAULT NULL,
  `unterschrift_an` varchar(120) DEFAULT NULL,
  `erstellt_am` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `locations`
--

CREATE TABLE `locations` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `pages`
--

CREATE TABLE `pages` (
  `id` int(11) NOT NULL,
  `page_key` varchar(100) NOT NULL,
  `title` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `personal`
--

CREATE TABLE `personal` (
  `id` int(11) NOT NULL,
  `vorname` varchar(100) NOT NULL,
  `nachname` varchar(100) NOT NULL,
  `geburtsdatum` date DEFAULT NULL,
  `adress` varchar(100) NOT NULL,
  `hsnr` varchar(4) NOT NULL,
  `plz` varchar(5) NOT NULL,
  `ort` varchar(50) NOT NULL,
  `telefon` varchar(25) NOT NULL,
  `abteilung` varchar(150) DEFAULT NULL,
  `position` varchar(150) DEFAULT NULL,
  `eintrittsdatum` date DEFAULT NULL,
  `austrittsdatum` date DEFAULT NULL,
  `erstellt_am` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `personal_dokumente`
--

CREATE TABLE `personal_dokumente` (
  `id` int(11) NOT NULL,
  `personal_id` int(11) NOT NULL,
  `titel` varchar(255) NOT NULL,
  `dateiname` varchar(255) NOT NULL,
  `erstellt_am` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `personal_notizen`
--

CREATE TABLE `personal_notizen` (
  `id` int(11) NOT NULL,
  `personal_id` int(11) NOT NULL,
  `notiz` text DEFAULT NULL,
  `erstellt_am` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `user_permissions`
--

CREATE TABLE `user_permissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `page_key` varchar(100) NOT NULL,
  `can_view` tinyint(1) NOT NULL DEFAULT 0,
  `can_edit` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `wartung`
--

CREATE TABLE `wartung` (
  `wartungs_id` int(11) NOT NULL,
  `fahrzeug_id` int(11) NOT NULL,
  `wartungs_datum` date NOT NULL,
  `kilometerstand` int(11) DEFAULT NULL,
  `wartungsart` varchar(100) NOT NULL,
  `beschreibung` text DEFAULT NULL,
  `kosten` decimal(10,2) DEFAULT NULL,
  `werkstatt_id` bigint(20) DEFAULT NULL,
  `naechste_inspektion` date DEFAULT NULL,
  `erstellt_am` timestamp NOT NULL DEFAULT current_timestamp(),
  `aktualisiert_am` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `werkstatt`
--

CREATE TABLE `werkstatt` (
  `werkstatt_id` int(11) NOT NULL,
  `werkstatt_name` varchar(100) NOT NULL,
  `werkstatt_adresse` varchar(150) NOT NULL,
  `werkstatt_oz` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indizes der exportierten Tabellen
--

--
-- Indizes für die Tabelle `driver_history`
--
ALTER TABLE `driver_history`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `eventlog`
--
ALTER TABLE `eventlog`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `flotte`
--
ALTER TABLE `flotte`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `fz_qr_code` (`fz_qr_code`) USING HASH;

--
-- Indizes für die Tabelle `job_roles`
--
ALTER TABLE `job_roles`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `kfz_uebergabe`
--
ALTER TABLE `kfz_uebergabe`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fahrzeug_id` (`fahrzeug_id`);

--
-- Indizes für die Tabelle `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `page_key` (`page_key`);

--
-- Indizes für die Tabelle `personal`
--
ALTER TABLE `personal`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `personal_dokumente`
--
ALTER TABLE `personal_dokumente`
  ADD PRIMARY KEY (`id`),
  ADD KEY `personal_id` (`personal_id`);

--
-- Indizes für die Tabelle `personal_notizen`
--
ALTER TABLE `personal_notizen`
  ADD PRIMARY KEY (`id`),
  ADD KEY `personal_id` (`personal_id`);

--
-- Indizes für die Tabelle `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indizes für die Tabelle `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_user_page` (`user_id`,`page_key`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_page` (`page_key`);

--
-- Indizes für die Tabelle `wartung`
--
ALTER TABLE `wartung`
  ADD PRIMARY KEY (`wartungs_id`);

--
-- Indizes für die Tabelle `werkstatt`
--
ALTER TABLE `werkstatt`
  ADD PRIMARY KEY (`werkstatt_id`);

--
-- AUTO_INCREMENT für exportierte Tabellen
--

--
-- AUTO_INCREMENT für Tabelle `driver_history`
--
ALTER TABLE `driver_history`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `eventlog`
--
ALTER TABLE `eventlog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `flotte`
--
ALTER TABLE `flotte`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `job_roles`
--
ALTER TABLE `job_roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `kfz_uebergabe`
--
ALTER TABLE `kfz_uebergabe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `personal`
--
ALTER TABLE `personal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `personal_dokumente`
--
ALTER TABLE `personal_dokumente`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `personal_notizen`
--
ALTER TABLE `personal_notizen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `user_permissions`
--
ALTER TABLE `user_permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `wartung`
--
ALTER TABLE `wartung`
  MODIFY `wartungs_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `werkstatt`
--
ALTER TABLE `werkstatt`
  MODIFY `werkstatt_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints der exportierten Tabellen
--

--
-- Constraints der Tabelle `kfz_uebergabe`
--
ALTER TABLE `kfz_uebergabe`
  ADD CONSTRAINT `fk_uebergabe_fahrzeug` FOREIGN KEY (`fahrzeug_id`) REFERENCES `flotte` (`id`) ON DELETE CASCADE;

--
-- Constraints der Tabelle `personal_dokumente`
--
ALTER TABLE `personal_dokumente`
  ADD CONSTRAINT `personal_dokumente_ibfk_1` FOREIGN KEY (`personal_id`) REFERENCES `personal` (`id`) ON DELETE CASCADE;

--
-- Constraints der Tabelle `personal_notizen`
--
ALTER TABLE `personal_notizen`
  ADD CONSTRAINT `personal_notizen_ibfk_1` FOREIGN KEY (`personal_id`) REFERENCES `personal` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
