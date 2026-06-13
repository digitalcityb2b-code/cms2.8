-- Interviewer role, skills, availability slots, application assignment
-- Run against dev_cms_2_8 (prefix mx_)

-- Interviewer role (User Type in admin-user-add)
INSERT INTO `mx_x_admin_role` (`roleKey`, `roleName`, `roleEmail`, `rolePage`, `status`)
SELECT 'interviewer', 'Interviewer', NULL, 'job-application', 1
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM `mx_x_admin_role` WHERE LOWER(`roleKey`) = 'interviewer' LIMIT 1
);

-- Normalize roleKey if created manually with different casing
UPDATE `mx_x_admin_role` SET `roleKey` = 'interviewer' WHERE LOWER(`roleKey`) = 'interviewer';

-- Menu access: job applications view only
INSERT INTO `mx_x_admin_role_access` (`roleID`, `adminMenuID`, `accessType`, `status`)
SELECT r.`roleID`, m.`adminMenuID`, '["view"]', 1
FROM `mx_x_admin_role` AS r
INNER JOIN `mx_x_admin_menu` AS m ON m.`seoUri` = 'job-application' AND m.`status` = 1
WHERE LOWER(r.`roleKey`) = 'interviewer'
AND NOT EXISTS (
    SELECT 1 FROM `mx_x_admin_role_access` AS a
    WHERE a.`roleID` = r.`roleID` AND a.`adminMenuID` = m.`adminMenuID`
);

CREATE TABLE IF NOT EXISTS `mx_interviewer_skill` (
  `skillID` int NOT NULL AUTO_INCREMENT,
  `userID` int NOT NULL,
  `skillName` varchar(150) NOT NULL,
  `xOrder` int NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`skillID`),
  KEY `idx_iv_skill_user` (`userID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- dayOfWeek: 1=Monday … 7=Sunday; slotHour: 10–17 (1-hour slots, last ends 18:00)
CREATE TABLE IF NOT EXISTS `mx_interviewer_slot` (
  `slotID` int NOT NULL AUTO_INCREMENT,
  `userID` int NOT NULL,
  `dayOfWeek` tinyint NOT NULL,
  `slotHour` tinyint NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`slotID`),
  UNIQUE KEY `uq_iv_user_day_hour` (`userID`, `dayOfWeek`, `slotHour`),
  KEY `idx_iv_slot_user` (`userID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

ALTER TABLE `mx_job_application`
  ADD COLUMN `interviewerUserID` int DEFAULT NULL AFTER `applicationStatus`,
  ADD COLUMN `interviewScheduledAt` datetime DEFAULT NULL AFTER `interviewerUserID`,
  ADD KEY `idx_ja_interviewer` (`interviewerUserID`),
  ADD KEY `idx_ja_interview_at` (`interviewScheduledAt`);
