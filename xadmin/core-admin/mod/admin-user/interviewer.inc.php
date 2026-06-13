<?php
/**
 * Interviewer profile: skills + weekly 1-hour slots (10:00–18:00).
 */

if (!function_exists("ivRoleKey")) {
    function ivRoleKey()
    {
        return "interviewer";
    }
}

if (!function_exists("ivIsInterviewerRoleKey")) {
    function ivIsInterviewerRoleKey($roleKey = "")
    {
        return strtolower(trim((string) $roleKey)) === ivRoleKey();
    }
}

if (!function_exists("ivSlotHours")) {
    function ivSlotHours()
    {
        return array(10, 11, 12, 13, 14, 15, 16, 17);
    }
}

if (!function_exists("ivWeekdays")) {
    function ivWeekdays()
    {
        return array(
            1 => "Monday",
            2 => "Tuesday",
            3 => "Wednesday",
            4 => "Thursday",
            5 => "Friday",
            6 => "Saturday",
            7 => "Sunday",
        );
    }
}

if (!function_exists("ivFormatSlotLabel")) {
    function ivFormatSlotLabel($hour = 10)
    {
        $hour = intval($hour);
        $start = date("g:i A", strtotime(sprintf("%02d:00", $hour)));
        $end   = date("g:i A", strtotime(sprintf("%02d:00", $hour + 1)));
        return $start . " – " . $end;
    }
}

if (!function_exists("ivIsInterviewerSession")) {
    function ivIsInterviewerSession()
    {
        return isset($_SESSION["MX"]["MXROLEKEY"])
            && ivIsInterviewerRoleKey($_SESSION["MX"]["MXROLEKEY"]);
    }
}

if (!function_exists("ivGetRoleKeyById")) {
    function ivGetRoleKeyById($roleID = 0)
    {
        global $DB;
        $roleID = intval($roleID);
        if ($roleID < 1) {
            return "";
        }
        $DB->vals  = array($roleID, 1);
        $DB->types = "ii";
        $DB->sql   = "SELECT roleKey FROM `" . $DB->pre . "x_admin_role` WHERE roleID=? AND status=?";
        $DB->dbRow();
        if ($DB->numRows < 1) {
            return "";
        }
        return isset($DB->row["roleKey"]) ? trim((string) $DB->row["roleKey"]) : "";
    }
}

if (!function_exists("ivIsInterviewerRoleId")) {
    function ivIsInterviewerRoleId($roleID = 0)
    {
        $roleID = intval($roleID);
        if ($roleID < 1) {
            return false;
        }
        $expectedId = ivInterviewerRoleId();
        if ($expectedId > 0 && $roleID === $expectedId) {
            return true;
        }
        return ivIsInterviewerRoleKey(ivGetRoleKeyById($roleID));
    }
}

if (!function_exists("ivDbReady")) {
    function ivDbReady()
    {
        static $ready = null;
        if ($ready !== null) {
            return $ready;
        }
        global $DB;
        $ready = true;
        foreach (array("interviewer_skill", "interviewer_slot") as $tblSuffix) {
            $tbl = $DB->pre . $tblSuffix;
            $res = @$DB->con->query("SHOW TABLES LIKE '" . $DB->con->real_escape_string($tbl) . "'");
            if (!$res || $res->num_rows < 1) {
                $ready = false;
            } elseif ($res) {
                $res->free();
            }
        }
        return $ready;
    }
}

if (!function_exists("ivMatrixHasSlots")) {
    function ivMatrixHasSlots($matrix = array())
    {
        if (!is_array($matrix)) {
            return false;
        }
        foreach ($matrix as $day => $hours) {
            if (!is_array($hours)) {
                continue;
            }
            foreach ($hours as $on) {
                if (!empty($on)) {
                    return true;
                }
            }
        }
        return false;
    }
}

if (!function_exists("ivInterviewerRoleId")) {
    function ivInterviewerRoleId()
    {
        global $DB;
        static $roleID = null;
        if ($roleID !== null) {
            return $roleID;
        }
        $roleID = 0;
        $DB->vals  = array(ivRoleKey(), 1);
        $DB->types = "si";
        $DB->sql   = "SELECT roleID FROM `" . $DB->pre . "x_admin_role`"
            . " WHERE LOWER(roleKey)=? AND status=?";
        $DB->dbRow();
        if ($DB->numRows > 0) {
            $roleID = intval($DB->row["roleID"]);
        }
        return $roleID;
    }
}

if (!function_exists("ivLoadRoleKeyMap")) {
    function ivLoadRoleKeyMap()
    {
        global $DB;
        $map = array();
        $DB->vals  = array(1);
        $DB->types = "i";
        $DB->sql   = "SELECT roleID, roleKey FROM `" . $DB->pre . "x_admin_role` WHERE status=?";
        $rows = $DB->dbRows();
        if (is_array($rows)) {
            foreach ($rows as $r) {
                $map[intval($r["roleID"])] = isset($r["roleKey"]) ? trim((string) $r["roleKey"]) : "";
            }
        }
        return $map;
    }
}

if (!function_exists("ivLoadSkills")) {
    function ivLoadSkills($userID = 0)
    {
        global $DB;
        $userID = intval($userID);
        if ($userID < 1 || !ivDbReady()) {
            return array();
        }
        $DB->vals  = array($userID, 1);
        $DB->types = "ii";
        $DB->sql   = "SELECT * FROM `" . $DB->pre . "interviewer_skill`"
            . " WHERE userID=? AND status=? ORDER BY xOrder ASC, skillID ASC";
        $rows = $DB->dbRows();
        return is_array($rows) ? $rows : array();
    }
}

if (!function_exists("ivLoadSlotMatrix")) {
    function ivLoadSlotMatrix($userID = 0)
    {
        global $DB;
        $userID = intval($userID);
        $matrix = array();
        foreach (ivWeekdays() as $d => $lbl) {
            $matrix[$d] = array();
            foreach (ivSlotHours() as $h) {
                $matrix[$d][$h] = 0;
            }
        }
        if ($userID < 1 || !ivDbReady()) {
            return $matrix;
        }
        $DB->vals  = array($userID, 1);
        $DB->types = "ii";
        $DB->sql   = "SELECT dayOfWeek, slotHour FROM `" . $DB->pre . "interviewer_slot`"
            . " WHERE userID=? AND status=?";
        $rows = $DB->dbRows();
        if (is_array($rows)) {
            foreach ($rows as $r) {
                $d = intval($r["dayOfWeek"]);
                $h = intval($r["slotHour"]);
                if (!isset($matrix[$d])) {
                    $matrix[$d] = array();
                }
                $matrix[$d][$h] = 1;
            }
        }
        return $matrix;
    }
}

if (!function_exists("ivDeleteProfile")) {
    function ivDeleteProfile($userID = 0)
    {
        global $DB;
        $userID = intval($userID);
        if ($userID < 1 || !ivDbReady()) {
            return;
        }
        $tables = array("interviewer_skill", "interviewer_slot");
        foreach ($tables as $tblSuffix) {
            $DB->vals  = array($userID);
            $DB->types = "i";
            $DB->sql   = "DELETE FROM `" . $DB->pre . $tblSuffix . "` WHERE userID=?";
            $DB->dbQuery();
        }
    }
}

if (!function_exists("ivSaveProfile")) {
    function ivSaveProfile($userID = 0, $data = array())
    {
        global $DB;
        $userID = intval($userID);
        if ($userID < 1 || !ivDbReady()) {
            return false;
        }

        ivDeleteProfile($userID);

        $skills = isset($data["interviewerSkillTitle"]) ? $data["interviewerSkillTitle"] : array();
        if (!is_array($skills)) {
            $skills = array();
        }
        $order = 0;
        foreach ($skills as $title) {
            $title = trim((string) $title);
            if ($title === "") {
                continue;
            }
            $DB->table = $DB->pre . "interviewer_skill";
            $DB->data  = array(
                "userID"    => $userID,
                "skillName" => $title,
                "xOrder"    => $order++,
                "status"    => 1,
            );
            $DB->dbInsert();
        }

        $slots = isset($data["ivSlot"]) && is_array($data["ivSlot"]) ? $data["ivSlot"] : array();
        $validDays = array_keys(ivWeekdays());
        $validHours = ivSlotHours();
        foreach ($slots as $day => $hours) {
            $day = intval($day);
            if (!in_array($day, $validDays, true) || !is_array($hours)) {
                continue;
            }
            foreach ($hours as $hour => $on) {
                $hour = intval($hour);
                if (!$on || !in_array($hour, $validHours, true)) {
                    continue;
                }
                $DB->table = $DB->pre . "interviewer_slot";
                $DB->data  = array(
                    "userID"    => $userID,
                    "dayOfWeek" => $day,
                    "slotHour"  => $hour,
                    "status"    => 1,
                );
                $DB->dbInsert();
            }
        }
        return true;
    }
}

if (!function_exists("ivListInterviewers")) {
    function ivListInterviewers()
    {
        global $DB;
        $DB->vals  = array(1, ivRoleKey(), 1);
        $DB->types = "isi";
        $DB->sql   = "SELECT U.userID, U.displayName, U.userEmail"
            . " FROM `" . $DB->pre . "x_admin_user` AS U"
            . " INNER JOIN `" . $DB->pre . "x_admin_role` AS R ON R.roleID = U.roleID AND R.status=?"
            . " WHERE LOWER(R.roleKey)=? AND U.status=?"
            . " ORDER BY U.displayName ASC";
        $rows = $DB->dbRows();
        return is_array($rows) ? $rows : array();
    }
}

if (!function_exists("ivInterviewScheduledDatetime")) {
    function ivInterviewScheduledDatetime($dateYmd = "", $slotHour = 0)
    {
        $dateYmd = trim((string) $dateYmd);
        $slotHour = intval($slotHour);
        if ($dateYmd === "" || !in_array($slotHour, ivSlotHours(), true)) {
            return "";
        }
        $ts = strtotime($dateYmd . " " . sprintf("%02d:00:00", $slotHour));
        if ($ts === false) {
            return "";
        }
        return date("Y-m-d H:i:s", $ts);
    }
}

if (!function_exists("ivInterviewerHasSlot")) {
    function ivInterviewerHasSlot($userID = 0, $dateYmd = "", $slotHour = 0)
    {
        global $DB;
        $userID = intval($userID);
        $slotHour = intval($slotHour);
        $ts = strtotime(trim((string) $dateYmd));
        if ($userID < 1 || $ts === false || !in_array($slotHour, ivSlotHours(), true)) {
            return false;
        }
        $dow = intval(date("N", $ts));
        $DB->vals  = array($userID, $dow, $slotHour, 1);
        $DB->types = "iiii";
        $DB->sql   = "SELECT slotID FROM `" . $DB->pre . "interviewer_slot`"
            . " WHERE userID=? AND dayOfWeek=? AND slotHour=? AND status=?";
        $DB->dbRow();
        return ($DB->numRows > 0);
    }
}

if (!function_exists("ivIsSlotBooked")) {
    function ivIsSlotBooked($userID = 0, $scheduledAt = "", $excludeApplicationID = 0)
    {
        global $DB;
        $userID = intval($userID);
        $excludeApplicationID = intval($excludeApplicationID);
        if ($userID < 1 || trim((string) $scheduledAt) === "") {
            return false;
        }
        $DB->vals  = array($userID, $scheduledAt, 1);
        $DB->types = "isi";
        $DB->sql   = "SELECT applicationID FROM `" . $DB->pre . "job_application`"
            . " WHERE interviewerUserID=? AND interviewScheduledAt=? AND status=?";
        if ($excludeApplicationID > 0) {
            $DB->sql .= " AND applicationID<>?";
            $DB->vals[] = $excludeApplicationID;
            $DB->types .= "i";
        }
        $DB->dbRow();
        return ($DB->numRows > 0);
    }
}

if (!function_exists("ivGetBookableSlots")) {
    function ivGetBookableSlots($userID = 0, $dateYmd = "", $excludeApplicationID = 0)
    {
        global $DB;
        $userID = intval($userID);
        $excludeApplicationID = intval($excludeApplicationID);
        $out = array();
        $ts = strtotime(trim((string) $dateYmd));
        if ($userID < 1 || $ts === false) {
            return $out;
        }
        $dow = intval(date("N", $ts));
        $DB->vals  = array($userID, $dow, 1);
        $DB->types = "iii";
        $DB->sql   = "SELECT slotHour FROM `" . $DB->pre . "interviewer_slot`"
            . " WHERE userID=? AND dayOfWeek=? AND status=? ORDER BY slotHour ASC";
        $rows = $DB->dbRows();
        if (!is_array($rows)) {
            return $out;
        }
        foreach ($rows as $r) {
            $hour = intval($r["slotHour"]);
            $at = ivInterviewScheduledDatetime($dateYmd, $hour);
            if ($at === "" || ivIsSlotBooked($userID, $at, $excludeApplicationID)) {
                continue;
            }
            $out[] = array(
                "hour"  => $hour,
                "label" => ivFormatSlotLabel($hour),
                "value" => $hour,
            );
        }
        return $out;
    }
}
