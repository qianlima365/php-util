<?php

declare(strict_types=1);


namespace Tsl\Util;

class BigdataApi
{
    protected $options;

    public function __construct($options)
    {
        $this->options = $options;
    }

    public function query($path, $params)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $resp = $client->request('GET', $this->options['url'] . $path, [
                'query' => $params,
            ]);

            $contents = $resp->getBody()->getContents();

            $json = json_decode($contents, true);

            if (empty($json)) {
                return [];
                // throw new \Exception('查询失败: '.$path.'，'.$contents);
            }

            return $json;
        } catch (\Exception $e) {
            return [];
        }
    }

    public function queryWithRelation($path, $params, $relation)
    {
        $relation = ['All' => true]; //RelationFormat::getFlatRelation($relation, 2);

        if (! $relation['All'] && ! $relation['Province'] && ! $relation['City'] && ! $relation['Area'] && ! $relation['Village']) {
            return [];
            // throw new \Exception('没有权限：'.$path);
        }

        if (! $relation['All']) {
            if ($relation['Province']) {
                $params['o_ProvinceCode'] = implode(',', $relation['Province']);
            }
            if ($relation['City']) {
                $params['o_CityCode'] = implode(',', $relation['City']);
            }
            if ($relation['Area']) {
                $params['o_AreaCode'] = implode(',', $relation['Area']);
            }
            if ($relation['Village']) {
                $params['o_VillageId'] = implode(',', $relation['Village']);
            }
        }
        return $this->query($path, $params);
    }

    public function queryWithRelationResponseList($path, $params, $relation)
    {
        $relation = ['All' => true]; //RelationFormat::getFlatRelation($relation, 2);

        if (! $relation['All'] && ! $relation['Province'] && ! $relation['City'] && ! $relation['Area'] && ! $relation['Village']) {
            return [];
            // throw new \Exception('没有权限：'.$path);
        }

        if (! $relation['All']) {
            if ($relation['Province']) {
                $params['o_ProvinceCode'] = implode(',', $relation['Province']);
            }
            if ($relation['City']) {
                $params['o_CityCode'] = implode(',', $relation['City']);
            }
            if ($relation['Area']) {
                $params['o_AreaCode'] = implode(',', $relation['Area']);
            }
            if ($relation['Village']) {
                $params['o_VillageId'] = implode(',', $relation['Village']);
            }
        }

        $data = $this->query($path, $params);
        if (empty($data['lists'])) {
            $pager = new \Tsl\Util\Pager(null, $params['page_size'], $params['page_no']);
            return $pager->toArray([]);
        }

        $pager = new \Tsl\Util\Pager(empty($data['total']) ? null : $data['total'], $params['page_size'], $params['page_no']);
        return $pager->toArray($data['lists']);
    }
}
