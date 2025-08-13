<?php

declare(strict_types=1);


namespace Tsl\Util;

class DatabaseHelper
{
    /**
     * 批量执行事务
     * @param \Ark\Database\Connection $db
     * @param array $operations 操作集合(callable)
     * @return bool
     */
    public static function transaction($db, $operations)
    {
        $db->beginTransaction();
        foreach ($operations as $operation) {
            $result = false;
            try {
                $result = $operation();
            } catch (\Exception $e) {
                service('log')->addError('[db.transaction]' . (string) $e);
            }

            if (! $result) {
                $db->rollback();
                return false;
            }
        }

        return $db->commit();
    }
}
