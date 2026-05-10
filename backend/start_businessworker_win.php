<?php
/**
 * BusinessWorker 服务启动文件 (Windows)
 */

use GatewayWorker\BusinessWorker;

// 引入 Composer 自动加载
require_once __DIR__ . '/vendor/autoload.php';

// 引入 GatewayWorker 的 Events 类
require_once __DIR__ . '/app/gateway/Events.php';

// BusinessWorker 服务 (业务处理进程)
$worker = new BusinessWorker();
$worker->name = 'SensorWorker';
$worker->count = 1; // Windows 环境只支持单进程
$worker->registerAddress = '127.0.0.1:1236';
$worker->eventHandler = \app\gateway\Events::class;

// 运行服务
\Workerman\Worker::runAll();

