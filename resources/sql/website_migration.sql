-- ============================================================
-- StrucEx — Website Migration (PROD-SAFE)
-- Run on database u525234982_projman
--
-- Adds columns and tables the new homepage / Udemy tutorial /
-- license-link features rely on. Idempotent — safe to re-run.
--
-- Adds:
--   - strucexpackages.status        ENUM('active','in_process')
--   - strucexpackages.tutorial_key  VARCHAR(64) NULL
--   - strucexpackages.sort_order    INT
--   - projman_user.program_holder_name VARCHAR(191) NULL
--   - tutorial_videos table (course curriculum, DB-driven)
--
-- Backfills status from tutorialLocation (empty = in_process).
-- Inserts new in-process modules that aren't in the catalog yet.
-- ============================================================

-- ---------- strucexpackages: new columns ----------
ALTER TABLE `strucexpackages`
  ADD COLUMN IF NOT EXISTS `status` ENUM('active','in_process') NOT NULL DEFAULT 'in_process' AFTER `tutorialLocation`,
  ADD COLUMN IF NOT EXISTS `tutorial_key` VARCHAR(64) NULL AFTER `status`,
  ADD COLUMN IF NOT EXISTS `sort_order` INT NOT NULL DEFAULT 0 AFTER `tutorial_key`;

-- Backfill: any row with a non-empty tutorialLocation is "active".
UPDATE `strucexpackages`
   SET `status` = 'active'
 WHERE `tutorialLocation` IS NOT NULL
   AND TRIM(`tutorialLocation`) <> ''
   AND `status` = 'in_process';

-- Backfill: derive tutorial_key from the page filename so render_in_process_panel
-- and get_tutorial_videos can find the right course.
UPDATE `strucexpackages` SET `tutorial_key` = 'beam'      WHERE `tutorialLocation` LIKE '%beamTutorial.php%'      AND (`tutorial_key` IS NULL OR `tutorial_key` = '');
UPDATE `strucexpackages` SET `tutorial_key` = 'slab'      WHERE `tutorialLocation` LIKE '%slabTutorial.php%'      AND (`tutorial_key` IS NULL OR `tutorial_key` = '');
UPDATE `strucexpackages` SET `tutorial_key` = 'retaining' WHERE `tutorialLocation` LIKE '%RetainingTutorial.php%' AND (`tutorial_key` IS NULL OR `tutorial_key` = '');
UPDATE `strucexpackages` SET `tutorial_key` = 'fea'       WHERE `tutorialLocation` LIKE '%FEAExtractTutorial.php%' AND (`tutorial_key` IS NULL OR `tutorial_key` = '');

-- Backfill tutorial_key + tutorialLocation for each in-process module so the
-- "Coming Soon" page can resolve them. Match by moduleName so we don't duplicate.
UPDATE `strucexpackages` SET `tutorial_key` = 'rect_column',     `tutorialLocation` = 'tutorial/comingSoon.php?key=rect_column'     WHERE `moduleName` LIKE '%Rectangular Column%' AND (`tutorial_key` IS NULL OR `tutorial_key` = '');
UPDATE `strucexpackages` SET `tutorial_key` = 'circ_column',     `tutorialLocation` = 'tutorial/comingSoon.php?key=circ_column'     WHERE `moduleName` LIKE '%Circular Column%'    AND (`tutorial_key` IS NULL OR `tutorial_key` = '');
UPDATE `strucexpackages` SET `tutorial_key` = 'isolated_footing',`tutorialLocation` = 'tutorial/comingSoon.php?key=isolated_footing'WHERE `moduleName` LIKE '%Isolated Footing%'  AND (`tutorial_key` IS NULL OR `tutorial_key` = '');
UPDATE `strucexpackages` SET `tutorial_key` = 'combined_footing',`tutorialLocation` = 'tutorial/comingSoon.php?key=combined_footing'WHERE `moduleName` LIKE '%Combined Footing%'  AND (`tutorial_key` IS NULL OR `tutorial_key` = '');
UPDATE `strucexpackages` SET `tutorial_key` = 'strap_footing',   `tutorialLocation` = 'tutorial/comingSoon.php?key=strap_footing'   WHERE `moduleName` LIKE '%Strap Footing%'     AND (`tutorial_key` IS NULL OR `tutorial_key` = '');
UPDATE `strucexpackages` SET `tutorial_key` = 'wall_footing',    `tutorialLocation` = 'tutorial/comingSoon.php?key=wall_footing'    WHERE `moduleName` LIKE '%Wall Footing%'      AND (`tutorial_key` IS NULL OR `tutorial_key` = '');
UPDATE `strucexpackages` SET `tutorial_key` = 'steel',           `tutorialLocation` = 'tutorial/comingSoon.php?key=steel'           WHERE `moduleName` LIKE '%Steel %'            AND (`tutorial_key` IS NULL OR `tutorial_key` = '');

-- Stable display order: active first (1-4), then in-process (5+).
UPDATE `strucexpackages` SET `sort_order` = 1 WHERE `tutorial_key` = 'beam';
UPDATE `strucexpackages` SET `sort_order` = 2 WHERE `tutorial_key` = 'slab';
UPDATE `strucexpackages` SET `sort_order` = 3 WHERE `tutorial_key` = 'retaining';
UPDATE `strucexpackages` SET `sort_order` = 4 WHERE `tutorial_key` = 'fea';
UPDATE `strucexpackages` SET `sort_order` = 5 WHERE `tutorial_key` = 'rect_column';
UPDATE `strucexpackages` SET `sort_order` = 6 WHERE `tutorial_key` = 'circ_column';
UPDATE `strucexpackages` SET `sort_order` = 7 WHERE `tutorial_key` = 'isolated_footing';
UPDATE `strucexpackages` SET `sort_order` = 8 WHERE `tutorial_key` = 'combined_footing';
UPDATE `strucexpackages` SET `sort_order` = 9 WHERE `tutorial_key` = 'strap_footing';
UPDATE `strucexpackages` SET `sort_order` = 10 WHERE `tutorial_key` = 'wall_footing';
UPDATE `strucexpackages` SET `sort_order` = 11 WHERE `tutorial_key` = 'steel';

-- ---------- projman_user: license link column ----------
ALTER TABLE `projman_user`
  ADD COLUMN IF NOT EXISTS `program_holder_name` VARCHAR(191) NULL DEFAULT NULL AFTER `employeename`;

CREATE INDEX IF NOT EXISTS `idx_program_holder_name`
  ON `projman_user` (`program_holder_name`);

-- ---------- tutorial_videos: course curriculum ----------
CREATE TABLE IF NOT EXISTS `tutorial_videos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tutorial_key` VARCHAR(64) NOT NULL,
  `section_name` VARCHAR(128) NOT NULL,
  `section_order` INT NOT NULL DEFAULT 0,
  `video_youtube_id` VARCHAR(64) NOT NULL,
  `label` VARCHAR(255) NOT NULL,
  `duration` VARCHAR(16) DEFAULT NULL,
  `lesson_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_tutorial_key` (`tutorial_key`),
  KEY `idx_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed videos (safe to re-run — wipes only the four keys we manage)
DELETE FROM `tutorial_videos` WHERE `tutorial_key` IN ('beam','slab','retaining','fea');

INSERT INTO `tutorial_videos`
  (`tutorial_key`,`section_name`,`section_order`,`video_youtube_id`,`label`,`lesson_order`)
VALUES
  -- BEAM
  ('beam','Introduction',1,'z-tNxyVXHH4?si=-QjFfgzZKSwqb1t8','Start Open File - (New File, Open File, Recent File)',1),
  ('beam','Introduction',1,'GeLRCinBMkY?si=Bof3EBkcI6llSuap','General Panel - (Project Detail Form, Input Form, Save Form)',2),
  ('beam','Introduction',1,'GeQmr_K-neS88?si=wviXC57Qn2EA0MZs','Menu Panel - (Save Data, Edit Data, Remove Data)',3),
  ('beam','Introduction',1,'xRfsIG8WWhg?si=rQ1JGpaFVQ3uwe3n','Calculate Panel - (Calculate Beam, Auto Design)',4),
  ('beam','Introduction',1,'LFzYoakC1uw?si=_mFf8xwHKAitMImz','Report Panel - (Summary, Detailed Calculation Report)',5),
  ('beam','Introduction',1,'Ir9Ua6AMS7A?si=nCO6tC53xen-vG87','Export Dxf Panel - (Dxf Drawing Schedule)',6),
  ('beam','FrameCe Import',2,'vTRMyREC0Po?si=dKzxJRxYTk8jrBSU','How to Extract Data from FrameCe Column Member',1),
  ('beam','FrameCe Import',2,'OIFhIBN6Drc?si=g-niRPvXK-ZHm853','How to Extract Data from FrameCe Beam Member',2),
  ('beam','FrameCe Import',2,'qGXoQyJWPQQ?si=dxxAZqQu5DsKcF-H','How to Extract Set Node and Member Data',3),
  ('beam','FrameCe Import',2,'jh5RLnD8-AY?si=SqCe8NpxLZFGhG5v','How to Set Load Combinations',4),
  ('beam','FrameCe Import',2,'Hq4-Q_7N_Bw?si=X8toit53Q5nmowFN','How to Set Merge and Explode Multiple Element for Beam',5),
  ('beam','STAAD Import',3,'bRkOYNCkmJQ?si=tr3e89PCgwyeSfJD','Data Import to StrucEx Beam',1),
  ('beam','ETABS Import',4,'iiQ5U2ZqmXs?si=uQo-dn1IGpGldnCW','Data Import to StrucEx Beam',1),
  ('beam','Random Tutorial',5,'Qyl1phEluW4?si=wMuMg7HG-SO8oEs9','Sample Beam Design Work',1),
  ('beam','Random Tutorial',5,'sBIP3fvSJFE?si=3zbO2Qu1_6uKp8y5','Beam Feature, Group Design',2),
  ('beam','Random Tutorial',5,'yIZeDKoplbI?si=jwstq-Xo8umCuHYB','FrameCe Beam Random Tutorial 1',3),
  ('beam','Random Tutorial',5,'DW4GFVyF9ro?si=r1PvuVpPAtgVxAgU','StrucEx Beam Start-End Member Determination',4),

  -- SLAB
  ('slab','Getting Started',1,'R0L6Vc6Cjmc?si=ZgyMy4WZkRaZ-oBp','Open - (New, Open and Recent File)',1),
  ('slab','Sample Calculations',2,'6v805af2pRQ?si=2y2qDbQWFx0fSHDF','Sample Calculation - (Older Version)',1),

  -- RETAINING
  ('retaining','Getting Started',1,'V3zTV7sr6Mw?si=7OFjMABX_6X_bNNp','Open - (New, Open and Recent File)',1),
  ('retaining','Sample Calculations',2,'Gv9V4EwAiCE?si=OSa1pRIbmDcpXuzS','Sample Calculation',1),

  -- FEA EXTRACT
  ('fea','FrameCe Import',1,'5PIGEb6powQ?si=cYpgKDzBNTA5smHS','How to Extract Data from FrameCe Column Member Stress',1),
  ('fea','FrameCe Import',1,'WY4i2Xd_UtA?si=oIW4vfd572GEt5yY','How to Extract Data from FrameCe Beam Member Stress',2),
  ('fea','FrameCe Import',1,'WDAnEN3o-jg?si=ehvsfEaWcUb7l6Di','How to Extract Data from FrameCe Support Reaction',3),
  ('fea','FrameCe Import',1,'IaY_Zf6cx-g?si=G-wGsqFcdtUdt5mZ','How to Extract Node and Member Data',4),
  ('fea','FrameCe Import',1,'j2JlyOVzS2M?si=lxyupX6B2GjqmGVi','How to Set Load Combinations',5),
  ('fea','FrameCe Import',1,'rTe_Rl4-KOE?si=DF7f5i7Nd8hU293o','How to Set Merge and Explode Multiple Element for Beam',6),
  ('fea','FrameCe Import',1,'9lp61OmNDg0?si=GKtQYX-s8plhwabZ','How to Set Floor Levels & Section Property Updates Before Stress Extraction',7),
  ('fea','FrameCe Import',1,'G-F8J2BCZro?si=gyy74-qcEA-GMV2J','How to Extract Beam Stress from FEA Software',8),
  ('fea','FrameCe Import',1,'O-r0d6uMaeQ?si=FPz3mGRO0LfS-h0p','How to Extract Column Stress from FEA Software',9),
  ('fea','FrameCe Import',1,'Dpcwrxc61YU?si=PUMizFgu2mMcqSlf','How to Extract Footing Reaction from FEA Software',10),
  ('fea','STAAD Import',2,'SXroRgGs010?si=iUJjt0fP0O4HIlrW','How to Extract Node and Member Data',1),
  ('fea','STAAD Import',2,'j2JlyOVzS2M?si=lxyupX6B2GjqmGVi','How to Set Load Combinations',2),
  ('fea','STAAD Import',2,'rTe_Rl4-KOE?si=DF7f5i7Nd8hU293o','How to Set Merge and Explode Multiple Element for Beam',3),
  ('fea','STAAD Import',2,'9lp61OmNDg0?si=GKtQYX-s8plhwabZ','How to Set Floor Levels & Section Property Updates Before Stress Extraction',4),
  ('fea','STAAD Import',2,'G-F8J2BCZro?si=gyy74-qcEA-GMV2J','How to Extract Beam Stress from FEA Software',5),
  ('fea','STAAD Import',2,'O-r0d6uMaeQ?si=FPz3mGRO0LfS-h0p','How to Extract Column Stress from FEA Software',6),
  ('fea','STAAD Import',2,'Dpcwrxc61YU?si=PUMizFgu2mMcqSlf','How to Extract Footing Reaction from FEA Software',7),
  ('fea','ETABS Import',3,'iiQ5U2ZqmXs?si=uQo-dn1IGpGldnCW','Data Import to StrucEx Beam',1),
  ('fea','ETABS Import',3,'j2JlyOVzS2M?si=lxyupX6B2GjqmGVi','How to Set Load Combinations',2),
  ('fea','ETABS Import',3,'9lp61OmNDg0?si=GKtQYX-s8plhwabZ','How to Set Floor Levels & Section Property Updates Before Stress Extraction',3),
  ('fea','ETABS Import',3,'G-F8J2BCZro?si=gyy74-qcEA-GMV2J','How to Extract Beam Stress from FEA Software',4),
  ('fea','ETABS Import',3,'O-r0d6uMaeQ?si=FPz3mGRO0LfS-h0p','How to Extract Column Stress from FEA Software',5),
  ('fea','ETABS Import',3,'Dpcwrxc61YU?si=PUMizFgu2mMcqSlf','How to Extract Footing Reaction from FEA Software',6);
