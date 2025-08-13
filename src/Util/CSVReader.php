<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * CSV文件读取类.
 */
class CSVReader
{
    protected $fp;

    protected $header;

    protected $mapping;

    public function __construct($path, $mapping = null)
    {
        $this->fp = fopen($path, 'r');
        $header = fgetcsv($this->fp);
        $this->header = $header;

        if ($mapping === null) {
            $mapping = array_flip($header);
        }

        $this->mapping = $mapping;
    }

    public function __destruct()
    {
        fclose($this->fp);
    }

    public function getHeader()
    {
        return $this->header();
    }

    /**
     * 读取一行.
     *
     * @return array
     */
    public function read()
    {
        $columns = fgetcsv($this->fp);
        if ($columns === false) {
            return false;
        }

        if ($this->mapping) {
            $mappingColumns = [];
            foreach ($this->mapping as $k => $v) {
                $mappingColumns[$k] = $columns[$v];
            }

            return $mappingColumns;
        }

        return $columns;
    }

    /**
     * 读取全部.
     */
    public function readAll()
    {
        $result = [];
        while (($columns = $this->read()) !== false) {
            $result[] = $columns;
        }

        return $result;
    }

    /**
     * 读取并映射为map.
     *
     * @param string $pk 主键
     * @return array
     */
    public function readMap($pk)
    {
        $result = [];
        while (($columns = $this->read()) !== false) {
            $result[$columns[$pk]] = $result;
        }

        return $result;
    }

    public function reset()
    {
        fseek($this->fp, 0);
        fgetcsv($this->fp);
    }
}
