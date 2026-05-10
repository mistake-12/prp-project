<?php
/**
 * 模拟传感器数据生成命令
 * 用于生成心率(heartRate)和肌电(EMG)数据，并通过 WebSocket 推送到前端
 */

namespace app\command;

use think\console\Command;
use think\console\Input;
use think\console\Output;
use think\facade\Cache;
use GatewayClient\Gateway;

class MockSensorData extends Command
{
    /**
     * 配置命令
     */
    protected function configure()
    {
        // 指令配置
        $this->setName('mock:sensor')
            ->setDescription('Generate mock sensor data (heartRate & EMG) and push via WebSocket');
    }

    /**
     * 执行命令
     * @param Input $input
     * @param Output $output
     * @return int
     */
    protected function execute(Input $input, Output $output)
    {
        $output->writeln('Starting mock sensor data generator...');
        $output->writeln('Press Ctrl+C to stop.');

        // 初始化 GatewayClient
        // 注意：GatewayClient 需要连接到 Register 服务
        Gateway::$registerAddress = '127.0.0.1:1236';

        $count = 0;
        
        while (true) {
            try {
                // 生成心率数据 (60-120 之间的随机整数)
                $heartRate = rand(60, 120);

                // 生成肌电数据 (10个浮点数，范围 -100 到 100)
                $emg = [];
                for ($i = 0; $i < 10; $i++) {
                    $emg[] = round((rand(-10000, 10000) / 100), 2);
                }

                // 构建数据包
                $data = [
                    'type' => 'sensor_data',
                    'timestamp' => time(),
                    'heartRate' => $heartRate,
                    'emg' => $emg
                ];

                $jsonData = json_encode($data);

                // 通过 WebSocket 推送到所有连接的客户端
                Gateway::sendToAll($jsonData);

                // 可选：将最新数据写入 Redis 缓存
                try {
                    Cache::store('redis')->set('sensor:live', $jsonData, 5);
                } catch (\Exception $e) {
                    // Redis 未配置或连接失败时忽略
                    // $output->writeln('Redis cache write failed: ' . $e->getMessage());
                }

                $count++;
                if ($count % 10 == 0) {
                    $output->writeln("Sent {$count} data packets...");
                }

                // 频率控制：100ms (每秒10次)
                usleep(100000);

            } catch (\Exception $e) {
                $output->writeln('Error: ' . $e->getMessage());
                // 发生错误时等待1秒后继续
                sleep(1);
            }
        }

        return 0;
    }
}

