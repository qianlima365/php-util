<?php

declare(strict_types=1);


namespace Tsl\Util;

class RelationFormat
{
    /**
     * 获取扁平的关系数据.
     * @param array $relation
     * @param int $format
     *                    - 1: id
     *                    - 2: code
     * @return array
     */
    public static function getFlatRelation($relation, $format = 1)
    {
        if ($relation['All']) {
            return [
                'All' => true,
                'Province' => [],
                'City' => [],
                'Area' => [],
                'Village' => [],
            ];
        }

        $result = [
            'All' => false,
            'Province' => [],
            'City' => [],
            'Area' => [],
            'Village' => [],
        ];

        foreach ($relation['province'] as $ProvinceKey => $ProvinceValue) {
            if (empty($ProvinceValue['city'])) {
                $key = $format == 1 ? 'id' : 'adcode';
                $result['Province'][] = $ProvinceValue[$key];
            } else {
                foreach ($ProvinceValue['city'] as $CityKey => $CityValue) {
                    if (empty($CityValue['area'])) {
                        $key = $format == 1 ? 'id' : 'adcode';
                        $result['City'][] = $CityValue[$key];
                    } else {
                        foreach ($CityValue['area'] as $AreaKey => $AreaValue) {
                            if (empty($AreaValue['village'])) {
                                $key = $format == 1 ? 'id' : 'adcode';
                                $result['Area'][] = $AreaValue[$key];
                            } else {
                                foreach ($AreaValue['village'] as $VillageKey => $VillageValue) {
                                    $result['Village'][] = $VillageValue['id'];
                                }
                            }
                        }
                    }
                }
            }
        }

        return $result;
    }

    /**
     * 格式化用户数据权限.
     * @param mixed $relation
     * @param mixed $Collom
     */
    public static function Bylayer($relation, $Collom = '')
    {
        $relation = self::getFlatRelation($relation, 1);
        if ($relation['All']) {
            return '1';
        }
        unset($relation['All']);
        if (empty($relation['Province']) && empty($relation['City']) && empty($relation['Area']) && empty($relation['Village'])) {
            return 0;
        }
        $Sql = '';
        foreach ($relation as $LayerType => $LayerValue) {
            if ($LayerType === 'Province' && ! empty($LayerValue)) {
                if (empty($Collom)) {
                    $Collom_Province = 'P_VillageInfo.Province_Id';
                } else {
                    $Collom_Province = $Collom['Province'];
                }
                if (count($LayerValue) > 1) {
                    $Province = '';
                    foreach ($LayerValue as $ProvinceKey => $ProvinceValue) {
                        $Province .= '"' . $ProvinceValue . '",';
                    }

                    $Sql .= $Collom_Province . ' IN (' . substr($Province, 0, -1) . ')';
                } elseif (count($LayerValue) == 1) {
                    $Sql .= $Collom_Province . ' = "' . $LayerValue[0] . '"';
                }
            } elseif ($LayerType === 'City' && ! empty($LayerValue)) {
                if (empty($Collom)) {
                    $Collom_City = 'P_VillageInfo.City_Id';
                } else {
                    $Collom_City = $Collom['City'];
                }
                if ($Sql != '') {
                    $Sql .= ' OR ';
                }
                if (count($LayerValue) > 1) {
                    $City = '';
                    foreach ($LayerValue as $CityKey => $CityValue) {
                        $City .= '"' . $CityValue . '",';
                    }
                    $Sql .= $Collom_City . ' IN (' . substr($City, 0, -1) . ')';
                } elseif (count($LayerValue) == 1) {
                    $Sql .= $Collom_City . ' = "' . $LayerValue[0] . '"';
                }
            } elseif ($LayerType === 'Area' && ! empty($LayerValue)) {
                if (empty($Collom)) {
                    $Collom_Area = 'P_VillageInfo.Area_Id';
                } else {
                    $Collom_Area = $Collom['Area'];
                }
                if ($Sql != '') {
                    $Sql .= ' OR ';
                }
                if (count($LayerValue) > 1) {
                    $Area = '';
                    foreach ($LayerValue as $AreaKey => $AreaValue) {
                        $Area .= '"' . $AreaValue . '",';
                    }
                    $Sql .= $Collom_Area . ' IN (' . substr($Area, 0, -1) . ')';
                } elseif (count($LayerValue) == 1) {
                    $Sql .= $Collom_Area . ' = "' . $LayerValue[0] . '"';
                }
            } elseif ($LayerType === 'Village' && ! empty($LayerValue)) {
                if (empty($Collom)) {
                    $Collom_Village = 'P_VillageInfo.Id';
                } else {
                    $Collom_Village = $Collom['Village'];
                }
                if ($Sql != '') {
                    $Sql .= ' OR ';
                }
                if (count($LayerValue) > 1) {
                    $Village = '';
                    foreach ($LayerValue as $VillageKey => $VillageValue) {
                        $Village .= '"' . $VillageValue . '",';
                    }
                    $Sql .= $Collom_Village . ' IN (' . substr($Village, 0, -1) . ')';
                } elseif (count($LayerValue) == 1) {
                    $Sql .= $Collom_Village . ' = "' . $LayerValue[0] . '"';
                }
            }
        }
        return '(' . $Sql . ')';
    }
}
