<?php
/**
 * GatewayWorker 事件处理类
 * 处理 WebSocket 连接和消息事件
 */

namespace app\gateway;

use GatewayWorker\Lib\Gateway;

class Events
{
    /**
     * 当客户端连接时触发
     * @param int $client_id 客户端连接ID
     */
    public static function onConnect($client_id)
    {
        // 打印连接日志
        echo "Client {$client_id} connected at " . date('Y-m-d H:i:s') . "\n";
        
        // 向客户端发送欢迎消息
        Gateway::sendToClient($client_id, json_encode([
            'type' => 'welcome',
            'message' => 'WebSocket connection established',
            'client_id' => $client_id
        ]));
    }

    /**
     * 当客户端发送消息时触发
     * @param int $client_id 客户端连接ID
     * @param string $message 客户端发送的消息
     */
    public static function onMessage($client_id, $message)
    {
        // 打印接收到的消息日志
        echo "Received from client {$client_id}: {$message}\n";
        
        // 这里可以根据消息内容做相应处理
        // 目前不做处理，仅记录日志
    }

    /**
     * 当客户端断开连接时触发
     * @param int $client_id 客户端连接ID
     */
    public static function onClose($client_id)
    {
        // 打印断开连接日志
        echo "Client {$client_id} disconnected at " . date('Y-m-d H:i:s') . "\n";
    }
}

