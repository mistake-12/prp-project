<?php
/**
 * Register 服务启动文件 (Windows)
 * 注册中心，用于 Gateway 和 BusinessWorker 之间的通信
 */

use GatewayWorker\Register;

// 引入 Composer 自动加载
require_once __DIR__ . '/vendor/autoload.php';

// Register 服务 (注册中心)
$register = new Register('text://0.0.0.0:1236');

// 运行服务
\Workerman\Worker::runAll();

