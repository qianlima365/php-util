<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 加载模型（分页类）.
 */
class Loader
{
    public $pageData;

    public $next;

    public $total;

    public $pageSize;

    public function __construct($pageData, $total, $pageSize, $next)
    {
        $this->pageData = $pageData;
        $this->total = $total;
        $this->pageSize = $pageSize;
        $this->next = $next;
    }

    public function hasNext()
    {
        return $next ? true : false;
    }

    /**
     * 从顺序列表创建加载模型.
     * @param array $list
     * @param int $pageSize
     * @param int $current
     * @return \Tsl\Util\Loader
     */
    public static function createFromSequence($list, $pageSize, $current)
    {
        $total = count($list);
        $pageData = array_slice($list, $current, $pageSize);
        $next = $current + $pageSize;
        if ($next > $total - 1) {
            $next = null;
        }

        return new self($pageData, $total, $pageSize, $next);
    }

    /**
     * 从数据库查询创建加载模型.
     * @param \Ark\Database\QueryBuilder $qb
     * @param int $pageSize
     * @param int $offset
     * @return \Tsl\Util\Loader
     */
    public static function createFromQueryBuilderByLimit($qb, $pageSize, $offset)
    {
        $pageSize = intval($pageSize);
        $pageSize = max(1, $pageSize);
        $offset = intval($offset);
        $offset = max($offset, 0);
        $rows = $qb
            ->limit($pageSize + 1, $offset)
            ->queryAll();

        if (count($rows) > $pageSize) {
            $next = $offset + $pageSize;
            array_pop($rows);
        } else {
            $next = null;
        }

        return new self($rows, null, $pageSize, $next);
    }

    /**
     * 创建空数据.
     * @return \Tsl\Util\Loader
     */
    public static function createEmpty()
    {
        return new self([], 0, 10, null);
    }

    /**
     * 转换为数组格式（接口通用）.
     * @return array
     */
    public function toArray()
    {
        return [
            'DataList' => $this->pageData,
            'NextString' => $this->next,
            'Total' => $this->total,
            'PageSize' => $this->pageSize,
        ];
    }
}
