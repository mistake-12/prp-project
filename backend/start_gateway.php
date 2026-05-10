<?php
/**
 * Gateway 服务启动文件 (Windows)
 * 网关，负责接收客户端 WebSocket 连接
 */

use GatewayWorker\Gateway;

// 引入 Composer 自动加载
require_once __DIR__ . '/vendor/autoload.php';

// Gateway 服务 (网关，负责接收客户端连接)
$gateway = new Gateway("WebSocket://0.0.0.0:8282");
$gateway->name = 'SensorGateway';
$gateway->count = 1; // Windows 环境只支持单进程
$gateway->lanIp = '127.0.0.1';
$gateway->startPort = 2300;
$gateway->registerAddress = '127.0.0.1:1236';

// 运行服务
\Workerman\Worker::runAll();

