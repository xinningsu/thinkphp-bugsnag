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

1. 新建配置文件 `config/bugsnag.php`, 添加配置：

    ```php
    return [
        'api_key' => 'your_bugsnag_api_key', // 必填，请替换你的 Bugsnag API Key
    ];
    ```
    更多配置项请参考 [bugsnag.php](./bugsnag.php)


2. 打开 `app/ExceptionHandle.php`，新增两行代码
    ```php
    class ExceptionHandle extends Handle
    {
        // 1. 新增下面这行代码
        use \Sulao\ThinkBugsnag\BugsnagHandle;

        public function report(Throwable $exception): void
        {
            // 使用内置的方式记录异常日志
            parent::report($exception);
      
            // 2. 在 report 方法里新增下面这行代码
            $this->reportBugsnag($exception);
        }
    }
    ```

# 测试

可以在controller中加入下面代码，然后看是否能在 Bugsnag 上看到错误报告。
```php
app()->get('bugsnag')->notifyException(new \Exception('test exception'));
```

# License

[MIT](./LICENSE)
