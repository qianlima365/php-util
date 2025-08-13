<?php
namespace Tsl\Util;

/**
 * 分页类
 * @author liudongdong <ddliuhb@gmail.com>
 */
class Pager {
    protected $total;
    protected $pageSize;
    protected $page;
    protected $pageTotal;

    public function __construct($total, $pageSize, $page) {
        $page = intval($page);
        $page = max($page, 1);
        $pageSize = intval($pageSize);
        if ($pageSize == 0) {
            $pageSize = 10;
        }

        $pageSize = max($pageSize, 1);
        $this->total = $total;
        $this->pageSize = $pageSize;
        $this->page = $page;
        $this->pageTotal = ceil($total / $pageSize);
    }

    public function getTotal() {
        return $this->total;
    }

    public function getPageSize() {
        return $this->pageSize;
    }

    public function getPage() {
        return $this->page;
    }

    public function getPageTotal() {
        return $this->pageTotal;
    }

    public function getOffsetLimit() {
        return [
            ($this->page - 1) * $this->pageSize,
            $this->pageSize,
        ];
    }

    public function isFirstPage() {
        return $this->page == 1;
    }

    public function isLastPage() {
        return $this->page >= $this->pageTotal;
    }

    /**
     * 从query builder获取分页数组
     * @param  \Ark\Database\QueryBuilder $qb
     * @param  int $pageSize
     * @param  int $page
     * @return array
     */
    public static function getArrayFromQueryBuilder($qb, $pageSize = null, $page = null) {
        $pageSize = intval($pageSize);
        $pageSize = max(1, $pageSize);
        $page = intval($page);
        $page = max($page, 1);

        $qb1 = clone($qb);

        $total = $qb->select('count(*)')
            ->queryValue();

        $pager = new self($total, $pageSize, $page);
        list($offset, $limit) = $pager->getOffsetLimit();

        if (!$total) {
            $rows = [];
        } else {
            $rows = $qb1->limit($limit, $offset)
                ->queryAll();
        }

        return $pager->toArray($rows);
    }
    /**
     * 从query builder获取分页数组（来源于QueryBuilder::setSql)
     * @param  \Ark\Database\QueryBuilder $qb
     * @param  int $pageSize
     * @param  int $page
     * @return array
     */
    public static function getArrayFromSetSql($qb, $pageSize = null, $page = null) {
        $sql = $qb->getSql();

        $pageSize = intval($pageSize);
        $pageSize = max(1, $pageSize);
        $page = intval($page);
        $page = max($page, 1);

        $qb1 = clone($qb);
        $countSql = 'SELECT COUNT(*) FROM ('.$sql.') _t';

        $total = $qb->setSql($countSql)
            ->queryValue();

        $pager = new self($total, $pageSize, $page);
        list($offset, $limit) = $pager->getOffsetLimit();

        if (!$total) {
            $rows = [];
        } else {
            $listSql = $sql.' LIMIT '.$offset.','.$limit;
            $rows = $qb1->setSql($listSql)
                ->queryAll();
        }

        return $pager->toArray($rows);
    }
    /**
     * 转换为数组（接口通用）
     * @param  mixed $list 本页数据列表
     * @return array
     */
    public function toArray($list = null) {
        return [
            'PageIndex' => $this->page,
            'PageSize' => $this->pageSize,
            'IsFirstPage' => $this->isFirstPage(),
            'IsLastPage' => $this->isLastPage(),
            'PageTotal' => $this->pageTotal,
            'HasRecords' => $this->pageTotal > 0,
            'DataList' => $list,
            'Total' => $this->total,
        ];
    }
}