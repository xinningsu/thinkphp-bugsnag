# BugSnag integration for ThinkPHP。
BugSnag integration for ThinkPHP, BugSnag整合ThinkPHP。

[![MIT licensed](https://img.shields.io/badge/license-MIT-blue.svg)](./LICENSE)
[![Build Status](https://scrutinizer-ci.com/g/xinningsu/thinkphp-bugsnag/badges/build.png?b=master)](https://scrutinizer-ci.com/g/xinningsu/thinkphp-bugsnag/build-status/master)
[![Code Coverage](https://scrutinizer-ci.com/g/xinningsu/thinkphp-bugsnag/badges/coverage.png?b=master)](https://scrutinizer-ci.com/g/xinningsu/thinkphp-bugsnag/?branch=master)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/xinningsu/thinkphp-bugsnag/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/xinningsu/thinkphp-bugsnag)
[![Code Intelligence Status](https://scrutinizer-ci.com/g/xinningsu/thinkphp-bugsnag/badges/code-intelligence.svg?b=master)](https://scrutinizer-ci.com/g/xinningsu/thinkphp-bugsnag)

# 安装

```
composer require xinningsu/thinkphp-bugsnag

```

# 配置

新建配置文件 `config/bugsnag.php`, 添加配置：

```php
return [
    'api_key' => 'your_bugsnag_api_key', // 必填，请替换你的 Bugsnag API Key
];
```
更多配置项请参考 [bugsnag.php](./bugsnag.php)

本包通过 [composer.json](./composer.json) 注册[服务](https://doc.thinkphp.cn/v8_0/system_service.html), 配置好就可以使用了, 不需要做其他代码修改。

# 测试

可以在controller中加入下面代码，然后看是否能在 Bugsnag 上看到错误报告。
```php
app()->get('bugsnag')->notifyException(new \Exception('test exception'));
```

# License

[MIT](./LICENSE)
