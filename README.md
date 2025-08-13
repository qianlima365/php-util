
公共PHP库

使用方法，在composer.json的repositories项（如果没有新建,`"repositories":[]`）里添加

```json
{
    "name": "tsl/php-util",
    "type": "vcs",
    "url": "http://git.i.tslsmart.com/tanghe/php-util.git"
}
```

运行 `composer config  secure-http false` 设置允许非https链接（仅设置一次即可）  

运行 `composer require tsl/php-util:dev-master ` 安装依赖，完整composer.json如下：

```json
{
    "repositories": [
        {
            "name": "tsl/php-util",
            "type": "vcs",
            "url": "http://git.i.tslsmart.com/tanghe/php-util.git"
        }
    ],
    "config": {
        "secure-http": false
    },
    "require": {
        "tsl/php-util": "dev-master"
    }
}
```