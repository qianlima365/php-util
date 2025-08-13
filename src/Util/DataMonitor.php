<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * Tata monitor.
 */
class DataMonitor
{
    public $StartTime;

    public $EndTime;

    protected $DB;

    protected $Table;

    protected $MonitorBy;

    protected $LockTIme;

    protected $DefauleStartTime;

    protected $keyStart;

    protected $keyEnd;

    protected $keyLock;

    protected $LockState;

    protected $redis;

    public function __construct($DB = 'db', $Table, $MonitorBy = 'RowTime', $LockTIme = '0', $DefauleStartTime = 0)
    {
        if (empty($Table)) {
            return false;
        }

        $this->redis = service('redis');
        $this->DB = $DB;
        $this->Table = $Table;
        $this->MonitorBy = $MonitorBy;
        $this->LockTIme = $LockTIme;
        $this->keyStart = 'Monitor_' . $Table . '_Start';
        $this->keyEnd = 'Monitor_' . $Table . '_End';
        $this->keyLock = 'Monitor_' . $Table . '_Lock';
        $this->DefauleStartTime = $DefauleStartTime;

        $this->GetLockState();
        if ($this->LockState && $this->LockTIme > 0) {
            return false;
        }

        $this->UnLock();

        $this->StartTime = $this->redis->get($this->keyStart);
        $this->StartTime = ($this->StartTime) ? $this->StartTime : $this->DefauleStartTime;
        $this->SetEndTime();
    }

    public function SetStartTime()
    {
        $this->redis->set($this->keyStart, $this->EndTime);
        $this->StartTime = $this->EndTime; //$this->redis->get($this->keyStart);
    }

    public function ResetStartTime()
    {
        $this->redis->set($this->keyStart, $this->DefauleStartTime);
        $this->StartTime = $this->redis->get($this->keyStart);
    }

    public function SetEndTime()
    {
        $this->redis->set($this->keyEnd, time() - 3);
        $this->EndTime = time() - 3; //$this->redis->get($this->keyEnd);
    }

    public function UnLock()
    {
        $this->redis->del($this->keyLock);
        $this->LockState = false;
    }

    public function GetData()
    {
        $this->Lock();

        if ($this->DB === 'db.log' || $this->DB === 'db.log.slave') {
            $StartTime_str = gmdate('Y-m-d H:i:s', $this->StartTime);
            $EndTime_str = gmdate('Y-m-d H:i:s', $this->EndTime);

            $StartMonth_str = gmdate('Y-m', $this->StartTime);
            $EndMonth_str = gmdate('Y-m', $this->EndTime);

            $moreData = true;
            $list = [];
            $Month = $StartMonth_str;
            while ($moreData) {
                $TableName = $this->Table . '-' . $Month;
                try {
                    $Data = service($this->DB)->builder()
                        ->select('*')
                        ->from($TableName)
                        ->where($this->MonitorBy . ' >= :StartTime
                            AND ' . $this->MonitorBy . ' < :EndTime', [
                            ':StartTime' => $StartTime_str,
                            ':EndTime' => $EndTime_str,
                        ])
                        ->queryAll();
                } catch (\Exception $E) {
                    $this->UnLock();
                    die();
                }
                if (! empty($Data)) {
                    foreach ($Data as $KEY => $VALUE) {
                        $list[] = $VALUE;
                    }
                }
            }
        } elseif ($this->DB === 'db' || $this->DB === 'db.slave') {
            $StartTime_str = gmdate('Y-m-d H:i:s', $this->StartTime);
            $EndTime_str = gmdate('Y-m-d H:i:s', $this->EndTime);

            $list = [];
            try {
                $Data = service($this->DB)->builder()
                    ->select('*')
                    ->from($this->Table)
                    ->where($this->MonitorBy . ' >= :StartTime
                        AND ' . $this->MonitorBy . ' < :EndTime', [
                        ':StartTime' => $StartTime_str,
                        ':EndTime' => $EndTime_str,
                    ])
                    ->queryAll();
            } catch (\Exception $E) {
                $this->UnLock();
                die();
            }
            if (! empty($Data)) {
                foreach ($Data as $KEY => $VALUE) {
                    $list[] = $VALUE;
                }
            }
        } else {
            return false;
        }

        return $list;
    }

    protected function GetLockState()
    {
        $this->LockState = ($this->redis->get($this->keyLock)) ? true : false;
    }

    protected function Lock()
    {
        if ($this->LockTIme > 0) {
            $this->redis->set($this->keyLock, 1, $this->LockTIme);
            $this->LockState = $this->redis->get($this->keyLock);
        } else {
            $this->LockState = false;
        }
    }
}
